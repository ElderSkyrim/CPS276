<!DOCTYPE html>
<html>
<head>

<title>
Update/Delete Contacts
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<?php include "includes/navigation.php"; ?>

<div class="container">

    <h2>
        Update/Delete Contacts
    </h2>

    <div id="listMessage"
         class="mb-3">
    </div>

    <div id="contactsPanel">

        <table
            id="contactsTable"
            class="table table-striped">

            <thead>

                <tr>

                    <th>First</th>
                    <th>Last</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Zip</th>
                    <th>Phone</th>

                    <th>Update</th>
                    <th>Delete</th>

                </tr>

            </thead>

            <tbody
                id="contactsTableBody">

            </tbody>

        </table>

    </div>

</div>

<script
src="js/updateDeleteContacts.js">
</script>

</body>
</html>