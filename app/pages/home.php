<?php
$page_title = APP_NAME . " - Home Page";
require "includes/header.php";
include "includes/slider.php";
?>


<div class="mt-3 col-10 mx-auto">
    <h2>Featured</h2>
    <div class="row mb-2">
        
        <?php 
        $query = "SELECT p.*,c.category FROM blog_posts p  LEFT JOIN blog_categories c ON p.category_id=c.id ORDER BY ID DESC LIMIT 4";
        $rows = query($query);

        if($rows) {
            foreach($rows as $row) {
                include '../app/pages/includes/post-card.php';
            }
        } else {
            echo "no items found";
        }
        ?>
        <!--
        <div class="col-md-6">
            <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-lg h-md-250 position-relative">
                <div class="col-7 p-4 d-flex flex-column position-static">
                    <strong class="d-inline-block mb-2 text-success">News</strong>
                    <h3 class="mb-0 news">News post title</h3>
                    <div class="mb-1 text-muted">Nov 11</div>
                    <p class="card-text mb-auto">this is a wider card blah blah blah</p>
                    <a href="#" class="stretched-link">Continue reading</a>
                </div>
                <div class="col-5 d-lg-block">
                    <img src="<?= ROOT ?>/assets/images/news.jpg" alt="" class="float-end" width="200" height="250">
                </div>
            </div>
        </div>
        -->
    </div>
</div>






<?php
require "includes/footer.php";
?>