# Tulasi Concretes - Admin Guide

A comprehensive guide for managing your Tulasi Concretes WordPress website.

---

## 📋 Table of Contents

1. [Logging In](#logging-in)
2. [Dashboard Overview](#dashboard-overview)
3. [Managing Services](#managing-services)
4. [Managing Projects](#managing-projects)
5. [Managing Testimonials](#managing-testimonials)
6. [Managing Team Members](#managing-team-members)
7. [Editing Site Settings](#editing-site-settings)
8. [Managing Menus](#managing-menus)
9. [Contact Form Submissions](#contact-form-submissions)
10. [Best Practices](#best-practices)

---

## 🔐 Logging In

1. Go to: `yoursite.com/wp-admin`
2. Enter your username and password
3. Click **Log In**

> **Tip**: Bookmark the login page for quick access.

---

## 📊 Dashboard Overview

After logging in, you'll see the WordPress Dashboard with these main sections:

| Menu Item | Purpose |
|-----------|---------|
| **Dashboard** | Overview and quick actions |
| **Posts** | Blog posts (if used) |
| **Pages** | Static pages (Home, About, Contact, etc.) |
| **Services** | Concrete services offered |
| **Projects** | Completed projects gallery |
| **Testimonials** | Client reviews |
| **Team** | Team member profiles |
| **Appearance** | Theme settings and customization |
| **Plugins** | Installed plugins |
| **Settings** | Site configuration |

---

## 🔧 Managing Services

### Add a New Service

1. Click **Services > Add New** in the left menu
2. Fill in the details:
   - **Title**: Service name (e.g., "Ready-Mix Concrete")
   - **Content**: Detailed description of the service
   - **Service Icon**: Enter an emoji (e.g., 🏗️) or leave blank
   - **Short Description**: Brief summary for service cards (max 150 characters)
   - **Featured Image**: Click "Set featured image" to add a photo

3. Click **Publish**

### Edit a Service

1. Go to **Services > All Services**
2. Hover over the service and click **Edit**
3. Make your changes
4. Click **Update**

### Delete a Service

1. Go to **Services > All Services**
2. Hover over the service
3. Click **Trash**

> **Note**: Deleted items go to Trash and can be restored within 30 days.

---

## 🏢 Managing Projects

### Add a New Project

1. Click **Projects > Add New**
2. Fill in the details:
   - **Title**: Project name
   - **Content**: Project description and details
   - **Client Name**: Name of the client/company
   - **Project Location**: City, state
   - **Completion Date**: When the project was finished
   - **Featured Project**: ✓ Check to show on homepage
   - **Video URL**: YouTube or Vimeo link (optional)
   - **Gallery Images**: Add multiple project photos
   - **Project Category**: Select or create a category

3. Set the **Featured Image** (main project photo)
4. Click **Publish**

### Project Categories

Projects can be filtered by category on the website. To manage categories:

1. Go to **Projects > Categories**
2. Add new categories like:
   - Commercial
   - Residential
   - Industrial
   - Infrastructure

---

## ⭐ Managing Testimonials

### Add a Customer Testimonial

1. Click **Testimonials > Add New**
2. Fill in:
   - **Title**: For admin reference (e.g., "Review from Rajesh Kumar")
   - **Content**: The testimonial quote text
   - **Client Name**: Full name of the person
   - **Company/Position**: Their company or job title
   - **Rating**: 1-5 stars
   - **Featured Image**: Client's photo (optional)

3. Click **Publish**

> **Tip**: The 3 most recent testimonials appear on the homepage.

---

## 👥 Managing Team Members

### Add a Team Member

1. Click **Team > Add New**
2. Fill in:
   - **Title**: Team member's full name
   - **Content**: Brief bio
   - **Position/Role**: Their job title
   - **Email**: Contact email
   - **LinkedIn URL**: Profile link
   - **Twitter/X URL**: Profile link
   - **Featured Image**: Professional headshot

3. Click **Publish**

### Ordering Team Members

To change the display order:
1. Edit each team member
2. In the **Page Attributes** box, set the **Order** number
3. Lower numbers appear first

---

## ⚙️ Editing Site Settings

### Theme Customizer

Go to **Appearance > Customize** to edit:

#### Company Information
- Phone number
- Email address
- Street address
- Business hours
- Google Maps embed URL

#### Social Media
Add links to your social profiles:
- Facebook
- Instagram
- Twitter/X
- LinkedIn
- YouTube
- WhatsApp

#### Hero Section (Homepage)
- Tagline (small text above title)
- Main title
- Description text
- Background image
- Statistics (Years, Projects, Clients)

#### About Section
- Company story
- Mission statement
- Vision statement

### Make Sure to Save!

Always click **Publish** after making changes in the Customizer.

---

## 📱 Managing Menus

### Edit Navigation Menu

1. Go to **Appearance > Menus**
2. Select the menu to edit (Primary or Footer)
3. Add pages, custom links, or categories from the left panel
4. Drag items to reorder
5. Click **Save Menu**

### Creating a New Menu

1. Click **create a new menu**
2. Enter a menu name
3. Check the display location (Primary Menu or Footer Menu)
4. Add items and save

---

## 📧 Contact Form Submissions

If using Contact Form 7:

1. Go to **Contact > Contact Forms**
2. You can edit the form fields here

Form submissions are sent to the admin email address set in **Settings > General**.

### View Submissions (with Flamingo plugin)

Install "Flamingo" plugin to save form submissions in the database:
1. Install and activate Flamingo
2. Go to **Flamingo > Inbound Messages**
3. View all contact form submissions

---

## ✅ Best Practices

### Image Guidelines

| Image Type | Recommended Size | Format |
|------------|------------------|--------|
| Featured Image (Services) | 600 x 400 px | JPG/PNG |
| Featured Image (Projects) | 800 x 600 px | JPG/PNG |
| Hero Background | 1920 x 1080 px | JPG |
| Team Member Photo | 400 x 400 px | JPG/PNG |
| Logo | 300 x 100 px | PNG (transparent) |

> **Tip**: Compress images before uploading to improve site speed. Use [TinyPNG](https://tinypng.com/).

### Content Tips

1. **Keep titles concise**: 3-7 words is ideal
2. **Use high-quality images**: Blurry photos look unprofessional
3. **Update regularly**: Add new projects to keep content fresh
4. **Proofread**: Check for spelling and grammar errors
5. **Be consistent**: Use the same tone and style across all content

### Security Tips

1. **Use strong passwords**: Mix letters, numbers, and symbols
2. **Update regularly**: Keep WordPress, theme, and plugins updated
3. **Back up often**: Use UpdraftPlus to create regular backups
4. **Limit login attempts**: The theme limits failed logins automatically
5. **Use HTTPS**: Ensure your site uses SSL certificate

### SEO Tips

1. **Add meta descriptions**: Use Yoast SEO for each page
2. **Use keywords naturally**: Include relevant terms in content
3. **Optimize images**: Use descriptive alt text
4. **Create internal links**: Link between related pages
5. **Keep content fresh**: Update pages regularly

---

## 🆘 Troubleshooting

### Page Not Found (404)

1. Go to **Settings > Permalinks**
2. Click **Save Changes** (without changing anything)
3. This refreshes the URL structure

### Images Not Displaying

1. Check if the image was uploaded correctly
2. Try re-uploading the image
3. Clear your browser cache

### Changes Not Showing

1. Clear your browser cache (Ctrl+Shift+Delete)
2. If using a caching plugin, clear the cache
3. Wait a few minutes and refresh

### Need Help?

Contact your website administrator or developer for assistance with:
- Custom modifications
- Plugin issues
- Server problems

---

## 📞 Quick Reference

| Task | Location |
|------|----------|
| Add Service | Services > Add New |
| Add Project | Projects > Add New |
| Add Testimonial | Testimonials > Add New |
| Add Team Member | Team > Add New |
| Edit Site Info | Appearance > Customize |
| Edit Menus | Appearance > Menus |
| View Pages | Pages > All Pages |
| Update Plugins | Plugins |
| Site Settings | Settings > General |

---

**Last Updated**: January 2026

**Tulasi Concretes** | Building Strong Foundations
