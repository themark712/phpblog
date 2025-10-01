<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
    <script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title><?= $page_title ?></title>

    <link rel="stylesheet" href="<?= ROOT ?>/assets/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/custom.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/slider/ism/css/my-slider.css" />
    <script src="<?= ROOT ?>/assets/slider/ism/js/ism-2.2.min.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-md bg-primary" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="home"><img src="<?= ROOT ?>/assets/images/logo.jpg" class="rounded-circle shadow" style="width:30px;height:30px;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link<?=$url[0] == "home" ? " active" : "" ?>" href="<?= ROOT ?>/home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?=$url[0] == "blog" ? " active" : "" ?>" href="<?= ROOT ?>/blog">Blog</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle<?=$url[0] == "category" ? " active" : "" ?>" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Categories</a>
                        <div class="dropdown-menu">
                            <?php
                            $query = "SELECT * FROM blog_categories WHERE disabled=0 ORDER BY category";
                            $categories = query($query);
                            ?>
                            <?php if (!empty($categories)) : ?>
                                <?php foreach ($categories as $row) : ?>
                                    <a class="dropdown-item" href="<?=ROOT?>/category/<?=$row['slug']?>"><?= $row['category'] ?></a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Separated link</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?=$url[0] == "about" ? " active" : "" ?>" href="<?= ROOT ?>/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?=$url[0] == "contact" ? " active" : "" ?>" href="<?= ROOT ?>/contact">Contact</a>
                    </li>
                </ul>
                <form class="d-flex" action="<?=ROOT?>/search">
                    <input name="find" class="form-control me-sm-2" type="search" placeholder="Search" value="<?=$_GET['find'] ?? ''?>">
                    <button class="btn btn-secondary my-2 my-sm-0" type="submit">Search</button>
                </form>
                    <?php
                    if (!empty($_SESSION['user'])) {
                    ?>
                        <div class="dropdown text-end mx-4">
                            <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= ROOT . '/' . USER_IMGS ?><?= $_SESSION['user'] ?>.jpg" alt="mdo" width="32" height="32" class="rounded-circle">
                            </a>
                            <ul class="dropdown-menu text-small me-5" style="position: absolute; left:-100px;">
                                <li><a class="dropdown-item" href="<?=ROOT?>/profile">Profile</a></li>
                                <?php
                                if ($_SESSION['role']=='admin') {
                                ?> 
                                <li><a class="dropdown-item" href="<?= ROOT ?>/admin">Admin</a></li>
                                <?php
                                }
                                ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="<?= ROOT ?>/logout">Sign out</a></li>
                            </ul>
                        </div>
                    <?php
                    } else {
                    ?>
                        <a class="btn btn-primary ms-4" href="<?= ROOT ?>/login">Login</a>
                        <!--
                     <div class="dropdown text-end mx-4">
                        <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                           Signed Out
                        </a>
                        <ul class="dropdown-menu text-small me-5" style="position: absolute; left:-50px;">
                            <li><a class="dropdown-item" href="<?= ROOT ?>/login">Log in</a></li>
                        </ul>
                    </div>
                    -->
                    <?php
                    }
                    ?>
            </div>
        </div>
    </nav>

    <main class="container-fluid mt-4 mx-0" style="margin-bottom: 70px;">