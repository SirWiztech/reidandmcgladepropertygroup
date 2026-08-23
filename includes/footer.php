</main>

<!-- Trust Bar -->
<section class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">2.3K+</div>
                <div class="stat-label">Happy Clients</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Properties Sold</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">13+</div>
                <div class="stat-label">Service Areas</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">5★</div>
                <div class="stat-label">Client Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="/images/logo.jpg" alt="Reid & McGlade" style="height:60px; width:auto; border-radius:4px; margin-bottom:16px;">
                <h3>Reid &amp; McGlade Property Group</h3>
                <p><?= SITE_TAGLINE ?>. Guided by trust, driven by results.</p>
                <p style="font-size: 0.9rem;">
                    <strong><?= SITE_ADDRESS ?></strong><br>
                    <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a><br>
                    <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                </p>
                <div class="footer-social">
                    <a href="<?= FACEBOOK_URL ?>" target="_blank" rel="noopener" title="Facebook"><i class='bx bxl-facebook' style="font-size:1.3rem;"></i></a>
                    <a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" title="Instagram"><i class='bx bxl-instagram' style="font-size:1.3rem;"></i></a>
                    <a href="<?= TWITTER_URL ?>" target="_blank" rel="noopener" title="X / Twitter"><i class='bx bxl-twitter' style="font-size:1.3rem;"></i></a>
                    <a href="<?= LINKEDIN_URL ?>" target="_blank" rel="noopener" title="LinkedIn"><i class='bx bxl-linkedin' style="font-size:1.3rem;"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4><i class='bx bx-home-alt-2' style="margin-right:6px;"></i>Property Search</h4>
                <ul>
                    <li><a href="/properties.php?tenure=sale"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Properties for Sale</a></li>
                    <li><a href="/properties.php?tenure=rent"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Properties to Rent</a></li>
                    <li><a href="/properties.php?lifestyle=new-homes"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> New Homes</a></li>
                    <li><a href="/properties.php?lifestyle=luxury"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Luxury Properties</a></li>
                    <li><a href="/properties.php?lifestyle=waterside"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Waterside Properties</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4><i class='bx bx-diamond' style="margin-right:6px;"></i>Services</h4>
                <ul>
                    <li><a href="/valuation.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Book a Valuation</a></li>
                    <li><a href="/landlords.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Landlord Services</a></li>
                    <li><a href="/tenant-repair.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Report a Repair</a></li>
                    <li><a href="/calculators/stamp-duty.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Stamp Duty Calculator</a></li>
                    <li><a href="/about.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> About Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4><i class='bx bx-book-open' style="margin-right:6px;"></i>Useful Links</h4>
                <ul>
                    <li><a href="/guides/buyers-guide.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Buyer's Guide</a></li>
                    <li><a href="/guides/sellers-guide.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Seller's Guide</a></li>
                    <li><a href="/guides/renters-guide.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Renter's Guide</a></li>
                    <li><a href="/guides/landlord-guide.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Landlord Guide</a></li>
                    <li><a href="/faq.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> FAQs</a></li>
                    <li><a href="/branches.php"><i class='bx bx-chevrons-right' style="font-size:0.8rem;"></i> Our Branches</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="/privacy.php">Privacy Policy</a>
                <a href="/terms.php">Terms of Service</a>
                <a href="/cookies.php">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<script src="/js/script.js"></script>
<script src="/js/animations.js"></script>
</body>
</html>
