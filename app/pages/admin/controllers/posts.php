<?php
if ($action == 'add') {
    if (!empty($_POST)) {
        // validate
        $errors = [];

        if (empty($_POST['title'])) {
            $errors['title'] = "Title is required";
        }

        if (empty($_POST['category_id'])) {
            $errors['category'] = "Category is required";
        }

        //validate image
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!empty($_FILES['image']['name'])) {
            $destination = "";
            $folder = "";
            if (!in_array($_FILES['image']['type'], $allowed)) {
                $errors['image'] = "Featured image format not supported";
            }
        } else {
            $errors['image'] = "Featured image is required";
        }

        // create slug
        $slug = str_to_url($_POST['title']);

        // check for existing slub
        $query = "SELECT * FROM blog_posts WHERE slug=:slug LIMIT 1";
        $slugq = query($query, ['slug' => $slug]);

        if ($slugq) {
            $slug .= rand(1, 99);
        }

        if (empty($errors)) {
            // save to database
            $new_content = remove_images_from_content($_POST['content'], "/assets/images/posts/", $id);

            $data = [];
            $data['title'] = $_POST['title'];
            $data['content'] = $new_content;
            $data['category_id'] = $_POST['category_id'];
            $data['slug'] = $slug;
            $data['user_id'] = $_SESSION['user'];

            // insert post record
            $query = "INSERT INTO blog_posts (title, content, slug, category_id, user_id) VALUES (:title, :content, :slug, :category_id, :user_id)";
            $id = ins_query($query, $data);

            // upload image
            $folder = POST_IMGS . $id . "/";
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

            // update image column of new post row to post id
            $data = [];
            $data['id'] = $id;
            $query = "UPDATE blog_posts SET image=:id WHERE id=:id";
            query($query, $data);

            redirect('admin/posts');
        }
    }
} else if ($action == 'edit') {
    // edit post
    $query = "SELECT * FROM blog_posts WHERE id=:id LIMIT 1";
    $row = query_row($query, ['id' => $id]);

    if (!empty($_POST)) {

        if ($row) {
            $errors = [];

            if (empty($_POST['title'])) {
                $errors['title'] = "Title is required";
            }

            if (empty($_POST['category_id'])) {
                $errors['category'] = "Category is required";
            }

            // validate image
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];

            if (!empty($_FILES['image']['name'])) {
                $destination = ""; //getcwd() . "\\assets\\images\posts\\" . $id;
                $folder = "";
                if (!in_array($_FILES['image']['type'], $allowed)) {
                    $errors['image'] = "Image format not supported " . $_FILES['image']['type'] . " - <pre>" . print_r($allowed) . "</pre>";
                } else {

                    $folder = POST_IMGS . $id . "/";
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
                $new_content = remove_images_from_content($_POST['content'], "/assets/images/posts/", $id);
                $new_content = remove_root_from_content($new_content);

                $data = [];
                $data['title']    = $_POST['title'];
                $data['content']  = $new_content;
                $data['category_id']   = $_POST['category_id'];
                $data['id']       = $id;

                $query = "update blog_posts set title = :title, content = :content, category_id = :category_id where id = :id limit 1";
                query($query, $data);
                redirect('admin/posts');
            }
        }
    }
} else if ($action == 'delete') {
    // edit post
    $query = "SELECT * FROM blog_posts WHERE id=:id LIMIT 1";
    $row = query_row($query, ['id' => $id]);

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        if ($row) {
            // delete post
            $data = [];
            $data['id'] = $id;

            $query = "DELETE FROM blog_posts WHERE id=:id LIMIT 1";
            query($query, $data);

            if (file_exists(POST_IMGS . $id . "/" . $row['image'] . ".jpg")) {
                unlink(POST_IMGS . $id . "/" . $row['image'] . ".jpg");
            }
            redirect('admin/posts');
        }
    }
}
