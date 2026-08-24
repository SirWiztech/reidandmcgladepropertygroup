<?php
$pageTitle = 'Contact Us';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type' => 'contact',
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'message' => $_POST['message'] ?? ''
    ];
    logLead($data);
    $success = true;
}
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>Contact Us</h1>
    <p>We'd love to hear from you. Get in touch using the form below, or reach us directly.</p>

    <?php if (isset($success)): ?>
    <div class="alert success">Thank you! We'll get back to you shortly.</div>
    <?php else: ?>

    <div class="contact-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px;">
        <div>
            <form method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone">
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <div>
            <h3>Get in Touch</h3>
            <p><strong>Email:</strong> <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
            <p><strong>Phone:</strong> 01352 123456</p>
            <p><strong>Address:</strong> 42 Church Street, Flint, CH6 5AN</p>
            <p style="margin-top: 20px;"><strong>Office Hours:</strong></p>
            <p>Monday – Friday: 9:00am – 5:30pm</p>
            <p>Saturday: 9:00am – 2:00pm</p>
            <p>Sunday: Closed</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Office Map -->
<section class="section" style="padding: 0;">
    <div class="container">
        <h3 style="margin-bottom: 16px;"><i class='bx bx-map' style="margin-right:8px;"></i>Find Us</h3>
        <div id="office-map" style="height: 400px; border-radius: 12px; overflow: hidden;"></div>
    </div>
</section>

<script>
(function() {
    var map = L.map('office-map').setView([53.2480, -3.1370], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker([53.2480, -3.1370]).addTo(map)
        .bindPopup('<strong>Reid & McGlade Property Group</strong><br>52 Church St, Flint CH6 5AE')
        .openPopup();
})();
</script>

<?php include 'includes/footer.php'; ?>
