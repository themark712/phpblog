<?php
if ($action == 'add') {
    if (!empty($_POST)) {
        // validate
        $errors = [];

        if (empty($_POST['category'])) {
            $errors['category'] = "Category name is required";
        }

        // check for existing category
        $query = "SELECT * FROM blog_categories WHERE category=:category LIMIT 1";
        $category = query($query, ['category' => $_POST['category']]);

        if ($category) {
            $errors['category'] = "Category name already exisits";
        } 

        // create slug
        $slug=str_to_url($_POST['category']);
        
        // check for existing slub
        $query = "SELECT * FROM blog_categories WHERE slug=:slug LIMIT 1";
        $slugq = query($query, ['slug' => $slug]);

        if ($slugq) {
            $slug .= rand(1,99);
        } 

        if (empty($errors)) {
            // save to database
            $data = [];
            $data['category'] = $_POST['category'];
            $data['disabled'] = $_POST['disabled'];
            $data['slug'] = $slug;

            // insert user record
            $query = "INSERT INTO blog_categories (category, slug, disabled) VALUES (:category, :slug, :disabled)";
            query($query, $data);
            
            redirect('admin/categories');
        }
    }
} else if ($action == 'edit') {
    // edit user
    $query = "SELECT * FROM blog_categories WHERE id=:id LIMIT 1";
    $row = query_row($query, ['id' => $id]);

    if (!empty($_POST)) {

        if ($row) {
            $errors = [];

            if (empty($_POST['category'])) {
                $errors['category'] = "Category is required";
            }

            if (empty($errors)) {
                // save to database
                $data = [];
                $data['category'] = $_POST['category'];
                $data['disabled'] = $_POST['disabled'];
                $data['id'] = $id;

                $query = "UPDATE blog_categories SET category=:category, disabled=:disabled WHERE id=:id LIMIT 1";
                
                query($query, $data);
                redirect('admin/categories');
            }
        }
    }
} else if ($action == 'delete') {
    // edit user
    $query = "SELECT * FROM blog_categories WHERE id=:id LIMIT 1";
    $row = query_row($query, ['id' => $id]);

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        if ($row) {
            // delete user
            $data = [];
            $data['id'] = $id;

            $query = "DELETE FROM blog_categories WHERE id=:id LIMIT 1";
            query($query, $data);

            redirect('admin/categories');
        }
    }
}
