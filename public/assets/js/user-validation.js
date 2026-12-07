var usernameError = document.getElementById('user_name_error');
var userpostError = document.getElementById('user_post_error');
var useremailError = document.getElementById('user_email_error');
var userphoneError = document.getElementById('user_phone_error');
var passwordError = document.getElementById('password_error');
var confirmpasswordError = document.getElementById('password_confirmation_error');
var submitError = document.getElementById('submit_error');

function validateUserName() {
    var name = document.getElementById('name').value;

    if (name.length == 0) {
        usernameError.innerHTML = 'User Name is Required';
        return false;
    }
    usernameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateUserPost() {
    userpostError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateUserEmail() {
    var email = document.getElementById('email').value;

    if (email.length == 0) {
        useremailError.innerHTML = 'Email is Required';
        return false;
    }
    if (!email.match(/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/)) {
        useremailError.innerHTML = 'Enter valid Email Address';
        return false;
    }
    useremailError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateUserPhone() {
    var phone = document.getElementById('phone').value;

    if (!phone.match(/^(\+\d{1,2}\s?)?1?\-?\.?\s?\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{5}$/)) {
        userphoneError.innerHTML = 'Enter valid Phone Number';
        return false;
    }
    userphoneError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validatePassword() {
    var password = document.getElementById('password').value;

    if (password.length == 0) {
        passwordError.innerHTML = 'Password is Required';
        return false;
    }
    if (!password.match(/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(\W|_)).{8,24}$/)) {
        passwordError.innerHTML = 'Enter valid Password';
        return false;
    }
    passwordError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validatePasswordConfirmation() {
    var password = document.getElementById('password').value;
    var password_confirmation = document.getElementById('password_confirmation').value;

    if (password_confirmation.length == 0) {
        confirmpasswordError.innerHTML = 'Confirm Password is Required';
        return false;
    }
    if (password_confirmation != password) {
        confirmpasswordError.innerHTML = 'Confirm Password Not Match';
        return false;
    }
    confirmpasswordError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateUserName() || !validateUserEmail() || !validatePassword() || !validatePasswordConfirmation()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}