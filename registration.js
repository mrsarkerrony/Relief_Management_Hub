function formValidation(event) {
    if (event) event.preventDefault();

    var name = document.getElementById("username").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    var location = document.getElementById("location").value;

    var termsCheckbox = document.getElementById("terms");
    var terms = true;

    if(termsCheckbox)
    {
        terms=termsCheckbox.checked;
    }

    var errorBox = document.getElementById("error");
    if (errorBox) errorBox.innerHTML = "";

    function showError(msg) {
        if (errorBox) {
            errorBox.innerHTML = msg;
        } else {
            alert(msg);
        }
        return false;
    }

    if (name === "") return showError("Please enter your full name.");
    if (email === "") return showError("Please enter your email.");
    if (email.indexOf("@") === -1 || email.indexOf(".") === -1) return showError("Email is not valid.");
    if (phone === "") return showError("Please enter your phone number.");
    if (isNaN(phone) || phone.length !== 11) return showError("Phone number must be 11 digits.");
    if (password.length < 6) return showError("Password must be at least 6 characters.");
    if (!/[A-Z]/.test(password)) return showError("Password must have at least one capital letter.");
    if (!/[a-z]/.test(password)) return showError("Password must have at least one small letter.");
    if (!/[0-9]/.test(password)) return showError("Password must have at least one number.");
    if (!/[^A-Za-z0-9]/.test(password)) return showError("Password must have at least one special character.");
    if (password !== confirmPassword) return showError("Password and Confirm Password do not match.");
    if (terms === false) return showError("You must agree to the Terms and Conditions.");

    // Serial-wise store korar poddhoti (JSON chara)
    try {
        var totalUsers = Number(localStorage.getItem("totalUsers")) || 0;
        totalUsers++;

        localStorage.setItem("user_name_" + totalUsers, name);
        localStorage.setItem("user_email_" + totalUsers, email);
        localStorage.setItem("user_phone_" + totalUsers, phone);
        localStorage.setItem("user_password_" + totalUsers, password);
        localStorage.setItem("user_location_" + totalUsers, location);

        localStorage.setItem("totalUsers", totalUsers);
    } catch (e) {
        alert("Could not save data: " + e.message);
        return false;
    }

    alert("Registration successful!");
    window.location.href = "login.html";
    return true;
}