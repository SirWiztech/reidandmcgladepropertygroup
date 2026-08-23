<?php
$pageTitle = 'News & Guides';
require_once 'includes/functions.php';

$posts = getBlogPosts();
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>News & Guides</h1>
    <p>Helpful articles, market updates, and property tips from our team.</p>

    <div class="blog-grid" style="margin-top: 30px;">
        <?php foreach ($posts as $post): ?>
        <article>
            <?php if (!empty($post['image'])): ?>
            <img src="/uploads/blog/<?= $post['image'] ?>" alt="<?= $post['title'] ?>" style="width:100%; height:180px; object-fit:cover; border-radius:8px; margin-bottom:12px;">
            <?php endif; ?>
            <span style="font-size:0.8rem; color:var(--gray);"><?= date('d M Y', strtotime($post['date'])) ?> · <?= $post['category'] ?? '' ?></span>
            <h3 style="margin-top:8px;"><a href="/blog-single.php?slug=<?= $post['slug'] ?>"><?= $post['title'] ?></a></h3>
            <p><?= $post['excerpt'] ?></p>
            <a href="/blog-single.php?slug=<?= $post['slug'] ?>" class="btn btn-outline" style="color:var(--green); border-color:var(--green);">Read More</a>
        </article>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
