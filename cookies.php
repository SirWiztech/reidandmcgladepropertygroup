<?php
$pageTitle = 'Cookie Policy';
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Cookie Policy</h1>
    </div>
</div>

<section class="section">
    <div class="container container-narrow">
        <p><strong>Last updated:</strong> <?= date('d F Y') ?></p>
        
        <h2 style="margin-top: 30px;">What Are Cookies?</h2>
        <p>Cookies are small text files stored on your device when you visit our website. They help us improve your browsing experience.</p>
        
        <h2 style="margin-top: 30px;">Cookies We Use</h2>
        <ul style="margin-top: 16px; line-height: 2;">
            <li><strong>Essential cookies:</strong> Required for the website to function (e.g., session management).</li>
            <li><strong>Analytics cookies:</strong> Help us understand how visitors use our site (e.g., Google Analytics).</li>
            <li><strong>Marketing cookies:</strong> Used to deliver relevant advertisements.</li>
        </ul>
        
        <h2 style="margin-top: 30px;">Managing Cookies</h2>
        <p>You can control cookies through your browser settings. Disabling essential cookies may affect website functionality.</p>
        
        <h2 style="margin-top: 30px;">Contact</h2>
        <p>For questions about our cookie policy, contact us at: <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
