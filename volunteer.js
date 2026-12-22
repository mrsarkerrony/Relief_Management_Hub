function backFunction() {

    var role = localStorage.getItem("role");

    if (role === "admin") {

        window.location.href = "adminHome.html";

    } else {

        alert("Only Admin can access this page!");
    }
}