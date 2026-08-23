<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> | <?= $pageTitle ?? 'Property Experts' ?></title>
    <meta name="description" content="<?= SITE_TAGLINE ?>. Find your dream home in Flintshire and surrounding areas.">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
</head>
<body>

<!-- Header Top Bar -->
<div class="header-top">
    <div class="container">
        <div class="header-top-left">
            <a href="tel:<?= SITE_PHONE ?>">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <?= SITE_PHONE ?>
            </a>
            <span style="opacity:0.5">|</span>
            <a href="mailto:<?= SITE_EMAIL ?>">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                <?= SITE_EMAIL ?>
            </a>
        </div>
        <div class="header-top-right">
            <a href="<?= FACEBOOK_URL ?>" target="_blank" rel="noopener" title="Facebook"><i class='bx bxl-facebook'></i></a>
            <a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" title="Instagram"><i class='bx bxl-instagram'></i></a>
            <a href="<?= TWITTER_URL ?>" target="_blank" rel="noopener" title="X / Twitter"><i class='bx bxl-twitter'></i></a>
            <a href="<?= LINKEDIN_URL ?>" target="_blank" rel="noopener" title="LinkedIn"><i class='bx bxl-linkedin'></i></a>
        </div>
    </div>
</div>

<!-- Header Main -->
<header class="site-header">
    <div class="header-main">
        <div class="container">
            <a href="/" class="logo">
                <img src="/images/logo.jpg" alt="<?= SITE_NAME ?>" style="height:50px; width:auto; border-radius:4px;">
                <div class="logo-text">
                    <h1>Reid &amp; McGlade</h1>
                    <span>Property Group</span>
                </div>
            </a>

            <nav class="main-nav">
                <ul>
                    <li>
                        <a href="/properties.php?tenure=sale">
                            <i class='bx bx-home-alt-2'></i> Buy
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </a>
                        <div class="mega-menu">
                            <div class="mega-menu-grid">
                                <a href="/properties.php?tenure=sale" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Properties for Sale</h4>
                                        <p>Browse our full portfolio</p>
                                    </div>
                                </a>
                                <a href="/valuation.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Book a Valuation</h4>
                                        <p>Get your property valued</p>
                                    </div>
                                </a>
                                <a href="/guides/buyers-guide.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Buyer's Guide</h4>
                                        <p>Everything you need to know</p>
                                    </div>
                                </a>
                                <a href="/calculators/stamp-duty.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h8M8 14h4"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Stamp Duty Calculator</h4>
                                        <p>Estimate your costs</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="/properties.php?tenure=rent">
                            <i class='bx bx-key'></i> Rent
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </a>
                        <div class="mega-menu">
                            <div class="mega-menu-grid">
                                <a href="/properties.php?tenure=rent" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Properties to Rent</h4>
                                        <p>Find your perfect rental</p>
                                    </div>
                                </a>
                                <a href="/valuation.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Rental Valuation</h4>
                                        <p>Let your property</p>
                                    </div>
                                </a>
                                <a href="/guides/renters-guide.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Renter's Guide</h4>
                                        <p>Tips for renting</p>
                                    </div>
                                </a>
                                <a href="/tenant-repair.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Report a Repair</h4>
                                        <p>Maintenance requests</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="/valuation.php">
                            <i class='bx bx-dollar'></i> Sell
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </a>
                        <div class="mega-menu">
                            <div class="mega-menu-grid">
                                <a href="/valuation.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Instant Valuation</h4>
                                        <p>Get a quick estimate</p>
                                    </div>
                                </a>
                                <a href="/valuation.php?type=expert" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Expert Valuation</h4>
                                        <p>In-person assessment</p>
                                    </div>
                                </a>
                                <a href="/guides/sellers-guide.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Seller's Guide</h4>
                                        <p>How to sell your property</p>
                                    </div>
                                </a>
                                <a href="/faq.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>FAQs</h4>
                                        <p>Frequently asked questions</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="/landlords.php">
                            <i class='bx bx-building-house'></i> Landlords
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </a>
                        <div class="mega-menu">
                            <div class="mega-menu-grid">
                                <a href="/landlords.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Landlord Services</h4>
                                        <p>Full management solutions</p>
                                    </div>
                                </a>
                                <a href="/valuation.php?type=landlord" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Landlord Valuation</h4>
                                        <p>Lettings appraisal</p>
                                    </div>
                                </a>
                                <a href="/guides/landlord-guide.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Landlord Guide</h4>
                                        <p>Regulations and tips</p>
                                    </div>
                                </a>
                                <a href="/tenant-repair.php" class="mega-menu-item">
                                    <div class="mega-menu-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                    </div>
                                    <div class="mega-menu-content">
                                        <h4>Report a Repair</h4>
                                        <p>Tenant maintenance portal</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li><a href="/branches.php"><i class='bx bx-map'></i> Branches</a></li>
                    <li><a href="/blog.php"><i class='bx bx-news'></i> News</a></li>
                </ul>
            </nav>

            <div class="header-actions">                    <a href="/favourites.php" class="favourites-btn">
                    <i class='bx bx-heart'></i>
                    <span class="favourites-count" id="fav-count"><?= count($_SESSION['favourites'] ?? []) ?></span>
                </a>
                <a href="/valuation.php" class="btn btn-primary">Book Valuation</a>
                <a href="/contact.php" class="btn btn-secondary btn-outline">Contact</a>
            </div>

            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Navigation -->
<div class="mobile-nav" id="mobileNav">
    <button class="mobile-nav-close" onclick="toggleMobileMenu()">&times;</button>
    <ul>
        <li><a href="/properties.php?tenure=sale">Buy Property</a></li>
        <li><a href="/properties.php?tenure=rent">Rent Property</a></li>
        <li><a href="/valuation.php">Sell / Valuation</a></li>
        <li><a href="/landlords.php">Landlords</a></li>
        <li><a href="/branches.php">Our Branches</a></li>
        <li><a href="/blog.php">News & Guides</a></li>
        <li><a href="/favourites.php">My Favourites</a></li>
        <li><a href="/contact.php">Contact Us</a></li>
        <li><a href="/faq.php">FAQs</a></li>
    </ul>
    <div style="margin-top: 30px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);">
        <p style="color: var(--green-300); margin-bottom: 8px;">Call us</p>
        <a href="tel:<?= SITE_PHONE ?>" style="color: white; font-size: 1.25rem; font-weight: 700;"><?= SITE_PHONE ?></a>
    </div>
</div>

<main>
