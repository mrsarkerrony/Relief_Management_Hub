function showSection(name) {
    document.querySelectorAll(".section").forEach(function(section) {
        section.classList.toggle("active", section.id === name);
    });

    document.querySelectorAll(".nav-link").forEach(function(link) {
        link.classList.toggle("active", link.dataset.section === name);
    });
}


// Navigation
document.querySelectorAll(".nav-link").forEach(function(link) {
    link.onclick = function(e) {
        e.preventDefault();
        showSection(link.dataset.section);
    };
});


// Request Assistance Button
document.querySelectorAll("[data-go]").forEach(function(button) {
    button.onclick = function() {
        showSection(button.dataset.go);
    };
});


// Logout
document.getElementById("logoutForm").onsubmit = function() {
    return confirm("Are you sure you want to logout?");
};


// Donation Tracking
document.getElementById("donationSelect").onchange = function() {

    var data = tracking[this.value];

    var received = data ? Number(data.received) : 0;

    var percent = data && Number(data.amount) > 0
        ? Math.min(100, Math.round(received / data.amount * 100))
        : 0;

    document.getElementById("donationAmount").textContent =
        "TK " + received;

    document.getElementById("progressBar").style.width =
        percent + "%";

    document.getElementById("progressText").textContent =
        data
        ? "TK " + received + " received out of TK " +
          data.amount + " (" + percent + "%)"
        : "No approved request available.";

    var body = document.getElementById("donationBody");

    body.textContent = "";

    if (!data || !data.donations.length) {

        var cell = body.insertRow().insertCell();

        cell.colSpan = 3;
        cell.style.textAlign = "center";
        cell.textContent = "No donations received yet.";

        return;
    }

    data.donations.forEach(function(d) {

        var row = body.insertRow();

        row.insertCell().textContent = d.donor;
        row.insertCell().textContent = "TK " + d.amount;
        row.insertCell().textContent = d.donation_date;

    });
};


// Initial Section
showSection(initialSection);