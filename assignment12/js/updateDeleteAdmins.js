async function loadAdmins() {

    try {

        const response =
        await fetch(
            "controllers/listAdmins.php"
        );

        const data =
        await response.json();

        const tbody =
        document.querySelector(
            "#adminsTableBody"
        );

        tbody.innerHTML = "";

        if (
            !data.admins ||
            data.admins.length === 0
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

        data.admins.forEach(
        admin => {

            tbody.innerHTML += `

            <tr>

                <td>
                    <input
                    class="form-control fname"
                    value="${admin.fname}">
                </td>

                <td>
                    <input
                    class="form-control lname"
                    value="${admin.lname}">
                </td>

                <td>
                    <input
                    class="form-control email"
                    value="${admin.email}">
                </td>

                <td>

                    <select
                    class="form-select status">

                        <option
                        value="staff"
                        ${admin.status === 'staff'
                        ? 'selected' : ''}>

                        Staff

                        </option>

                        <option
                        value="admin"
                        ${admin.status === 'admin'
                        ? 'selected' : ''}>

                        Admin

                        </option>

                    </select>

                </td>

                <td>

                    <button
                    class="btn btn-primary updateBtn"
                    data-id="${admin.id}">

                    Update

                    </button>

                </td>

                <td>

                    <button
                    class="btn btn-danger deleteBtn"
                    data-id="${admin.id}">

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

            email:
            row.querySelector(
                ".email"
            ).value.trim(),

            status:
            row.querySelector(
                ".status"
            ).value
        };

        try {

            const response =
            await fetch(
                "controllers/updateAdmin.php",
                {
                    method:"POST",
                    headers:{
                        "Content-Type":"application/json"
                    },
                    body:JSON.stringify(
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

            console.log(data);

            if(!data.error){

                loadAdmins();

            }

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
                "controllers/deleteAdmin.php",
                {
                    method:"POST",
                    headers:{
                        "Content-Type":"application/json"
                    },
                    body:JSON.stringify({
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

            loadAdmins();

        }
        catch(error){

            console.log(error);

        }

    }

});

loadAdmins();