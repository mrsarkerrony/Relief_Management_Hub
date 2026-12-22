
function showUsers() {
    var table = document.getElementById("userTable");
    var emptyMessage = document.getElementById("emptyMessage");
    var userCount = document.getElementById("userCount");

    table.innerHTML = "";

    var totalUsers = Number(localStorage.getItem("totalUsers")) || 0;
    var count = 0;

    for (var i = 1; i <= totalUsers; i++) {

        var name = localStorage.getItem("user_name_" + i);

        if (name != null) {

            var email = localStorage.getItem("user_email_" + i);
            var phone = localStorage.getItem("user_phone_" + i);
            var location = localStorage.getItem("user_location_" + i);

            var row = document.createElement("tr");

            row.innerHTML =
                "<td>" + i + "</td>" +
                "<td>" + name + "</td>" +
                "<td>" + email + "</td>" +
                "<td>" + phone + "</td>" +
                "<td>" + location + "</td>" +
                "<td><button onclick='deleteUser(" + i + ")'>Delete</button></td>";

            table.appendChild(row);

            count++;
        }
    }

    userCount.innerHTML = "Total users: " + count;

    if (count == 0) {
        emptyMessage.style.display = "block";
    } else {
        emptyMessage.style.display = "none";
    }
}


function deleteUser(id) {

    var confirmDelete = confirm("Are you sure you want to delete?");

    if (confirmDelete) {

        localStorage.removeItem("user_name_" + id);
        localStorage.removeItem("user_email_" + id);
        localStorage.removeItem("user_phone_" + id);
        localStorage.removeItem("user_password_" + id);
        localStorage.removeItem("user_location_" + id);

        alert("User deleted successfully!");

        showUsers();
    }
}

showUsers();
