<?php

if (!isset($_SESSION['status'])) {
    return;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">

        <div class="navbar-nav">

            <a class="nav-link"
               href="index.php?page=addContact">
               Add Contact
            </a>

            <a class="nav-link"
               href="index.php?page=updateDeleteContacts">
               Update/Delete Contact
            </a>

            <?php if ($_SESSION['status'] === 'admin') : ?>

                <a class="nav-link"
                   href="index.php?page=addAdmin">
                   Add Admin
                </a>

                <a class="nav-link"
                   href="index.php?page=updateDeleteAdmins">
                   Update/Delete Admin
                </a>

            <?php endif; ?>

            <a class="nav-link"
               href="logout.php">
               Logout
            </a>

        </div>

    </div>
</nav>