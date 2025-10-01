<?php
$isAdmin = false;

if (!empty($_SESSION['role'])) {
    if ($_SESSION['role'] == "admin") {
        $isAdmin = true;
    }
}

if (!$isAdmin) {
    redirect('home');
}

$section = $url[1] ?? 'admin';
$action = $url[2] ?? 'view';
$id = $url[3] ?? 0;

$filename = "../app/pages/admin/" . $section . ".php";
//echo $section;
if (!file_exists($filename)) {
    $filename = "../app/pages/admin/404.php";
}

// users controller
if ($section == 'users') {
    require_once "../app/pages/admin/controllers/users.php";
}

// categories controller
if ($section == 'categories') {
    require_once "../app/pages/admin/controllers/categories.php";
}

// posts controller
if ($section == 'posts') {
    require_once "../app/pages/admin/controllers/posts.php";
}
?>

<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
    <script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">
    <title><?= APP_NAME ?> - Admin</title>
    <link href="<?= ROOT ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="<?= ROOT ?>/assets/css/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= ROOT ?>/assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= ROOT ?>/assets/summernote/summernote-lite.min.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-primary py-2" data-bs-theme="dark">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $section == 'admin' ? 'active' : '' ?>" href="<?= ROOT ?>/admin"><i class="bi bi-speedometer me-2"></i>Admin Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $section == 'users' ? 'active' : '' ?>" href="<?= ROOT ?>/admin/users"><i class="bi bi-people me-2"></i>Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $section == 'categories' ? 'active' : '' ?>" href="<?= ROOT ?>/admin/categories"><i class="bi bi-filter-square-fill me-2"></i>Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $section == 'posts' ? 'active' : '' ?>" href="<?= ROOT ?>/admin/posts"><i class="bi bi-file-earmark-richtext me-2"></i>Posts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= ROOT ?>/home"><i class="bi bi-house-fill me-2"></i>Front End</a>
                    </li>
                    <!--
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Dropdown</a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <a class="dropdown-item" href="#">Something else here</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= ROOT ?>/logout">Sign Out</a>
                        </div>
                    </li>
                    -->
                </ul>
                <!--
      <form class="d-flex">
        <input class="form-control me-sm-2" type="search" placeholder="Search">
        <button class="btn btn-secondary my-2 my-sm-0" type="submit">Search</button>
      </form>
        -->
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
                <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="sidebarMenuLabel">Company name</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 <?= $section == 'admin' ? 'active' : '' ?>" href="<?= ROOT ?>/admin">
                                    <i class="bi bi-speedometer"></i>
                                    Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link  <?= $section == 'users' ? ' active' : '' ?> d-flex align-items-center gap-2" aria-current="page" href="<?= ROOT ?>/admin/users">
                                    <i class="bi bi-people"></i>
                                    Users
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 <?= $section == 'categories' ? 'active' : '' ?>" aria-current="page" href="<?= ROOT ?>/admin/categories">
                                    <i class="bi bi-filter-square-fill"></i>
                                    Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 <?= $section == 'posts' ? 'active' : '' ?>" aria-current="page" href="<?= ROOT ?>/admin/posts">
                                    <i class="bi bi-file-earmark-richtext"></i>
                                    Posts
                                </a>
                            </li>
                        </ul>

                        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-body-secondary text-uppercase">
                            <span>OTHER</span>
                            <a class="link-secondary" href="#" aria-label="Add a new report">
                                <i class="bi bi-plus-circle"></i>
                            </a>
                        </h6>
                        <ul class="nav flex-column mb-auto">
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2" href="<?= ROOT ?>/home">
                                    <i class="bi bi-house-fill"></i>
                                    Front end
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Blog Admin</h1>
                    <!--
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class=" me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                        </div>
                    </div>
                    -->
                </div>
                <?php
                if ($section == 'admin') { ?>
                    <h3>Admin Home</h3>
                    <div class="row justify-content-center">
                        <div class="m-1 col-md-4 bg-light rounded shadow border text-center">
                            <h3><i class="bi bi-person-video3"></i></h3>
                            <div>
                                Users
                            </div>
                            <?php
                            $query = "SELECT COUNT(id) AS num FROM blog_users";
                            $users = query_row($query);
                            ?>
                            <h1 class="normal"><?= $users['num'] ?></h1>
                        </div>
                        <div class="m-1 col-md-4 bg-light rounded shadow border text-center">
                            <h3><i class="bi bi-person-video3"></i></h3>
                            <div>
                                Categories
                            </div>
                            <?php
                            $query = "SELECT COUNT(id) AS num FROM blog_categories";
                            $cat = query_row($query);
                            ?>
                            <h1 class="normal"><?= $cat['num'] ?></h1>
                        </div>
                        <div class="m-1 col-md-4 bg-light rounded shadow border text-center">
                            <h3><i class="bi bi-person-video3"></i></h3>
                            <div>
                                Posts
                            </div>
                            <?php
                            $query = "SELECT COUNT(id) AS num FROM blog_posts";
                            $posts = query_row($query);
                            ?>
                            <h1 class="normal"><?= $posts['num'] ?></h1>
                        </div>
                    </div>
                <?php } else {
                    require_once $filename;
                }
                ?>
            </main>
        </div>
    </div>
    <script src="<?= ROOT ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="<?= ROOT ?>/assets/summernote/summernote-lite.min.js"></script>
    <script>
        $('#summernote').summernote({
            placeholder: 'Hello Bootstrap 5',
            tabsize: 2,
            height: 200
        });
        $('#summernotea').summernote({
            placeholder: 'Hello Bootstrap 5',
            tabsize: 2,
            height: 200
        });
    </script>
</body>

</html>