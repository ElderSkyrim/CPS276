async function loadContacts() {

    try {

        const response =
        await fetch(
            "controllers/listContacts.php"
        );

        const data =
        await response.json();

        const tbody =
        document.querySelector(
            "#contactsTableBody"
        );

        tbody.innerHTML = "";

        if (
            !data.contacts ||
            data.contacts.length === 0
        ) {

            document.querySelector(
                "#listMessage"
            ).innerHTML =
            "There are no records to display";

            return;
        }

        document.querySelector(
            "#listMessage"
        ).innerHTML = "";

        data.contacts.forEach(
        contact => {

            tbody.innerHTML += `

            <tr>

                <td>
                    <input
                    class="form-control fname"
                    value="${contact.fname}">
                </td>

                <td>
                    <input
                    class="form-control lname"
                    value="${contact.lname}">
                </td>

                <td>
                    <input
                    class="form-control address"
                    value="${contact.address}">
                </td>

                <td>
                    <input
                    class="form-control city"
                    value="${contact.city}">
                </td>

                <td>
                    <input
                    class="form-control state"
                    value="${contact.state}">
                </td>

                <td>
                    <input
                    class="form-control zip"
                    value="${contact.zip}">
                </td>

                <td>
                    <input
                    class="form-control phone"
                    value="${contact.phone}">
                </td>

                <td>

                    <button
                    class="btn btn-primary updateBtn"
                    data-id="${contact.id}">

                    Update

                    </button>

                </td>

                <td>

                    <button
                    class="btn btn-danger deleteBtn"
                    data-id="${contact.id}">

                    Delete

                    </button>

                </td>

            </tr>

            `;
        });

    }
    catch(error){

        console.log(error);

    }
}

document.addEventListener(
"click",
async function(event){

    if(
        event.target.classList.contains(
            "updateBtn"
        )
    ){

        const row =
        event.target.closest("tr");

        const payload = {

            id:
            event.target.dataset.id,

            fname:
            row.querySelector(
                ".fname"
            ).value.trim(),

            lname:
            row.querySelector(
                ".lname"
            ).value.trim(),

            address:
            row.querySelector(
                ".address"
            ).value.trim(),

            city:
            row.querySelector(
                ".city"
            ).value.trim(),

            state:
            row.querySelector(
                ".state"
            ).value.trim(),

            zip:
            row.querySelector(
                ".zip"
            ).value.trim(),

            phone:
            row.querySelector(
                ".phone"
            ).value.trim()
        };

        try {

            const response =
            await fetch(
                "controllers/updateContact.php",
                {
                    method: "POST",
                    headers: {
                        "Content-Type":
                        "application/json"
                    },
                    body: JSON.stringify(
                        payload
                    )
                }
            );

            const data =
            await response.json();

            document.querySelector(
                "#listMessage"
            ).innerHTML =
            data.message;

            loadContacts();

        }
        catch(error){

            console.log(error);

        }

    }

    if(
        event.target.classList.contains(
            "deleteBtn"
        )
    ){

        const id =
        event.target.dataset.id;

        try {

            const response =
            await fetch(
                "controllers/deleteContact.php",
                {
                    method: "POST",
                    headers: {
                        "Content-Type":
                        "application/json"
                    },
                    body: JSON.stringify({
                        id:id
                    })
                }
            );

            const data =
            await response.json();

            document.querySelector(
                "#listMessage"
            ).innerHTML =
            data.message;

            loadContacts();

        }
        catch(error){

            console.log(error);

        }

    }

});

loadContacts();