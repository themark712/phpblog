<?php
$page_title = APP_NAME . " - Login";

if (!empty($_POST)) {
    // validate
    $errors = [];

    $query = "SELECT * FROM blog_users WHERE (email=:username OR username=:username) AND password=:password LIMIT 1";
    $row = query($query, ['username' => $_POST['username'],'password' => $_POST['password']]);

    if ($row) {
        // check password
        $data = [];

        //if (password_verify($_POST['password'], $row[0]['password'])) {
            
            // grant access
            authenticate($row);
            redirect('home');
        //} 
        /*
        else {
            $errors['login'] = "Login failed1. Check login credentials.";
        }
        */
    } else {
        $errors['login'] = "Login failed2. Check login credentials.";
    }
}

require "includes/header.php";
?>

<form method="post" class=" w-50 m-auto">
    <img class="mb-4 rounded-circle shadow mx-auto d-block" src="assets/images/logo.jpg" alt="" width="92" height="92" style="object-fit: cover;">
    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
    <?php if(!empty($errors)):?>
        <div class="alert alert-danger p-2 ps-3"><?=$errors['login'];?></div>
    <?php endif;?>
    <div class="form-floating">
        <input name="username" type="username" class="form-control" id="floatingInput" placeholder="Username or email" value="<?=old_value('username')?>">
        <label for="floatingInput">Username or email</label>
    </div>
    <div class="form-floating">
        <input name="password" type="password" class="form-control" id="floatingPassword" placeholder="Password">
        <label for="floatingPassword">Password</label>
    </div>
    <div class="my-2">
        Don't have an account? <a href="signup">Sign up here</a>
    </div>
    <div class="form-check text-start my-3">
        <input name="remember" class="form-check-input" type="checkbox" value="1" id="remember">
        <label class="form-check-label" for="remember">
            Remember me
        </label>
    </div>
    <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
    <p class="mt-5 mb-3 text-body-secondary">&copy; <?php echo date("Y"); ?></p>
</form>
<?php
require "includes/footer.php";
?>