<?php
$pageTitle = 'Landlord Services';
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Landlord Services</h1>
        <p>Comprehensive property management solutions to maximize your investment.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Us?</h2>
            <p>We offer a full range of services to make your life as a landlord easier and more profitable.</p>
        </div>
        
        <div class="lifestyle-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
                <div class="mega-menu-icon" style="background: var(--green-100); color: var(--green-600); margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Full Management</h3>
                <p style="color: var(--gray-600);">We handle everything from tenant finding to maintenance, so you don't have to.</p>
            </div>
            <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
                <div class="mega-menu-icon" style="background: var(--green-100); color: var(--green-600); margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                </div>
                <h3>Tenant Finding</h3>
                <p style="color: var(--gray-600);">Professional marketing and vetting to find the right tenants quickly.</p>
            </div>
            <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
                <div class="mega-menu-icon" style="background: var(--green-100); color: var(--green-600); margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h3>Rent Collection</h3>
                <p style="color: var(--gray-600);">Prompt rent collection with detailed statements and transparent accounting.</p>
            </div>
            <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
                <div class="mega-menu-icon" style="background: var(--green-100); color: var(--green-600); margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
                <h3>Maintenance</h3>
                <p style="color: var(--gray-600);">24/7 repair reporting and management with trusted local contractors.</p>
            </div>
            <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
                <div class="mega-menu-icon" style="background: var(--green-100); color: var(--green-600); margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                </div>
                <h3>Legal Compliance</h3>
                <p style="color: var(--gray-600);">We ensure your property meets all legal requirements and safety standards.</p>
            </div>
            <div style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
                <div class="mega-menu-icon" style="background: var(--green-100); color: var(--green-600); margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <h3>Regular Inspections</h3>
                <p style="color: var(--gray-600);">Routine property inspections to protect your investment.</p>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="/valuation.php?type=landlord" class="btn btn-primary btn-lg">Get a Lettings Valuation</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
