// ============================================
// Reid & McGlade Property Group
// Main JavaScript
// ============================================

// Mobile Menu Toggle
function toggleMobileMenu() {
    const mobileNav = document.getElementById('mobileNav');
    mobileNav.classList.toggle('active');
    document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
}

// Close mobile menu on link click
document.querySelectorAll('.mobile-nav a').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById('mobileNav').classList.remove('active');
        document.body.style.overflow = '';
    });
});

// Close mobile menu on escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.getElementById('mobileNav').classList.remove('active');
        document.body.style.overflow = '';
    }
});

// ============================================
// Favourites (Session-based)
// ============================================

function addFavourite(propertyId) {
    fetch('/favourites-ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: propertyId, action: 'add' })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Update all favourite counters on the page
            document.querySelectorAll('#fav-count').forEach(el => {
                el.textContent = data.count;
            });
            
            // Show success feedback
            showNotification('Added to favourites!', 'success');
            
            // Mark heart as active
            event.currentTarget.classList.add('active');
        }
    })
    .catch(err => {
        console.error('Error adding favourite:', err);
        showNotification('Error adding to favourites', 'error');
    });
}

function removeFavourite(propertyId) {
    fetch('/favourites-ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: propertyId, action: 'remove' })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Update all favourite counters on the page
            document.querySelectorAll('#fav-count').forEach(el => {
                el.textContent = data.count;
            });
            
            showNotification('Removed from favourites', 'success');
            
            // Reload if on favourites page
            if (document.querySelector('.favourites-list')) {
                location.reload();
            }
        }
    })
    .catch(err => {
        console.error('Error removing favourite:', err);
        showNotification('Error removing from favourites', 'error');
    });
}

// ============================================
// Notification System
// ============================================

function showNotification(message, type = 'success') {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) existing.remove();
    
    // Create notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">&times;</button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: ${type === 'success' ? '#1a5e3a' : '#dc2626'};
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    `;
    document.head.appendChild(style);
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ============================================
// FAQ Accordion
// ============================================

document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const faqItem = button.parentElement;
        const answer = faqItem.querySelector('.faq-answer');
        
        // Toggle active
        faqItem.classList.toggle('active');
        
        // Toggle answer visibility
        if (faqItem.classList.contains('active')) {
            answer.style.maxHeight = answer.scrollHeight + 'px';
            answer.style.display = 'block';
        } else {
            answer.style.maxHeight = '0';
            setTimeout(() => answer.style.display = 'none', 300);
        }
    });
});

// ============================================
// Smooth Scroll
// ============================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// ============================================
// Header Scroll Effect
// ============================================

let lastScroll = 0;
const header = document.querySelector('.site-header');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
        header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
    } else {
        header.style.boxShadow = '0 4px 6px -1px rgb(0 0 0 / 0.1)';
    }
    
    lastScroll = currentScroll;
});

// ============================================
// Search Form Validation
// ============================================

document.querySelector('.search-bar')?.addEventListener('submit', function(e) {
    const location = this.querySelector('input[name="location"]');
    const minPrice = this.querySelector('input[name="min_price"]');
    const maxPrice = this.querySelector('input[name="max_price"]');
    
    // Basic validation
    if (minPrice && maxPrice && minPrice.value && maxPrice.value) {
        if (parseInt(minPrice.value) > parseInt(maxPrice.value)) {
            e.preventDefault();
            showNotification('Minimum price cannot exceed maximum price', 'error');
            return;
        }
    }
});

// ============================================
// Stamp Duty Calculator
// ============================================

function calculateStampDuty(price, isFirstTime = false) {
    let duty = 0;
    
    if (isFirstTime) {
        // First-time buyer relief
        if (price <= 300000) {
            duty = 0;
        } else if (price <= 500000) {
            duty = (price - 300000) * 0.05;
        } else {
            duty = 10000 + (price - 500000) * 0.10;
        }
    } else {
        // Standard rates
        if (price <= 125000) {
            duty = 0;
        } else if (price <= 250000) {
            duty = (price - 125000) * 0.02;
        } else if (price <= 925000) {
            duty = 2500 + (price - 250000) * 0.05;
        } else if (price <= 1500000) {
            duty = 36250 + (price - 925000) * 0.10;
        } else {
            duty = 93750 + (price - 1500000) * 0.12;
        }
    }
    
    return Math.round(duty);
}

// ============================================
// Lazy Loading for Images
// ============================================

if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// ============================================
// Property Card Hover Effects
// ============================================

document.querySelectorAll('.property-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
