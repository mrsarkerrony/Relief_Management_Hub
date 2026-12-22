


let form = document.getElementById("donationForm");

if (form) {

    form.onsubmit = function(event) {

        event.preventDefault();

        let name = document.getElementById("name").value;
        let amount = document.getElementById("amount").value;
        let payment = document.getElementById("payment").value;

        
        let count = Number(localStorage.getItem("count")) || 0;

        count++;

      
        localStorage.setItem("name" + count, name);
        localStorage.setItem("amount" + count, amount);
        localStorage.setItem("payment" + count, payment);

        // Update donation count
        localStorage.setItem("count", count);

        alert("Thank you " + name + " for your donation of " + amount + " Tk using " + payment);

        form.reset();
    };
}


let history = document.getElementById("donationRecords");

if (history) {

    let count = Number(localStorage.getItem("count")) || 0;

    if (count == 0) {

        history.innerHTML = "<p>No donation history found.</p>";

    } else {

        for (let i = 1; i <= count; i++) {

            let name = localStorage.getItem("name" + i);
            let amount = localStorage.getItem("amount" + i);
            let payment = localStorage.getItem("payment" + i);

            history.innerHTML +=
                "<p>Name: " + name +
                "<br>Amount: " + amount + " Tk" +
                "<br>Payment: " + payment +
                "</p><hr>";
        }
    }
}
