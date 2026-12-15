const adminForm =
document.querySelector("#adminForm");

async function addAdmin(event){

    event.preventDefault();

    const payload = {

        fname:
        document.querySelector("#fname")
        .value.trim(),

        lname:
        document.querySelector("#lname")
        .value.trim(),

        email:
        document.querySelector("#email")
        .value.trim(),

        password:
        document.querySelector("#password")
        .value.trim(),

        status:
        document.querySelector("#status")
        .value
    };

    try{

        const response =
        await fetch(
            "controllers/addAdmin.php",
            {
                method:"POST",
                headers:{
                    "Content-Type":"application/json"
                },
                body:JSON.stringify(payload)
            }
        );

        const data =
        await response.json();

        console.log(data);

        document.querySelector(
            "#acknowledgment"
        ).innerHTML =
        data.message || "";

        if(!data.error){

            adminForm.reset();

        }

    }
    catch(error){

        console.log(error);

        document.querySelector(
            "#acknowledgment"
        ).innerHTML =
        "Error adding admin.";

    }
}

if(adminForm){

    adminForm.addEventListener(
        "submit",
        addAdmin
    );

}