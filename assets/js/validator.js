//form validation






//function to validate signup form
function signvalidator(){
//getting values from signup form fields
const username = document.getElementById('username').value;
const email = document.getElementById('email').value;
const usertype = document.getElementById('usertype').value;
const password = document.getElementById('password').value;   
const ConfirmPassword = document.getElementById('ConfirmPassword').value;

    //check whether or not the fields are empty
if (username === '') {
    //1. username alert
    alert('Username Required');
}
else if (email ===''){
    //2. email alert
    alert('Email Required');
}
else if (usertype ===''){
    //3.usertype alert
    alert('usertype Required');
}
else if (password ===''){
    //4. password alert
    alert('Pssword Required');
}
else if (ConfirmPassword ===''){
    //5.confirmPassword alert
    alert('Confirm Password Required');
}
}


//loginvalidation
function logvalidator(){
    const username = document.getElementById('username').value;
    const email = document.getElementById('password').value;

    if (username === '') {
    //1. username alert
    alert('Username Required');
}
else if (password ===''){
    //4. password alert
    alert('Pssword Required');
}
else {
    //proceed the login
}

}