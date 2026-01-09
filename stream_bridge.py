import cv2
import time
import threading
import pymysql
import pygame
from collections import deque
from flask import Flask, Response, jsonify
from ultralytics import YOLO

# ======================
# FLASK SERVER
# ======================
app = Flask(__name__)

latest_frame = None
processed_frame = None
latest_alert = None

# ======================
# DATABASE CONFIG
# ======================
DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "drowning_detection"
}

def log_alert(conf):
    global latest_alert
    conn = pymysql.connect(**DB_CONFIG)
    cur = conn.cursor()
    cur.execute("""
        INSERT INTO alerts (camera_id, alert_message, status, confidence)
        VALUES (%s,%s,%s,%s)
    """, ("VIDEO", "Drowning Detected", "ongoing", conf))
    conn.commit()
    cur.close()
    conn.close()

    latest_alert = {
        "message": "Drowning Detected",
        "confidence": round(conf * 100, 1),
        "timestamp": time.time()
    }

# ======================
# AUDIO SYSTEM
# ======================
pygame.mixer.pre_init(44100, -16, 2, 2048)
pygame.mixer.init()
SIREN = pygame.mixer.Sound("siren.mp3")
ALARM_CH = pygame.mixer.Channel(0)

def play_alarm():
    if not ALARM_CH.get_busy():
        ALARM_CH.play(SIREN, loops=-1)

def stop_alarm():
    ALARM_CH.stop()

# ======================
# YOLO MODEL LOADING
# ======================
model = YOLO("best.pt")
model.fuse()

print("Loaded CLASSES:", model.names)

# based on your data.yaml
# names: ['drowning', 'swimming']
DROWNING_ID = 0
SWIMMING_ID = 1

# ======================
# VIDEO SOURCE
# ======================
VIDEO_PATH = "8725b247-878e-48e7-90f4-2a308be9729c.mp4"  # <-- video review mode

CONF_THRESHOLD = 0.32
MIN_BOX_AREA_RATIO = 0.015
SMOOTH_HISTORY_SEC = 0.6
REQUIRED_FRAMES = 6
ALARM_HOLD_TIME = 6

# ======================
# STATE VARIABLES
# ======================
score = 0
alarm_active = False
alarm_start = 0

# ======================
# SMOOTH BOX BUFFER
# ======================
box_history = deque(maxlen=15)

# ======================
# CLASS COLORS
# ======================
COLORS = {
    DROWNING_ID: (0, 0, 255),   # RED
    SWIMMING_ID: (0, 255, 0),   # GREEN
}

# ======================
# CAPTURE THREAD
# ======================
def capture():
    global latest_frame
    cap = cv2.VideoCapture(VIDEO_PATH)

    if not cap.isOpened():
        print("❌ Failed to open video")
        return

    video_fps = cap.get(cv2.CAP_PROP_FPS)
    delay = 1 / video_fps if video_fps > 0 else 0

    print("🎞 Video Loaded - FPS:", video_fps)

    while True:
        ret, frame = cap.read()
        if not ret:
            print("🔁 Restarting video...")
            cap.set(cv2.CAP_PROP_POS_FRAMES, 0)
            continue

        latest_frame = frame
        time.sleep(delay)

# ======================
# DETECTION THREAD
# ======================
def detect():
    global processed_frame, score, alarm_active, alarm_start

    print("🔍 Detection Active")

    while True:
        if latest_frame is None:
            time.sleep(0.005)
            continue

        frame = latest_frame.copy()
        h, w = frame.shape[:2]
        frame_area = h * w
        now = time.time()

        results = model(frame, conf=CONF_THRESHOLD, verbose=False)

        current_boxes = []
        drowning_detected = False
        best_conf = 0.0

        # new detections
        for r in results:
            for b in r.boxes:
                cls = int(b.cls[0])
                conf = float(b.conf[0])
                x1,y1,x2,y2 = map(int, b.xyxy[0])

                area_ratio = ((x2-x1)*(y2-y1)) / frame_area

                current_boxes.append({
                    "time": now,
                    "cls": cls,
                    "conf": conf,
                    "area_ratio": area_ratio,
                    "box": (x1,y1,x2,y2)
                })

        box_history.append(current_boxes)

        display_boxes = []
        for batch in box_history:
            for item in batch:
                if now - item["time"] <= SMOOTH_HISTORY_SEC:
                    display_boxes.append(item)

        # draw boxes
        for item in display_boxes:
            cls = item["cls"]
            conf = item["conf"]
            x1,y1,x2,y2 = item["box"]
            area_ratio = item["area_ratio"]

            color = COLORS.get(cls, (255,255,255))
            label = f"{model.names[cls]} {int(conf*100)}%"

            cv2.rectangle(frame,(x1,y1),(x2,y2),color,2)
            cv2.putText(frame,label,(x1,y1-6),
                        cv2.FONT_HERSHEY_SIMPLEX,0.6,color,2)

            if cls == DROWNING_ID and conf >= CONF_THRESHOLD and area_ratio >= MIN_BOX_AREA_RATIO:
                drowning_detected = True
                best_conf = max(best_conf, conf)

        # === TEMPORAL CONSISTENCY ===
        if drowning_detected:
            score += 1
        else:
            score = max(0, score - 1)

        # === ALARM TRIGGER ===
        if score >= REQUIRED_FRAMES and not alarm_active:
            alarm_active = True
            alarm_start = now
            play_alarm()
            log_alert(best_conf)
            print(f"🚨 TRUE DROWNING DETECTED {int(best_conf*100)}%")

        # === ALARM AUTO CLEAR ===
        if alarm_active and (now - alarm_start >= ALARM_HOLD_TIME) and score == 0:
            alarm_active = False
            stop_alarm()
            print("✅ Alarm Cleared")

        # display HUD
        cv2.putText(frame,f"Score: {score}",(20,30),
                    cv2.FONT_HERSHEY_SIMPLEX,0.8,(0,0,255),2)

        processed_frame = frame

# ======================
# STREAM RESPONSE
# ======================
def gen():
    while True:
        if processed_frame is None:
            time.sleep(0.01)
            continue
        
        ret, buf = cv2.imencode(".jpg", processed_frame)
        if ret:
            yield b"--frame\r\nContent-Type: image/jpeg\r\n\r\n" + buf.tobytes() + b"\r\n"

@app.route("/video_feed")
def video_feed():
    return Response(gen(), mimetype="multipart/x-mixed-replace; boundary=frame")

@app.route("/latest_alert")
def latest_alert_api():
    return jsonify(latest_alert)

# ======================
# MAIN START
# ======================
if __name__ == "__main__":
    threading.Thread(target=capture, daemon=True).start()
    threading.Thread(target=detect, daemon=True).start()
    print("🚀 Server Running @ http://localhost:5001")
    app.run(host="0.0.0.0", port=5001, threaded=True)
