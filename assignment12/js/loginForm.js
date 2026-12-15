const loginForm = document.querySelector("#loginForm");

async function login(event) {

    event.preventDefault();

    const acknowledgment =
        document.querySelector("#acknowledgment");

    const email =
        document.querySelector("#email").value.trim();

    const password =
        document.querySelector("#password").value.trim();

    acknowledgment.innerHTML = "";

    try {

        const response = await fetch(
            "controllers/loginProc.php",
            {
                method: "POST",
                headers: {
                    "Content-Type":"application/json"
                },
                body: JSON.stringify({
                    email,
                    password
                })
            }
        );

        const data = await response.json();

        acknowledgment.innerHTML =
            data.message;

        if (!data.error) {

            window.location =
                "index.php?page=welcome";
        }

    }
    catch(error) {

        acknowledgment.innerHTML =
            "Login Failed";
    }
}

loginForm.addEventListener(
    "submit",
    login
);