<?php

require_once "includes/security.php";

$page = $_GET['page'] ?? 'login';

switch ($page) {

    case 'login':
        include "views/loginForm.php";
        break;

    case 'welcome':
        checkLogin();
        include "views/welcome.php";
        break;

    case 'addContact':
        checkLogin();
        include "views/addContactForm.php";
        break;

    case 'updateDeleteContacts':
        checkLogin();
        include "views/updateDeleteContacts.php";
        break;

    case 'addAdmin':
        checkAdmin();
        include "views/addAdminForm.php";
        break;

    case 'updateDeleteAdmins':
        checkAdmin();
        include "views/updateDeleteAdmins.php";
        break;

    default:

        header("Location:index.php?page=login");
        exit();
}