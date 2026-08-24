<?php
$pageTitle = 'Home';
require_once 'includes/functions.php';

$featured = getProperties(['featured' => true]);
$reviews = getReviews();
$blogPosts = getBlogPosts(3);
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(10,46,26,0.75), rgba(10,46,26,0.85)), url('/uploads/properties/property4.jpg') center/cover no-repeat;">
    <div class="container">
        <div class="hero-content">
            <div class="anim-fade-up" style="margin-bottom: 16px;">
                <span style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.1); padding:8px 20px; border-radius:999px; font-size:0.85rem; color:var(--green-200);">
                    <i class='bx bx-location-plus'></i> Flintshire &middot; Chester &middot; Wrexham &middot; North Wales
                </span>
            </div>
            <h1 class="anim-fade-up anim-delay-1"><?= SITE_TAGLINE ?></h1>
            <p class="anim-fade-up anim-delay-2">Guided by trust, driven by results. Discover your next home or investment with Reid &amp; McGlade Property Group.</p>
            <div class="hero-cta anim-fade-up anim-delay-3">
                <a href="/properties.php" class="btn btn-primary btn-lg"><i class='bx bx-search'></i> Search Properties</a>
                <a href="/valuation.php" class="btn btn-gold btn-lg btn-pulse"><i class='bx bx-calculator'></i> Get a Valuation</a>
            </div>
            <div class="hero-cta anim-fade-up anim-delay-4" style="margin-top:12px;">
                <a href="/about.php" class="btn btn-outline btn-lg"><i class='bx bx-info-circle'></i> About Us</a>
                <a href="/contact.php" class="btn btn-outline btn-lg"><i class='bx bx-phone'></i> Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section">
    <div class="container">
        <form action="/properties.php" method="GET" class="search-bar anim-zoom-in">
            <div class="search-field">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" placeholder="Town, postcode, or area" value="<?= htmlspecialchars($_GET['location'] ?? '') ?>">
            </div>
            <div class="search-field">
                <label for="tenure">Type</label>
                <select id="tenure" name="tenure">
                    <option value="">Buy or Rent</option>
                    <option value="sale">For Sale</option>
                    <option value="rent">To Rent</option>
                </select>
            </div>
            <div class="search-field">
                <label for="min_price">Min Price</label>
                <input type="number" id="min_price" name="min_price" placeholder="£ Min">
            </div>
            <div class="search-field">
                <label for="max_price">Max Price</label>
                <input type="number" id="max_price" name="max_price" placeholder="£ Max">
            </div>
            <div class="search-field">
                <label for="bedrooms">Bedrooms</label>
                <select id="bedrooms" name="bedrooms">
                    <option value="">Any</option>
                    <option value="1">1+</option>
                    <option value="2">2+</option>
                    <option value="3">3+</option>
                    <option value="4">4+</option>
                    <option value="5">5+</option>
                </select>
            </div>
            <div class="search-field">
                <label for="type">Property Type</label>
                <select id="type" name="type">
                    <option value="">All Types</option>
                    <option value="house">House</option>
                    <option value="flat">Flat</option>
                    <option value="cottage">Cottage</option>
                    <option value="bungalow">Bungalow</option>
                    <option value="land">Land</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                Search
            </button>
        </form>
    </div>
</section>

