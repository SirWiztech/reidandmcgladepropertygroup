<?php
$pageTitle = 'Stamp Duty Calculator';
require_once '../includes/functions.php';
?>
<?php include '../includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Stamp Duty Calculator</h1>
        <p>Estimate how much stamp duty land tax you'll pay on your property purchase.</p>
    </div>
</div>

<section class="section">
    <div class="container container-narrow">
        <div class="calculator-card">
            <div class="form-group">
                <label for="property-price">Property Price (£)</label>
                <input type="number" id="property-price" placeholder="Enter property price" min="0" step="1000">
            </div>
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" id="first-time-buyer" style="width: auto;">
                    I'm a first-time buyer
                </label>
            </div>
            <button type="button" class="btn btn-primary" style="width: 100%;" onclick="updateStampDuty()">Calculate</button>
            
            <div class="calculator-result" id="result" style="display: none;">
                <p style="margin-bottom: 8px; color: var(--gray-600);">Estimated Stamp Duty:</p>
                <div class="calculator-result-amount" id="duty-amount">£0</div>
                <p style="margin-top: 8px; font-size: 0.85rem; color: var(--gray-400);">This is an estimate only. Please consult a solicitor for an exact figure.</p>
            </div>
        </div>
        
        <div style="margin-top: 40px;">
            <h2>How Stamp Duty Works</h2>
            <p>Stamp Duty Land Tax (SDLT) is a tax paid when you buy a property over a certain threshold in England and Northern Ireland. Scotland and Wales have their own equivalents.</p>
            
            <h3 style="margin-top: 24px; color: var(--green-600);">Standard Rates (2024/25)</h3>
            <table style="margin-top: 16px;">
                <tr><th>Property Price</th><th>Tax Rate</th></tr>
                <tr><td>Up to £125,000</td><td>0%</td></tr>
                <tr><td>£125,001 - £250,000</td><td>2%</td></tr>
                <tr><td>£250,001 - £925,000</td><td>5%</td></tr>
                <tr><td>£925,001 - £1,500,000</td><td>10%</td></tr>
                <tr><td>Over £1,500,000</td><td>12%</td></tr>
            </table>
            
            <h3 style="margin-top: 24px; color: var(--green-600);">First-Time Buyer Relief</h3>
            <p>First-time buyers pay no stamp duty on properties up to £300,000, and 5% on properties between £300,001 and £500,000.</p>
        </div>
    </div>
</section>

<script>
function updateStampDuty() {
    const price = parseInt(document.getElementById('property-price').value) || 0;
    const isFirstTime = document.getElementById('first-time-buyer').checked;
    const result = document.getElementById('result');
    const amount = document.getElementById('duty-amount');
    
    if (price <= 0) {
        result.style.display = 'none';
        return;
    }
    
    const duty = calculateStampDuty(price, isFirstTime);
    amount.textContent = '£' + duty.toLocaleString();
    result.style.display = 'block';
}

// Update on input
document.getElementById('property-price').addEventListener('input', updateStampDuty);
document.getElementById('first-time-buyer').addEventListener('change', updateStampDuty);
</script>

<?php include '../includes/footer.php'; ?>
