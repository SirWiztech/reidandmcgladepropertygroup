<?php
$pageTitle = 'Terms of Service';
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Terms of Service</h1>
    </div>
</div>

<section class="section">
    <div class="container container-narrow">
        <p><strong>Last updated:</strong> <?= date('d F Y') ?></p>
        
        <h2 style="margin-top: 30px;">1. About Us</h2>
        <p><?= SITE_NAME ?> is a property agency registered at <?= SITE_ADDRESS ?>.</p>
        
        <h2 style="margin-top: 30px;">2. Our Services</h2>
        <p>We provide residential property sales, lettings, and property management services in Flintshire and surrounding areas.</p>
        
        <h2 style="margin-top: 30px;">3. Property Information</h2>
        <p>While we endeavour to ensure property details are accurate, they are provided as a guide. Buyers should verify all information independently.</p>
        
        <h2 style="margin-top: 30px;">4. Liability</h2>
        <p>We are not liable for any loss or damage arising from the use of information on this website, except as required by law.</p>
        
        <h2 style="margin-top: 30px;">5. Contact</h2>
        <p>For enquiries about these terms, contact us at: <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
