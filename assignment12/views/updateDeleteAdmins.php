<!DOCTYPE html>
<html>
<head>

<title>
Update/Delete Admins
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<?php include "includes/navigation.php"; ?>

<div class="container">

    <h2>
        Update/Delete Admins
    </h2>

    <div id="listMessage"
         class="mb-3">
    </div>

    <table
        class="table table-striped">

        <thead>

            <tr>

                <th>First</th>
                <th>Last</th>
                <th>Email</th>
                <th>Status</th>

                <th>Update</th>
                <th>Delete</th>

            </tr>

        </thead>

        <tbody
            id="adminsTableBody">

        </tbody>

    </table>

</div>

<script
src="js/updateDeleteAdmins.js">
</script>

</body>
</html>