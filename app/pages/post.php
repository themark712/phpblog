<?php
$page_title = APP_NAME . " - Blog";
require "includes/header.php";
?>


<div class="mt-3 mx-auto col-md-10">
    <h2>Post</h2>
    <div class="row mb-2 justify-content-center">

        <?php
        $slug = $url[1] ?? null;

        if ($slug) {
            $data = [];
            $data['slug'] = $slug;

            $query = "SELECT p.*, c.category FROM blog_posts p LEFT JOIN blog_categories c ON p.category_id=c.id WHERE p.slug=:slug ORDER BY id DESC LIMIT 1";
            $row = query_row($query, $data);
        }
        if (!empty($row)) {
        ?>
            <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-lg h-md-250 position-relative">
                <div class="col-3 d-lg-block">
                    <img class="bd-placeholder-img w-100" width="200" height="250" style="object-fit: cover;" src="<?= ROOT ?>/assets/images/posts/<?= $row['image'] ?>/<?= $row['image'] ?>.jpg">
                </div>
                <div class="col-9 p-4 d-flex flex-column position-static">
                    <strong class="d-inline-block mb-2 text-primary"><?= $row['category'] ?? 'Unclassified' ?></strong>
                    <h3 class="mb-0 news"><?= $row['title'] ?></h3>
                    <div class="mb-1 text-muted"><?= date("F d, Y", strtotime($row['date'])) ?></div>
                    <p class="card-text mb-auto"><?= nl2br(add_root_to_images($row['content'])) ?>
                    </p>
                </div>
            </div>
        <?php
        } else {
            echo "no items found";
        }
        ?>
    </div>
</div>

<?php
require "includes/footer.php";
?>