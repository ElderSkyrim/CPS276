<!DOCTYPE html>
<html>
<head>

    <title>Add Contact</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body>

<?php include "includes/navigation.php"; ?>

<div class="container">

    <h2>Add Contact</h2>

    <form id="contactForm">

        <div class="mb-3">
            <label>First Name</label>
            <input
                type="text"
                id="fname"
                class="form-control">

            <div id="error_fname"
                class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input
                type="text"
                id="lname"
                class="form-control">

            <div id="error_lname"
                class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input
                type="text"
                id="address"
                class="form-control">

            <div id="error_address"
                class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>City</label>
            <input
                type="text"
                id="city"
                class="form-control">

            <div id="error_city"
                class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>State</label>
            <input
                type="text"
                id="state"
                class="form-control">

            <div id="error_state"
                 class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>Zip</label>
            <input
                type="text"
                id="zip"
                class="form-control">

            <div id="error_zip"
                 class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input
                type="text"
                id="phone"
                class="form-control">

            <div id="error_phone"
                 class="text-danger"></div>
        </div>

        <button
            type="submit"
            class="btn btn-primary">

            Add Contact

        </button>

    </form>

    <div id="acknowledgment"
         class="mt-3"></div>

</div>

<script src="js/addContact.js"></script>

</body>
</html>