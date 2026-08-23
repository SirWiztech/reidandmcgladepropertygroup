<?php
$pageTitle = 'Report a Repair';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type' => 'repair',
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'property_address' => $_POST['property_address'] ?? '',
        'issue_type' => $_POST['issue_type'] ?? '',
        'urgency' => $_POST['urgency'] ?? '',
        'description' => $_POST['description'] ?? ''
    ];
    logLead($data);
    $success = true;
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Report a Repair</h1>
        <p>Let us know about any maintenance issues with your property.</p>
    </div>
</div>

<section class="section">
    <div class="container container-narrow">
        <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            Thank you! Your repair request has been submitted. We'll be in touch shortly.
        </div>
        <?php else: ?>
        <p style="margin-bottom: 30px;">If you're a tenant managed by Reid & McGlade, please complete the form below and we'll arrange for a contractor to visit as soon as possible.</p>
        
        <form method="POST" class="admin-card">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="urgency">Urgency Level *</label>
                    <select id="urgency" name="urgency" required>
                        <option value="">Select urgency</option>
                        <option value="emergency">Emergency (24hr)</option>
                        <option value="urgent">Urgent (48hr)</option>
                        <option value="routine">Routine (1 week)</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="property_address">Property Address *</label>
                <input type="text" id="property_address" name="property_address" required placeholder="Full address including postcode">
            </div>
            <div class="form-group">
                <label for="issue_type">Issue Type *</label>
                <select id="issue_type" name="issue_type" required>
                    <option value="">Select issue type</option>
                    <option value="plumbing">Plumbing</option>
                    <option value="electrical">Electrical</option>
                    <option value="heating">Heating/Boiler</option>
                    <option value="roofing">Roofing</option>
                    <option value="pest">Pest Control</option>
                    <option value="appliance">Appliance Fault</option>
                    <option value="lock">Locks/Security</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="description">Description of Issue *</label>
                <textarea id="description" name="description" rows="5" required placeholder="Please describe the issue in detail, including when it started and any relevant information."></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Submit Repair Request</button>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
