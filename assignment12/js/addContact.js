const contactForm =
document.querySelector("#contactForm");

async function addContact(event) {

    event.preventDefault();

    const payload = {

        fname:
        document.querySelector("#fname")
        .value.trim(),

        lname:
        document.querySelector("#lname")
        .value.trim(),

        address:
        document.querySelector("#address")
        .value.trim(),

        city:
        document.querySelector("#city")
        .value.trim(),

        state:
        document.querySelector("#state")
        .value.trim(),

        zip:
        document.querySelector("#zip")
        .value.trim(),

        phone:
        document.querySelector("#phone")
        .value.trim()
    };

    try {

        const response =
        await fetch(
            "controllers/addContact.php",
            {
                method: "POST",
                headers: {
                    "Content-Type":"application/json"
                },
                body: JSON.stringify(payload)
            }
        );

        const data =
        await response.json();

        console.log(data);

        const ack =
        document.querySelector(
            "#acknowledgment"
        );

        ack.innerHTML =
        data.message || "";

        if (data.error) {

            console.log(data.errors);

            return;
        }

        contactForm.reset();

    }
    catch(error) {

        console.log(error);

        document.querySelector(
            "#acknowledgment"
        ).innerHTML =
        "Error adding contact.";
    }
}

if(contactForm){

    contactForm.addEventListener(
        "submit",
        addContact
    );

}