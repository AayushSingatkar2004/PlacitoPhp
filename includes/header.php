<?php
require_once __DIR__ . '/../config/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placito</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/placito/assets/css/styles.css?v=3">

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container1 px-4">
        <a class="navbar-brand gradient-text" href="/placito/index.php">Placito</a>

        <div class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </div>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav navbar-pages">
                <li class="nav-item"><a class="nav-link" href="/placito/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/placito/jobs.php">Job Board</a></li>
                <li class="nav-item"><a class="nav-link" href="/placito/resources.php">Resources</a></li>
                <li class="nav-item"><a class="nav-link" href="/placito/courses.php">Courses</a></li>
                <li class="nav-item"><button class="btn btn-join ms-3">Join Community 🚀</button></li>
            </ul>
            <div class="placito-btns ms-auto">
        <?php if(isLoggedIn()): ?>
          <a class="btn btn-gradient" href="/placito/user/logout.php">Logout</a>
          <?php if(isAdmin()): ?>
            <a class="btn btn-gradient2" href="/placito/admin/dashboard.php">Admin</a>
          <?php endif; ?>
        <?php else: ?>
          <a class="btn btn-gradient" href="/placito/user/login.php">Login</a>
          <a class="btn btn-gradient2" href="/placito/user/register.php">Register</a>
        <?php endif; ?>

        </div>
    </div>
</nav>