<!-- Lifestyle Categories -->
<section class="section">
    <div class="container">
        <div class="section-header anim-fade-up">
            <p style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:2px; color:var(--green-600); margin-bottom:12px;"><i class='bx bx-heart'></i> Search by Lifestyle</p>
            <h2>Find Your Lifestyle</h2>
            <p>Whether you're seeking city excitement, coastal calm, or rural tranquility — we have properties to match your dream lifestyle.</p>
        </div>
        <div class="lifestyle-grid">
            <a href="/properties.php?lifestyle=city-living" class="lifestyle-card">
                <img src="/uploads/properties/property2_1.jpg" alt="City Living">
                <div class="lifestyle-card-overlay">
                    <span class="lifestyle-card-title">🏙️ City Living</span>
                </div>
            </a>
            <a href="/properties.php?lifestyle=waterside" class="lifestyle-card">
                <img src="/uploads/properties/property4_1.jpg" alt="Waterside">
                <div class="lifestyle-card-overlay">
                    <span class="lifestyle-card-title">🌊 Waterside</span>
                </div>
            </a>
            <a href="/properties.php?lifestyle=rural" class="lifestyle-card">
                <img src="/uploads/properties/property3_1.jpg" alt="Rural">
                <div class="lifestyle-card-overlay">
                    <span class="lifestyle-card-title">🌾 Rural & Farm</span>
                </div>
            </a>
            <a href="/properties.php?lifestyle=new-homes" class="lifestyle-card">
                <img src="/uploads/properties/property7_1.jpg" alt="New Homes">
                <div class="lifestyle-card-overlay">
                    <span class="lifestyle-card-title">🏗️ New Homes</span>
                </div>
            </a>
            <a href="/properties.php?lifestyle=character" class="lifestyle-card">
                <img src="/uploads/properties/character.jpg" alt="Character">
                <div class="lifestyle-card-overlay">
                    <span class="lifestyle-card-title">🏛️ Character</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Properties -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header anim-fade-up">
            <p style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:2px; color:var(--green-600); margin-bottom:12px;"><i class='bx bx-star'></i> Featured This Week</p>
            <h2>Featured Properties</h2>
            <p>Handpicked properties that represent the best of what we have to offer.</p>
        </div>
        <div class="property-grid">
            <?php foreach ($featured as $prop): ?>
            <div class="property-card">
                <div class="property-card-image">
                    <img src="/uploads/properties/<?= $prop['images'][0] ?? 'placeholder.jpg' ?>" alt="<?= $prop['title'] ?>">
                    <div class="property-badge">
                        <span class="badge badge-<?= $prop['tenure'] === 'sale' ? 'sale' : 'rent' ?>">
                            <?= $prop['tenure'] === 'sale' ? 'For Sale' : 'To Rent' ?>
                        </span>
                        <?php if (!empty($prop['new_home'])): ?>
                        <span class="badge badge-new">New Build</span>
                        <?php endif; ?>
                    </div>
                    <div class="property-card-fav" onclick="addFavourite(<?= $prop['id'] ?>)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                </div>
                <div class="property-card-content">
                    <div class="property-card-price">£<?= number_format($prop['price']) ?></div>
                    <div class="property-card-location">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= $prop['location'] ?>
                    </div>
                    <div class="property-card-features">
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7"/><path d="M2 10h20"/><path d="M7 3v4"/><path d="M12 3v4"/></svg>
                            <?= $prop['bedrooms'] ?> beds
                        </span>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/><line x1="10" x2="8" y1="5" y2="7"/><line x1="2" x2="22" y1="12" y2="12"/><line x1="7" x2="7" y1="19" y2="21"/><line x1="17" x2="17" y1="19" y2="21"/></svg>
                            <?= $prop['bathrooms'] ?> baths
                        </span>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                            <?= $prop['receptions'] ?> reception<?= $prop['receptions'] != 1 ? 's' : '' ?>
                        </span>
                    </div>
                    <a href="/property-detail.php?id=<?= $prop['id'] ?>" class="btn btn-primary" style="width: 100%;">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/properties.php" class="btn btn-secondary">View All Properties</a>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section class="section">
    <div class="container">
        <div class="about-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div class="anim-slide-left">
                <p style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: var(--green-600); margin-bottom: 12px;"><i class='bx bx-buildings'></i> About Us</p>
                <h2 style="margin-bottom: 20px;">Your Local Property Experts Since Day One</h2>
                <p style="font-size: 1.05rem; color: var(--gray-600); line-height: 1.8; margin-bottom: 20px;">Reid &amp; McGlade Property Group is a family-run estate agency with deep roots in North Wales and Cheshire. We know every street, every neighbourhood, and every market trend — because we live and work here too.</p>
                <p style="font-size: 1.05rem; color: var(--gray-600); line-height: 1.8; margin-bottom: 30px;">Whether you're buying your first home, selling a family property, or looking for the perfect rental, our team of experienced agents is here to guide you every step of the way.</p>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="/about.php" class="btn btn-primary"><i class='bx bx-right-arrow-alt'></i> Learn More About Us</a>
                    <a href="/contact.php" class="btn btn-secondary"><i class='bx bx-phone'></i> Get in Touch</a>
                </div>
            </div>
            <div class="anim-slide-right" style="border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-lg);">
                <img src="/uploads/properties/about.jpg" alt="About Reid & McGlade" style="width: 100%; height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="section section-green">
    <div class="container">
        <div class="section-header anim-fade-up">
            <p style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:2px; color:var(--green-300); margin-bottom:12px;"><i class='bx bx-diamond'></i> What We Offer</p>
            <h2>Our Services</h2>
            <p>Comprehensive property services tailored to your needs.</p>
        </div>
        <div class="lifestyle-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <div class="mega-menu-item anim-fade-up anim-delay-1 card-lift" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 12px;">
                <div class="icon-circle icon-circle-white">
                    <i class='bx bx-home-alt-2'></i>
                </div>
                <div class="mega-menu-content">
                    <h4 style="color: white;">Residential Sales</h4>
                    <p style="color: var(--green-200);">Expert guidance from valuation to completion.</p>
                </div>
            </div>
            <div class="mega-menu-item anim-fade-up anim-delay-2 card-lift" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 12px;">
                <div class="icon-circle icon-circle-white">
                    <i class='bx bx-group'></i>
                </div>
                <div class="mega-menu-content">
                    <h4 style="color: white;">Lettings & Management</h4>
                    <p style="color: var(--green-200);">Full-service property management for landlords.</p>
                </div>
            </div>
            <div class="mega-menu-item anim-fade-up anim-delay-3 card-lift" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 12px;">
                <div class="icon-circle icon-circle-white">
                    <i class='bx bx-dollar'></i>
                </div>
                <div class="mega-menu-content">
                    <h4 style="color: white;">Free Valuations</h4>
                    <p style="color: var(--green-200);">Accurate market appraisals at no cost.</p>
                </div>
            </div>
            <div class="mega-menu-item anim-fade-up anim-delay-4 card-lift" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 12px;">
                <div class="icon-circle icon-circle-white">
                    <i class='bx bx-calculator'></i>
                </div>
                <div class="mega-menu-content">
                    <h4 style="color: white;">Mortgage Advice</h4>
                    <p style="color: var(--green-200);">Connect with trusted mortgage brokers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews -->
