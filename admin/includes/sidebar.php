<aside class="admin-sidebar">
    <div style="margin-bottom: 40px; display: flex; align-items: center; gap: 12px;">
        <img src="/images/logo.jpg" alt="Reid & McGlade" style="height: 44px; width: auto; border-radius: 6px; flex-shrink: 0;">
        <div>
            <h3 style="color: white; font-size: 1.1rem; margin-bottom: 2px; line-height: 1.2;">Reid &amp; McGlade</h3>
            <span style="color: var(--green-300); font-size: 0.75rem;">Admin Panel</span>
        </div>
    </div>
    <nav>
        <ul style="list-style: none;">
            <li style="margin-bottom: 8px;">
                <a href="index.php" style="color: <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'white' : 'var(--green-200)' ?>; display: block; padding: 12px 16px; background: <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'rgba(255,255,255,0.1)' : 'none' ?>; border-radius: 8px; transition: all 0.2s;">
                    <i class='bx bx-grid-alt' style="margin-right: 8px;"></i> Dashboard
                </a>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="add-property.php" style="color: <?= basename($_SERVER['PHP_SELF']) === 'add-property.php' ? 'white' : 'var(--green-200)' ?>; display: block; padding: 12px 16px; background: <?= basename($_SERVER['PHP_SELF']) === 'add-property.php' ? 'rgba(255,255,255,0.1)' : 'none' ?>; border-radius: 8px; transition: all 0.2s;">
                    <i class='bx bx-plus-circle' style="margin-right: 8px;"></i> Add Property
                </a>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="manage-leads.php" style="color: <?= basename($_SERVER['PHP_SELF']) === 'manage-leads.php' ? 'white' : 'var(--green-200)' ?>; display: block; padding: 12px 16px; background: <?= basename($_SERVER['PHP_SELF']) === 'manage-leads.php' ? 'rgba(255,255,255,0.1)' : 'none' ?>; border-radius: 8px; transition: all 0.2s;">
                    <i class='bx bx-message-dots' style="margin-right: 8px;"></i> View Leads
                </a>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="manage-blog.php" style="color: <?= basename($_SERVER['PHP_SELF']) === 'manage-blog.php' ? 'white' : 'var(--green-200)' ?>; display: block; padding: 12px 16px; background: <?= basename($_SERVER['PHP_SELF']) === 'manage-blog.php' ? 'rgba(255,255,255,0.1)' : 'none' ?>; border-radius: 8px; transition: all 0.2s;">
                    <i class='bx bx-news' style="margin-right: 8px;"></i> Manage Blog
                </a>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="/" style="color: var(--green-200); display: block; padding: 12px 16px; transition: all 0.2s;">
                    <i class='bx bx-globe' style="margin-right: 8px;"></i> View Site
                </a>
            </li>
            <li style="margin-top: 30px;">
                <a href="logout.php" style="color: var(--green-400); display: block; padding: 12px 16px; transition: all 0.2s;">
                    <i class='bx bx-log-out' style="margin-right: 8px;"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>
