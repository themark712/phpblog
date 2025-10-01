<?php
$page_title = APP_NAME . " - Sign Up";
if (!empty($_POST)) {
    // validate
    $errors = [];

    if (empty($_POST['username'])) {
        $errors['username'] = "Username is required";
    }

    $query = "SELECT * FROM blog_users WHERE email=:email LIMIT 1";
    $email = query($query, ['email' => $_POST['email']]);

    if (empty($_POST['email'])) {
        $errors['email'] = "Email is required";
    } else 
    if ($email) {
        $errors['email'] = "Email already exisits";
    } else 
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Not a valid email";
    }

    if (empty($_POST['terms'])) {
        $errors['terms'] = "You must agree to the terms";
    }

    if (empty($_POST['password'])) {
        $errors['password'] = "Password is required";
    }

    if (empty($_POST['passwordc'])) {
        $errors['passwordc'] = "You must confirm your password";
    }

    if ($_POST['password'] != $_POST['passwordc']) {
        $errors['passwordc'] = "Passwords do not match";
    }

    if (empty($errors)) {
        // save to database
        $data = [];
        $data['username'] = $_POST['username'];
        $data['email'] = $_POST['email'];
        $data['password'] = $_POST['password']; //password_hash($_POST['password'], PASSWORD_DEFAULT);
        $data['role'] = "user";

        $query = "INSERT INTO blog_users (username, email, password, role) VALUES (:username, :email, :password, :role)";

        query($query, $data);
        redirect('login');
    }
}
require "includes/header.php";
?>
<form method="post" class=" w-50 m-auto">
    <img class="mb-4 rounded-circle shadow mx-auto d-block" src="assets/images/logo.jpg" alt="" width="92" height="92" style="object-fit: cover;">
    <h1 class="h3 mb-3 fw-normal">Create account</h1>

    <?php if (!empty($errors)) : ?>
    <div class="alert alert-danger p-2 ps-3">
        Registration failed:<br>
    <?php endif; ?>
    </div>
    <div class="form-floating mt-2">
        <input name="username" type="text" class="form-control" id="username" placeholder="user name" maxlength="25" value=<?= old_value('username') ?>>
        <label for="username">User name</label>
    </div>
    <?php if (!empty($errors['username'])) : ?>
        <div class="text-danger ms-2"><?= $errors['username'] ?></div>
    <?php endif; ?>
    <div class="form-floating mt-2">
        <input name="email" type="email" class="form-control" id="email" placeholder="name@example.com" value=<?= old_value('email') ?>>
        <label for="email">Email address</label>
    </div>
    <?php if (!empty($errors['email'])) : ?>
        <div class="text-danger ms-2"><?= $errors['email'] ?></div>
    <?php endif; ?>
    <div class="form-floating mt-2">
        <input name="password" type="password" class="form-control" id="password" placeholder="Password" maxlength="16">
        <label for="password">Password</label>
    </div>
    <?php if (!empty($errors['password'])) : ?>
        <div class="text-danger ms-2"><?= $errors['password'] ?></div>
    <?php endif; ?>
    <div class="form-floating mt-2">
        <input name="passwordc" type="password" class="form-control" id="passwordc" placeholder="Confirm password">
        <label for="passwordc">Confirm Password</label>
    </div>
    <?php if (!empty($errors['passwordc'])) : ?>
        <div class="text-danger ms-2"><?= $errors['passwordc'] ?></div>
    <?php endif; ?>
    <div class="form-check text-start mt-2">
        <input name="terms" class="form-check-input" type="checkbox" value="terms" id="terms" <?= old_checked('terms') ?>>
        <label class="form-check-label" for="terms">
            Accept terms and conditions
        </label>
    </div>
    <?php if (!empty($errors['terms'])) : ?>
        <div class="text-danger ms-2"><?= $errors['terms'] ?></div>
    <?php endif; ?>
    <button class="btn btn-primary w-100 py-2" type="submit">Create Account</button>
    <div class="my-2">
        Already have an account? <a href="login">Sign in here</a>
    </div>
    <p class="mt-5 mb-3 text-body-secondary">&copy; <?php echo date("Y"); ?></p>
</form>
<?php
require "includes/footer.php";
?>