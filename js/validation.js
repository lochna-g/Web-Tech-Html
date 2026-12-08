function validateUsername() {
    let username = document.getElementById("username");
    let error = document.getElementById("username-error");

    let validLength = username.value.length >= 5;
    let hasUpperCase = /[A-Z]/.test(username.value);
    let hasLowerCase = /[a-z]/.test(username.value);

    if (!validLength) {
        error.textContent = "Username must contain at least 5 characters.";
    } else if (!hasUpperCase) {
        error.textContent = "Username must contain an uppercase letter.";
    } else if (!hasLowerCase) {
        error.textContent = "Username must contain a lowercase letter.";
    } else {
        error.textContent = "";
    }

    if (validLength && hasUpperCase && hasLowerCase) {
        username.style.border = "2px solid green";
        return true;
    } else {
        username.style.border = "2px solid red";
        return false;
    }
}

function validatePassword() {
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirmpass");

    let passwordError = document.getElementById("password-error");
    let confirmError = document.getElementById("confirm-error");

    let validLength = password.value.length >= 10;
    let passwordsMatch = password.value === confirmPassword.value;

    if (validLength) {
        password.style.border = "2px solid green";
        passwordError.textContent = "";
    } else {
        password.style.border = "2px solid red";
        passwordError.textContent = "Password must contain at least 10 characters.";
    }

    if (passwordsMatch && validLength) {
        confirmPassword.style.border = "2px solid green";
        confirmError.textContent = "";
    } else {
        confirmPassword.style.border = "2px solid red";

        if (!passwordsMatch) {
            confirmError.textContent = "Passwords do not match.";
        } else {
            confirmError.textContent = "Password must contain at least 10 characters.";
        }
    }

    return validLength && passwordsMatch;
}

function validateForm() {
    let usernameValid = validateUsername();
    let passwordValid = validatePassword();

    return usernameValid && passwordValid;
}

function validateLoginPassword() {
    let password = document.getElementById("password");
    let error = document.getElementById("password-error");

    let validLength = password.value.length >= 10;

    if (validLength) {
        password.style.border = "2px solid green";
        error.textContent = "";
        return true;
    } else {
        password.style.border = "2px solid red";
        error.textContent = "Password must contain at least 10 characters.";
        return false;
    }
}

function validateLogin() {
    let usernameValid = validateUsername();
    let passwordValid = validateLoginPassword();

    return usernameValid && passwordValid;
}