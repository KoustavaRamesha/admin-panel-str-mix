# Tulasi Concretes - WordPress Website

A professional, construction-oriented WordPress website for **Tulasi Concretes**, featuring custom post types, responsive design, and an easy-to-manage admin dashboard.

![Tulasi Concretes Logo](wp-content/themes/tulasi-concretes/assets/images/logo.png)

## 🏗️ Features

### Design
- **Brand Colors**: Yellow (#F5A623), Gray (#4A4A4A), Black (#1A1A1A)
- **Modern Typography**: Montserrat for headings, Open Sans for body text
- **Fully Responsive**: Mobile-first design that works on all devices
- **Professional Animations**: Smooth scroll effects and hover animations

### Custom Post Types
- **Services**: Showcase your concrete services with custom icons and descriptions
- **Projects**: Portfolio with categories, gallery, and video support
- **Testimonials**: Client reviews with ratings and photos
- **Team Members**: Staff profiles with social links

### Pages Included
- **Home Page**: Hero banner, service highlights, featured projects, testimonials, CTA
- **About Us**: Company story, mission & vision, core values, team members
- **Services**: Full list of services with detailed information
- **Projects/Gallery**: Filterable project portfolio
- **Contact**: Contact form, business info, Google Maps embed

### Admin Features
- **Theme Customizer**: Edit all site content without code
- **Custom Meta Boxes**: Easy-to-use fields for all custom post types
- **Widget Areas**: Footer widgets and sidebar
- **Menu Management**: Primary and footer navigation menus

---

## 📦 Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- WordPress 6.0 or higher

### Setup Instructions

1. **Install WordPress**
   - Download WordPress from [wordpress.org](https://wordpress.org/download/)
   - Set up a local server using XAMPP, WAMP, Local by Flywheel, or similar
   - Complete the WordPress installation

2. **Install the Theme**
   - Copy the `wp-content/themes/tulasi-concretes` folder to your WordPress installation
   - Go to **Appearance > Themes** in the admin dashboard
   - Activate "Tulasi Concretes"

3. **Install the Custom Post Types Plugin**
   - Copy `wp-content/plugins/tulasi-custom-post-types` to your plugins folder
   - Go to **Plugins** in the admin dashboard
   - Activate "Tulasi Custom Post Types"

4. **Set Up Permalinks**
   - Go to **Settings > Permalinks**
   - Select "Post name" or a custom structure
   - Click **Save Changes**

5. **Create Required Pages**
   Create the following pages and assign the appropriate template:
   
   | Page Name | Template |
   |-----------|----------|
   | Home | Default (set as Front Page) |
   | About | About Page |
   | Services | Services Page |
   | Projects | Projects Page |
   | Contact | Contact Page |

6. **Configure Front Page**
   - Go to **Settings > Reading**
   - Select "A static page"
   - Set "Home" as the Front Page

---

## 🔌 Recommended Plugins

Install these plugins for full functionality:

| Plugin | Purpose | Download |
|--------|---------|----------|
| **Contact Form 7** | Contact forms | [WordPress.org](https://wordpress.org/plugins/contact-form-7/) |
| **Yoast SEO** | Search optimization | [WordPress.org](https://wordpress.org/plugins/wordpress-seo/) |
| **Wordfence Security** | Security & firewall | [WordPress.org](https://wordpress.org/plugins/wordfence/) |
| **WP Super Cache** | Performance caching | [WordPress.org](https://wordpress.org/plugins/wp-super-cache/) |
| **UpdraftPlus** | Backups | [WordPress.org](https://wordpress.org/plugins/updraftplus/) |

---

## ⚙️ Configuration

### Theme Customizer
Go to **Appearance > Customize** to edit:

- **Company Information**: Phone, email, address, business hours
- **Social Media Links**: Facebook, Instagram, Twitter, LinkedIn, YouTube, WhatsApp
- **Hero Section**: Tagline, title, description, background image, statistics
- **About Section**: Company story, mission, vision

### Creating Content

#### Add a Service
1. Go to **Services > Add New**
2. Enter the service title
3. Add icon (emoji like 🏗️)
4. Write short description and full content
5. Set featured image
6. Publish

#### Add a Project
1. Go to **Projects > Add New**
2. Enter project title
3. Add client name, location, completion date
4. Select or create a category
5. Add gallery images and video URL (optional)
6. Check "Featured" to display on homepage
7. Publish

#### Add a Testimonial
1. Go to **Testimonials > Add New**
2. Enter title (for admin reference)
3. Add client name, company, and rating
4. Write the testimonial quote in the editor
5. Add client photo as featured image
6. Publish

#### Add a Team Member
1. Go to **Team > Add New**
2. Enter team member name
3. Add position/role
4. Add bio in the editor
5. Add social links (LinkedIn, Twitter, Email)
6. Set profile photo as featured image
7. Publish

---

## 🔒 Security Features

This theme includes built-in security measures:

- **Security Headers**: X-Frame-Options, X-Content-Type-Options, XSS Protection
- **Input Sanitization**: All user inputs are sanitized
- **Nonce Verification**: CSRF protection on all forms
- **Login Protection**: Rate limiting for failed login attempts
- **XML-RPC Disabled**: Prevents brute force attacks
- **Version Hiding**: WordPress version removed from source

For additional security, install Wordfence or similar security plugin.

---

## 📁 File Structure

```
wp-content/
├── themes/
│   └── tulasi-concretes/
│       ├── style.css              # Main stylesheet
│       ├── functions.php          # Theme functions
│       ├── header.php             # Header template
│       ├── footer.php             # Footer template
│       ├── front-page.php         # Home page
│       ├── page-about.php         # About page template
│       ├── page-services.php      # Services page template
│       ├── page-projects.php      # Projects page template
│       ├── page-contact.php       # Contact page template
│       ├── single-service.php     # Single service template
│       ├── single-project.php     # Single project template
│       ├── index.php              # Fallback template
│       ├── assets/
│       │   ├── css/
│       │   ├── js/
│       │   │   └── main.js        # Frontend JavaScript
│       │   └── images/
│       │       ├── logo.png       # Main logo
│       │       └── logo-old.png   # Previous logo
│       └── template-parts/
└── plugins/
    └── tulasi-custom-post-types/
        └── tulasi-cpt.php         # Custom post types plugin
```

---

## 🎨 Customization

### Changing Colors
Edit the CSS custom properties in `style.css`:

```css
:root {
    --color-primary: #F5A623;      /* Yellow */
    --color-secondary: #4A4A4A;    /* Gray */
    --color-dark: #1A1A1A;         /* Black */
}
```

### Adding New Page Templates
1. Create a new file: `page-{template-name}.php`
2. Add the template header:
```php
<?php
/**
 * Template Name: Your Template Name
 */
```
3. The template will appear in Page Attributes when editing a page

---

## 📞 Support

For questions or customization requests, contact:
- **Email**: info@tulasiconcretes.com
- **Phone**: +91 12345 67890

---

## 📄 License

This theme is licensed under the GNU General Public License v2 or later.

---

**Built with ❤️ for Tulasi Concretes**
