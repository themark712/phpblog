<?php
if ($action == 'add') {
    if (!empty($_POST)) {
        // validate
        $errors = [];

        if (empty($_POST['username'])) {
            $errors['username'] = "User name is required";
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

        if (empty($_POST['password'])) {
            $errors['password'] = "Password is required";
        }

        if (empty($_POST['passwordc'])) {
            $errors['passwordc'] = "You must confirm your password";
        }

        if ($_POST['password'] != $_POST['passwordc']) {
            $errors['passwordc'] = "Passwords do not match";
        }

        //validate image
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!empty($_FILES['image']['name'])) {
            $destination = "";
            $folder="";
            if (!in_array($_FILES['image']['type'], $allowed)) {
                $errors['image'] = "Image format not supported";
            } 
        } else {
            //$errors['image'] = "No file selected";
        }

        if (empty($errors)) {
            // save to database
            $data = [];
            $data['username'] = $_POST['username'];
            $data['email'] = $_POST['email'];
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $data['role'] = $_POST['role'];

            // insert user record
            $query = "INSERT INTO blog_users (username, email, password, role) VALUES (:username, :email, :password, :role)";
            $id = ins_query($query, $data);
            
            // upload image
            $folder = USER_IMGS;
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
                resize_image($destination);
            }

            $ext = "";
            if ($_FILES['image']['type'] == "image/jpeg") {
                $ext = ".jpg";
                echo " - ";
            }
            $destination = $folder . $id . $ext;
            echo $destination;
            //$destination = $folder . time() . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], $destination);
            resize_image($destination);
            
            // update image column of new user row to user id
            $data = [];
            $data['id'] = $id;
            $query = "UPDATE blog_users SET image=:id WHERE id=:id";
            query($query, $data);

            redirect('admin/users');
        }
    }
} else if ($action == 'edit') {
    // edit user
    $query = "SELECT * FROM blog_users WHERE id=:id LIMIT 1";
    $row = query_row($query, ['id' => $id]);

    if (!empty($_POST)) {

        if ($row) {
            $errors = [];

            if (empty($_POST['username'])) {
                $errors['username'] = "Username is required";
            }

            $query = "SELECT id FROM blog_users WHERE email=:email && id != :id LIMIT 1";
            $email = query($query, ['email' => $_POST['email'], 'id' => $id]);

            
            if (empty($_POST['email'])) {
                $errors['email'] = "Email is required";
            } else 
            if ($email) {
                $errors['email'] = "Email already exisits";
            } else 
            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Not a valid email";
            }

            if (empty($_POST['password'])) {
            }

            if ($_POST['password'] != "" && $_POST['passwordc'] != "") {
                if ($_POST['password'] != $_POST['passwordc']) {
                    $errors['passwordc'] = "Passwords do not match";


                    if (empty($_POST['passwordc'])) {
                        $errors['passwordc'] = "You must confirm your password";
                    }
                }
            }

            // validate image
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];

            if (!empty($_FILES['image']['name'])) {
                $destination = ""; //getcwd() . "\\assets\\images\users\\" . $id;
                $folder = "";
                if (!in_array($_FILES['image']['type'], $allowed)) {
                    $errors['image'] = "Image format not supported " . $_FILES['image']['type'] . " - <pre>" . print_r($allowed) . "</pre>";
                } else {

                    $folder = USER_IMGS;
                    echo $folder;
                    if (!file_exists($folder)) {
                        mkdir($folder, 0777, true);
                        echo " 1 ";
                    }
                    $ext = "";
                    if ($_FILES['image']['type'] == "image/jpeg") {
                        $ext = ".jpg";
                        echo " - ";
                    }
                    $destination = $folder . $id . $ext;
                    move_uploaded_file($_FILES['image']['tmp_name'], $destination);
                    resize_image($destination);
                    echo " - ";
                }
                echo $_FILES['image']['tmp_name'];
            } else {
                //$errors['image'] = "No file selected";
            }

            if (empty($errors)) {
                // save to database
                $data = [];
                $data['username'] = $_POST['username'];
                $data['email'] = $_POST['email'];
                $data['role'] = $_POST['role'];
                $data['id'] = $id;

                if (empty($_POST['password'])) {
                    $query = "UPDATE blog_users SET username=:username, email=:email, role=:role,image=:id WHERE id=:id LIMIT 1";
                } else {
                    $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $query = "UPDATE blog_users SET username=:username, email=:email, password=:password, role=:role,image=id WHERE id=:id LIMIT 1";
                }

                query($query, $data);
                redirect('admin/users');
            }
        }
    }
} else if ($action == 'delete') {
    // edit user
    $query = "SELECT * FROM blog_users WHERE id=:id LIMIT 1";
    $row = query_row($query, ['id' => $id]);

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        if ($row) {
            // delete user
            $data = [];
            $data['id'] = $id;

            $query = "DELETE FROM blog_users WHERE id=:id LIMIT 1";
            query($query, $data);

            if (file_exists(USER_IMGS . $row['image'] . ".jpg")) {
                unlink(USER_IMGS . $row['image'] . ".jpg");
            }
            redirect('admin/users');
        }
    }
}
