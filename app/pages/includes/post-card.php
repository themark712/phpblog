<div class="col-md-6">
    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-lg h-md-250 position-relative">
        <div class="col-7 p-4 d-flex flex-column position-static">
            <strong class="d-inline-block mb-2 text-primary"><?= $row['category'] ?? 'Unclassified' ?></strong>
            <h3 class="mb-0 news"><?= $row['title'] ?></h3>
            <div class="mb-1 text-muted"><?= date("F d, Y", strtotime($row['date'])) ?></div>
            <p class="card-text mb-auto"><?= substr($row['content'], 0, 30) ?> ...</p>
            <a href="<?= ROOT ?>/post/<?= $row['slug'] ?>" class="stretched-link">Continue reading</a>
        </div>
        <div class="col-5 d-lg-block">
            <img class="bd-placeholder-img w-100" width="200" height="250" style="object-fit: cover;" src="<?= ROOT ?>/assets/images/posts/<?= $row['image'] ?>/<?= $row['image'] ?>.jpg">
        </div>
    </div>
</div>