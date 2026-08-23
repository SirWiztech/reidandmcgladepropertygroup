<?php
$pageTitle = 'Book a Valuation';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type' => $_POST['type'] ?? 'valuation',
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'postcode' => $_POST['postcode'] ?? '',
        'message' => $_POST['message'] ?? ''
    ];
    logLead($data);
    $success = true;
}
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>Book a Valuation</h1>
    <?php if (isset($success)): ?>
    <div class="alert success">Thank you! We'll be in touch shortly.</div>
    <?php else: ?>
    <form method="POST" class="valuation-form">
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
            <label>Postcode *</label>
            <input type="text" name="postcode" required>
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea name="message" rows="4"></textarea>
        </div>
        <input type="hidden" name="type" value="valuation">
        <button type="submit" class="btn btn-primary">Submit Request</button>
    </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
