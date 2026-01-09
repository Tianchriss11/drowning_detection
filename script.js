const signUpButton = document.getElementById('signUpButton');
const signInButton = document.getElementById('signInButton');
const signInForm = document.getElementById('signIn');
const signUpForm = document.getElementById('signup');

signUpButton.addEventListener('click', () => {
  signInForm.style.display = "none";
  signUpForm.style.display = "block";
  signUpForm.classList.add('fadeIn');
});

signInButton.addEventListener('click', () => {
  signInForm.style.display = "block";
  signUpForm.style.display = "none";
  signInForm.classList.add('fadeIn');
  
});