<section class="section">
    <div class="container">
        <div class="section-header anim-fade-up">
            <p style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:2px; color:var(--green-600); margin-bottom:12px;"><i class='bx bx-message-rounded-dots'></i> Testimonials</p>
            <h2>What Our Clients Say</h2>
            <p>Don't just take our word for it — hear from our satisfied clients.</p>
        </div>
        <div class="reviews-grid">
            <?php foreach ($reviews as $r): ?>
            <div class="review-card">
                <div class="review-stars">
                    <?php for ($i = 0; $i < ($r['rating'] ?? 5); $i++): ?>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <?php endfor; ?>
                </div>
                <p class="review-text">"<?= $r['text'] ?>"</p>
                <div class="review-author">
                    <div class="review-author-avatar">
                        <?php if (!empty($r['avatar'])): ?>
                        <img src="/uploads/properties/<?= $r['avatar'] ?>" alt="<?= $r['author'] ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                        <?php else: ?>
                        <?= strtoupper(substr($r['author'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="review-author-name"><?= $r['author'] ?></div>
                        <div class="review-author-date"><?= date('M Y', strtotime($r['date'])) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Blog Preview -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header anim-fade-up">
            <p style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:2px; color:var(--green-600); margin-bottom:12px;"><i class='bx bx-news'></i> From the Journal</p>
            <h2>Latest News & Guides</h2>
            <p>Expert advice, market updates, and property insights from our team.</p>
        </div>
        <div class="blog-grid">
            <?php foreach ($blogPosts as $post): ?>
            <article class="blog-card">
                <?php if (!empty($post['image'])): ?>
                <div class="blog-card-image">
                    <img src="/uploads/blog/<?= $post['image'] ?>" alt="<?= $post['title'] ?>">
                </div>
                <?php endif; ?>
                <div class="blog-card-content">
                    <div class="blog-card-meta">
                        <span class="blog-card-category"><?= $post['category'] ?? '' ?></span>
                        <span><?= date('d M Y', strtotime($post['date'])) ?></span>
                    </div>
                    <h3><a href="/blog-single.php?slug=<?= $post['slug'] ?>"><?= $post['title'] ?></a></h3>
                    <p class="blog-card-excerpt"><?= $post['excerpt'] ?></p>
                    <a href="/blog-single.php?slug=<?= $post['slug'] ?>" class="btn btn-secondary btn-sm">Read More</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/blog.php" class="btn btn-secondary">View All Articles</a>
        </div>
    </div>
</section>

<!-- Recently Sold Section -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header anim-fade-up">
            <p style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:2px; color:var(--green-600); margin-bottom:12px;"><i class='bx bx-check-circle'></i> Track Record</p>
            <h2>Recently Sold</h2>
            <p>Our track record speaks for itself. Here are some of the properties we've successfully sold.</p>
        </div>
        <div class="property-grid">
            <?php
            $allProps = getProperties([]);
            $soldProps = array_slice(array_filter($allProps, function($p) { return !empty($p['sold']); }), 0, 4);
            foreach ($soldProps as $prop):
            ?>
            <div class="property-card" style="position: relative;">
                <div class="property-card-image">
                    <img src="/uploads/properties/<?= $prop['images'][0] ?? 'placeholder.jpg' ?>" alt="<?= $prop['title'] ?>">
                    <div class="property-badge">
                        <span class="badge-sold-shimmer"><i class='bx bx-check-shield'></i> SOLD</span>
                    </div>
                </div>
                <div class="property-card-content">
                    <div class="property-card-price">£<?= number_format($prop['price']) ?></div>
                    <div class="property-card-location">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= $prop['location'] ?>
                    </div>
                    <div class="property-card-features">
                        <span><?= $prop['bedrooms'] ?> beds</span>
                        <span><?= $prop['bathrooms'] ?> baths</span>
                        <span><?= $prop['receptions'] ?> recs</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/properties.php?tenure=sale" class="btn btn-secondary">View All Properties</a>
        </div>
    </div>
</section>

<!-- CTA Section with Image -->
<section class="section" style="padding: 0;">
    <div class="cta-grid" style="display: grid; grid-template-columns: 1fr 1fr; min-height: 400px;">
        <div class="anim-slide-left" style="background: linear-gradient(135deg, var(--green-800) 0%, var(--green-900) 100%); display: flex; align-items: center; padding: 60px;">
            <div>
                <h2 style="color: white; margin-bottom: 16px; font-size: 2.2rem;"><i class='bx bx-phone-call' style="margin-right:8px;"></i>Ready to Get Started?</h2>
                <p style="color: var(--green-200); font-size: 1.125rem; margin-bottom: 32px; max-width: 450px;">Whether you're buying, selling, or renting — we're here to help you every step of the way. Get in touch today for a free, no-obligation valuation.</p>
                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                    <a href="/valuation.php" class="btn btn-gold btn-lg btn-pulse"><i class='bx bx-calculator'></i> Get a Free Valuation</a>
                    <a href="/contact.php" class="btn btn-outline btn-lg"><i class='bx bx-envelope'></i> Contact Us</a>
                </div>
            </div>
        </div>
        <div class="anim-slide-right" style="overflow: hidden;">
            <img src="/uploads/properties/cta.jpg" alt="Get in touch" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
