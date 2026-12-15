<!DOCTYPE html>
<html>

<head>

    <title>Welcome</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<?php include "includes/navigation.php"; ?>

<div class="container">

    <h2>
        Welcome <?= $_SESSION['fname']; ?>
    </h2>

</div>

</body>
</html>