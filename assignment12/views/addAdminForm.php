<!DOCTYPE html>
<html>
<head>

<title>Add Admin</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<?php include "includes/navigation.php"; ?>

<div class="container">

    <h2>Add Admin</h2>

    <form id="adminForm">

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
            <label>Email</label>
            <input
                type="text"
                id="email"
                class="form-control">
            <div id="error_email"
                 class="text-danger"></div>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input
                type="password"
                id="password"
                class="form-control">
            <div id="error_password"
                 class="text-danger"></div>
        </div>

        <div class="mb-3">

            <label>Status</label>

            <select
                id="status"
                class="form-select">

                <option value="">
                    Select Status
                </option>

                <option value="staff">
                    Staff
                </option>

                <option value="admin">
                    Admin
                </option>

            </select>

            <div id="error_status"
                 class="text-danger"></div>

        </div>

        <button
            type="submit"
            class="btn btn-primary">

            Add Admin

        </button>

    </form>

    <div id="acknowledgment"
         class="mt-3"></div>

</div>

<script src="js/addAdmin.js"></script>

</body>
</html>