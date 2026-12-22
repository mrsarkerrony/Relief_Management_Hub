function checkDetails(event) {
    event.preventDefault();

    var usernameInput = document.getElementById("username").value.trim();
    var passwordInput = document.getElementById("password").value;

    var totalUsers = Number(localStorage.getItem("totalUsers")) || 0;
    var loginSuccess = false;
    var matchedUserType = "";

    for (var i = 1; i <= totalUsers; i++) {
        var storedName = localStorage.getItem("user_name_" + i);
        var storedPass = localStorage.getItem("user_password_" + i);

        if (usernameInput === storedName && passwordInput === storedPass) {
            loginSuccess = true;
            matchedUserType = storedName.toLowerCase();
            break;
        }
    }

    if (loginSuccess) {

         localStorage.setItem("role", matchedUserType);
        alert("Login Successful!");

        

        if (matchedUserType === "admin") {
            window.location.href = "adminHome.html";
        } else if(matchedUserType === "victim") {
            window.location.href = "victim.html";
        }
        else if(matchedUserType === "volunteer") {
            window.location.href = "volunteerHome.html";
        }
        else  {
            window.location.href = "donationHome.html";
        }
    } else {
        alert("Wrong Username or Password");
    }

   
}