# Reid & McGlade Property Group

A modern real estate website for Reid & McGlade Property Group, built with PHP and vanilla HTML/CSS/JS.

## Features

- **Property Search & Listings** — Filter by location, price, bedrooms, type, and lifestyle categories
- **Lifestyle Categories** — City Living, Waterside, Rural, Character, Luxury, New Homes, Eco-Friendly
- **Valuation Forms** — Instant online valuation + expert in-person valuation
- **Tenant Services** — Repair reporting portal
- **Landlord Services** — Full management, tenant finding, rent collection
- **Content & Guides** — Buyer's, Seller's, Renter's, and Landlord's guides
- **Calculators** — Stamp Duty calculator with first-time buyer relief
- **Blog & News** — Dynamic blog posts from JSON data
- **Reviews** — Client testimonials and ratings
- **Branch Directory** — Office locations with maps and team members
- **Admin Panel** — Manage properties, leads, and blog posts
- **Favourites** — Session-based property shortlisting
- **Mobile Responsive** — Optimized for all devices

## Tech Stack

- **Backend:** Vanilla PHP (no framework)
- **Data Storage:** JSON files (no database required)
- **Frontend:** HTML5, CSS3, JavaScript
- **Maps:** Leaflet.js with OpenStreetMap
- **Fonts:** Google Fonts (Inter)

## Setup

### Prerequisites

- PHP 7.4 or higher
- A web server (Apache, Nginx, or PHP built-in server)

### Quick Start

1. **Clone or download the project:**
   ```bash
   git clone <repository-url>
   cd reidandmcglade-property-group
   ```

2. **Start the PHP development server:**
   ```bash
   php -S localhost:8000
   ```

3. **Open in browser:**
   ```
   http://localhost:8000
   ```

### Production Setup

1. Upload files to your web server
2. Ensure the `data/`, `uploads/`, and `vendor/` directories are writable
3. Update `includes/config.php` with your settings:
   - Change `ADMIN_PASSWORD_HASH` to your desired password hash
   - Update email addresses and contact details

## Directory Structure

```
├── index.php                    # Homepage
├── properties.php               # Property search/listings
├── property-detail.php          # Individual property page
├── valuation.php                # Valuation request form
├── contact.php                  # Contact form
├── about.php                    # About page
├── branches.php                 # Branch directory
├── blog.php                     # Blog listing
├── blog-single.php              # Individual blog post
├── favourites.php               # Saved properties
├── landlords.php                # Landlord services
├── tenant-repair.php            # Tenant repair portal
├── faq.php                      # FAQs
├── privacy.php                  # Privacy policy
├── terms.php                    # Terms of service
├── cookies.php                  # Cookie policy
├── favourites-ajax.php          # AJAX endpoint for favourites
├── admin/
│   ├── index.php                # Admin dashboard
│   ├── login.php                # Admin login
│   ├── logout.php               # Admin logout
│   ├── add-property.php         # Add property form
│   ├── edit-property.php        # Edit property form
│   ├── delete-property.php      # Delete property handler
│   ├── manage-leads.php         # Lead management
│   └── manage-blog.php          # Blog management
├── guides/
│   ├── buyers-guide.php
│   ├── sellers-guide.php
│   ├── renters-guide.php
│   └── landlord-guide.php
├── calculators/
│   └── stamp-duty.php           # Stamp Duty calculator
├── includes/
│   ├── config.php               # Configuration
│   ├── functions.php            # Helper functions
│   ├── header.php               # Site header
│   └── footer.php               # Site footer
├── data/
│   ├── properties.json          # Property listings
│   ├── branches.json            # Branch data
│   ├── blog.json                # Blog posts
│   └── reviews.json             # Client reviews
├── css/
│   └── style.css                # Main stylesheet
├── js/
│   └── script.js                # Main JavaScript
├── images/
│   └── logo.svg                 # Company logo
├── uploads/
│   ├── properties/              # Property images
│   └── blog/                    # Blog images
└── vendor/                      # Dependencies (if any)
```

## Admin Access

1. Navigate to `/admin/login.php`
2. Enter the admin password (default: `your-secure-password`)
3. Change the password in `includes/config.php` for production

## Data Management

Property listings, blog posts, reviews, and branch data are stored in JSON files in the `/data/` directory. You can edit these directly or use the admin panel to manage properties.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

This project is proprietary software for Reid & McGlade Property Group.
