const form = document.getElementById("contactForm");

form.addEventListener("submit", function(e) {

    const name = document.querySelector("input[name='name']").value.trim();
    const email = document.querySelector("input[name='email']").value.trim();
    const message = document.querySelector("textarea[name='message']").value.trim();

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if(name === "" || email === "" || message === "") {

        e.preventDefault();

        alert("Please fill all fields!");

        return;
    }

    if(!email.match(emailPattern)) {

        e.preventDefault();

        alert("Please enter a valid email!");

        return;
    }

});