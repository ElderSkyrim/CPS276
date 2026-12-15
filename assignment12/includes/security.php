<?php

function checkLogin()
{
    if (!isset($_SESSION['status'])) {
        header("Location: index.php?page=login");
        exit();
    }
}

function checkAdmin()
{
    if (
        !isset($_SESSION['status']) ||
        $_SESSION['status'] !== 'admin'
    ) {
        session_destroy();

        header("Location: index.php?page=login");
        exit();
    }
}