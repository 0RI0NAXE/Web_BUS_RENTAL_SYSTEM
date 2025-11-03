const form = document.querySelector('form');
const fullName = document.getElementById("name");
const email = document.getElementById("email");
const phone = document.getElementById("phone");
const subject = document.getElementById("subject");
const mess = document.getElementById("message");

function sendEmail() {
    const bodyMessage = `Full Name: ${fullName.value}<br>
    Email: ${email.value}<br>
    Phone Number: ${phone.value}<br>
    Subject: ${subject.value}<br>
    Message: ${mess.value}`;
	Email.send({
		Host : "smtp.elasticemail.com",
		Username : "yassinrazinbluebus@gmail.com",
		Password : "BB3CBF2568DAECE81669B51E9F5F75CA63C7",
		To : 'yassinrazinbluebus@gmail.com',
		From : "yassinrazinbluebus@gmail.com",
		Subject : subject.value,
		Body : bodyMessage
	}).then(
	  message => {
		if (message === 'OK') {
			Swal.fire({
				title: "Good job!",
				text: "Message sent successfully!",
				icon: "success"
			  });
		}
	  }
	);
}

function checkInputs() {
    const items = document.querySelectorAll(".item");

    for (const item of items) {
        if (item.value === "") {
            item.classList.add("error");
            item.parentElement.classList.add("error");
        }

        item.addEventListener("keyup", () => {
            if (item.value !== "") {
                item.classList.remove("error");
                item.parentElement.classList.remove("error");
            } else {
                item.classList.add("error");
                item.parentElement.classList.add("error");
            }
        });
    }

    // Check email format outside the loop
    checkEmail();
}

function checkEmail() {
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (!email.value.match(emailRegex)) {
        email.classList.add("error");
        email.parentElement.classList.add("error");
    } else {
        email.classList.remove("error");
        email.parentElement.classList.remove("error");
    }
}

form.addEventListener("submit", (e) => {
    e.preventDefault();
    checkInputs();

    // Check if there are no errors before sending the email
    if (!form.querySelector('.error')) {
        sendEmail();
    }
});






