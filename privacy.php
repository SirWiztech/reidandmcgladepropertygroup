<?php
$pageTitle = 'Privacy Policy';
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Privacy Policy</h1>
    </div>
</div>

<section class="section">
    <div class="container container-narrow">
        <p><strong>Last updated:</strong> <?= date('d F Y') ?></p>
        
        <h2 style="margin-top: 30px;">1. Information We Collect</h2>
        <p>We collect information you provide directly, including: name, email, phone number, and property preferences when you contact us or submit a form.</p>
        
        <h2 style="margin-top: 30px;">2. How We Use Your Information</h2>
        <p>We use your information to: respond to your enquiries, provide property search services, send market updates (with your consent), and improve our services.</p>
        
        <h2 style="margin-top: 30px;">3. Data Storage</h2>
        <p>Your data is stored securely on our systems. We do not sell or share your personal information with third parties for marketing purposes.</p>
        
        <h2 style="margin-top: 30px;">4. Your Rights</h2>
        <p>Under GDPR, you have the right to: access your data, correct inaccurate data, request deletion, and opt out of marketing communications.</p>
        
        <h2 style="margin-top: 30px;">5. Contact Us</h2>
        <p>For privacy-related enquiries, contact us at: <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
