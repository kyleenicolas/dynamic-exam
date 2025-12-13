<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>RESUME</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body id="page-top">

<!-- NAVIGATION -->
<div class="ms-auto">
    <?php if ($isLoggedIn): ?>
        <span><strong><?= $_SESSION['user']; ?></strong></span>
        <a href="logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>
    <?php endif; ?>
</div>

<!-- HEADER -->
<header class="masthead bg-primary text-white text-center">
    <div class="container d-flex align-items-center flex-column">
        <img class="masthead-avatar mb-5" src="assets/img/asd.jpg" alt="..." />
        <h1 class="masthead-heading text-uppercase mb-0">
            Lloyd Kyle P. Nicolas
        </h1>
        <p class="masthead-subheading font-weight-light mb-0">
            Computer Science Student
        </p>
    </div>
</header>

<!-- PROJECTS SECTION -->
<section class="page-section portfolio" id="portfolio">
    <div class="container">

        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">
            Projects
        </h2>

        <div class="row justify-content-center">

            <!-- PROJECT 1 -->
            <div class="col-md-6 col-lg-4 mb-5 project-item">
                <div class="card p-3 text-center shadow">
                    <h5 class="text-uppercase">Attendance System</h5>
                    <p>
                        A web-based attendance tool that records daily logs,
                        organizes data, and improves process accuracy.
                    </p>
                    <?php if ($isLoggedIn): ?>
                        <button class="btn btn-warning btn-sm mt-2">Update</button>
                        <button class="btn btn-danger btn-sm mt-2">Delete</button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PROJECT 2 -->
            <div class="col-md-6 col-lg-4 mb-5 project-item">
                <div class="card p-3 text-center shadow">
                    <h5 class="text-uppercase">School Newspaper System</h5>
                    <p>
                        A digital platform for publishing school news, articles,
                        and announcements with a clean, responsive interface.
                    </p>
                    <?php if ($isLoggedIn): ?>
                        <button class="btn btn-warning btn-sm mt-2">Update</button>
                        <button class="btn btn-danger btn-sm mt-2">Delete</button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PROJECT 3 -->
            <div class="col-md-6 col-lg-4 mb-5 project-item">
                <div class="card p-3 text-center shadow">
                    <h5 class="text-uppercase">Fiverr System</h5>
                    <p>
                        A simple freelancing service system where users can
                        request services and freelancers can submit offers.
                    </p>
                    <?php if ($isLoggedIn): ?>
                        <button class="btn btn-warning btn-sm mt-2">Update</button>
                        <button class="btn btn-danger btn-sm mt-2">Delete</button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PROJECT 4 -->
            <div class="col-md-6 col-lg-4 mb-5 project-item">
                <div class="card p-3 text-center shadow">
                    <h5 class="text-uppercase">User Management System</h5>
                    <p>
                        A role-based system for managing user accounts,
                        permissions, and access levels.
                    </p>
                    <?php if ($isLoggedIn): ?>
                        <button class="btn btn-warning btn-sm mt-2">Update</button>
                        <button class="btn btn-danger btn-sm mt-2">Delete</button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PROJECT 5 -->
            <div class="col-md-6 col-lg-4 mb-5 project-item">
                <div class="card p-3 text-center shadow">
                    <h5 class="text-uppercase">Order Management System</h5>
                    <p>
                        A platform that tracks customer orders, status updates,
                        and inventory to improve business workflow.
                    </p>
                    <?php if ($isLoggedIn): ?>
                        <button class="btn btn-warning btn-sm mt-2">Update</button>
                        <button class="btn btn-danger btn-sm mt-2">Delete</button>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <?php if ($isLoggedIn): ?>
            <div class="text-center mt-3">
                <button class="btn btn-primary">Insert New Project</button>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ABOUT SECTION -->
<section class="page-section bg-primary text-white mb-0" id="about">
    <div class="container">

        <h2 class="page-section-heading text-center text-uppercase text-white">
            About Me
        </h2>

        <div class="row text-start">

            <!-- ABOUT YOURSELF -->
            <div class="col-lg-6 mb-4">
                <h4 class="text-white">About Yourself</h4>
                <p class="lead">
                    Web developer passionate about building clean, modern web apps.
                </p>
                <?php if ($isLoggedIn): ?>
                    <button class="btn btn-warning btn-sm">Update</button>
                <?php endif; ?>
            </div>

            <!-- SKILLS -->
            <div class="col-lg-6 mb-4">
                <h4 class="text-white">Technical Skills</h4>
                <ul class="lead">
                    <li>HTML</li>
                    <li>CSS</li>
                    <li>JavaScript</li>
                </ul>
                <?php if ($isLoggedIn): ?>
                    <button class="btn btn-primary btn-sm">Insert</button>
                    <button class="btn btn-warning btn-sm">Update</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                <?php endif; ?>
            </div>

            <!-- EDUCATION -->
            <div class="col-lg-6 mb-4">
                <h4 class="text-white">Education</h4>
                <ul class="lead">
                    <li>
                        <strong>Emilio Aguinaldo College</strong>
                        - BS Computer Science
                    </li>
                </ul>
                <?php if ($isLoggedIn): ?>
                    <button class="btn btn-primary btn-sm">Insert</button>
                    <button class="btn btn-warning btn-sm">Update</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                <?php endif; ?>
            </div>

            <!-- CERTIFICATES -->
            <div class="col-lg-6 mb-4">
                <h4 class="text-white">Certificates</h4>
                <ul class="lead">
                    <li>
                        <strong>Phosclay Chemical Manufacturer</strong>
                        - Assisted with digital processes
                    </li>
                    <li>
                        <strong>REM Medical</strong>
                        - Completed Life Support Training
                    </li>
                </ul>
                <?php if ($isLoggedIn): ?>
                    <button class="btn btn-primary btn-sm">Insert</button>
                    <button class="btn btn-warning btn-sm">Update</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

</body>
</html>
