<?php
$page_title = APP_NAME . " - Search";
require "includes/header.php";
include "includes/slider.php";
?>


<div class="mt-3 mx-auto col-md-10">
    <h2>Category</h2>
    <div class="row mb-2">

        <?php
        $limit = 10;
        $offset = ($PAGE['page_number'] - 1) * $limit;

        $category = $url[1] ?? null;

        if ($category) {
            $data = [];
            $data['category'] = $category;
            $query = "SELECT p.*,c.category FROM blog_posts p  LEFT JOIN blog_categories c ON p.category_id=c.id ";
            $query .= " WHERE p.category_id IN (SELECT id FROM blog_categories WHERE slug=:category && disabled=0) ";
            $query .= "ORDER BY ID DESC LIMIT $limit OFFSET $offset";
            $rows = query($query, $data);
        }
        
        if (!empty($rows)) {
            foreach ($rows as $row) {
                include '../app/pages/includes/post-card.php';
            }
        } else {
            echo "no items found";
        }
        ?>
    </div>
</div>

<div class="row col-md-10 mx-auto">
    <div class="col-6">
        <a class="btn btn-primary sub float-start" href="<?= $PAGE['first_link'] ?>">First Page</a>
    </div>
    <div class="col-3">
        <a class="btn btn-primary sub float-end" href="<?= $PAGE['prev_link'] ?>">Previous Page</a>
    </div>
    <div class="col-3">
        <a class="btn btn-primary sub float-end" href="<?= $PAGE['next_link'] ?>">Next Page</a>
    </div>
</div>

<?php
require "includes/footer.php";
?>