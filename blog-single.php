<?php
require_once 'includes/functions.php';

$slug = $_GET['slug'] ?? '';
$post = getBlogPost($slug);

if (!$post) {
    $pageTitle = 'Post Not Found';
    include 'includes/header.php';
    echo '<div class="container"><h1>Post not found</h1><p><a href="/blog.php">Back to blog</a></p></div>';
    include 'includes/footer.php';
    exit;
}

$pageTitle = $post['title'];
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="max-width: 800px; margin-top: 40px;">
    <a href="/blog.php" style="color:var(--green);">&larr; Back to News</a>
    <h1 style="margin: 20px 0 8px;"><?= $post['title'] ?></h1>
    <p style="color:var(--gray); margin-bottom: 30px;">
        <?= date('d M Y', strtotime($post['date'])) ?> · <?= $post['author'] ?? '' ?> · <?= $post['category'] ?? '' ?>
    </p>

    <?php if (!empty($post['image'])): ?>
    <img src="/uploads/blog/<?= $post['image'] ?>" alt="<?= $post['title'] ?>" style="width:100%; max-height:400px; object-fit:cover; border-radius:12px; margin-bottom:30px;">
    <?php endif; ?>

    <div class="blog-content" style="line-height: 1.8; font-size: 1.1rem;">
        <?= $post['content'] ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
