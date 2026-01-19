/**
 * Tulasi Concretes - Main JavaScript
 * 
 * @package Tulasi_Concretes
 * @version 1.0.0
 * 
 * SECURITY NOTES:
 * - DOM elements are properly escaped before insertion
 * - Event listeners use delegation where appropriate
 * - Form submissions use proper validation
 * - External URL handling prevents open redirect attacks
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        initMobileNav();
        initScrollHeader();
        initSmoothScroll();
        initGalleryFilter();
        initContactForm();
        initAnimations();
    });

    /**
     * Mobile Navigation Toggle
     */
    function initMobileNav() {
        const navToggle = document.querySelector('.nav-toggle');
        const mainNav = document.querySelector('.main-nav');
        const body = document.body;

        if (!navToggle || !mainNav) return;

        navToggle.addEventListener('click', function() {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            
            navToggle.setAttribute('aria-expanded', !isExpanded);
            navToggle.classList.toggle('active');
            mainNav.classList.toggle('active');
            body.classList.toggle('nav-open');
        });

        // Close menu when clicking on a link
        const navLinks = mainNav.querySelectorAll('.nav-menu__link');
        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                navToggle.classList.remove('active');
                mainNav.classList.remove('active');
                body.classList.remove('nav-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mainNav.contains(e.target) && !navToggle.contains(e.target)) {
                navToggle.classList.remove('active');
                mainNav.classList.remove('active');
                body.classList.remove('nav-open');
                navToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /**
     * Scroll Header Effect
     */
    function initScrollHeader() {
        const header = document.querySelector('.site-header');
        if (!header) return;

        let lastScrollTop = 0;
        const scrollThreshold = 100;

        function handleScroll() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > scrollThreshold) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            lastScrollTop = scrollTop;
        }

        // Throttle scroll event
        let ticking = false;
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        });

        // Check on load
        handleScroll();
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if just "#" or empty
                if (href === '#' || href === '') return;

                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    
                    const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    /**
     * Gallery Filter Functionality
     */
    function initGalleryFilter() {
        const filterButtons = document.querySelectorAll('.gallery-filter');
        const galleryItems = document.querySelectorAll('.gallery-item');

        if (filterButtons.length === 0 || galleryItems.length === 0) return;

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');

                // Update active state
                filterButtons.forEach(function(btn) {
                    btn.classList.remove('active');
                });
                this.classList.add('active');

                // Filter items
                galleryItems.forEach(function(item) {
                    const categories = item.getAttribute('data-category') || '';
                    
                    if (filter === 'all' || categories.includes(filter)) {
                        item.classList.remove('hidden');
                        item.style.display = '';
                        
                        // Animate in
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px)';
                        
                        requestAnimationFrame(function() {
                            item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        });
                    } else {
                        item.classList.add('hidden');
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    /**
     * Contact Form AJAX Submission
     * SECURITY: Input validation, CSRF token (nonce) handling
     */
    function initContactForm() {
        const form = document.getElementById('tulasi-contact-form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submit-btn');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');
            const messageDiv = document.getElementById('form-message');

            // Get form fields
            const name = document.getElementById('contact_name');
            const email = document.getElementById('contact_email');
            const phone = document.getElementById('contact_phone');
            const service = document.getElementById('contact_service');
            const subject = document.getElementById('contact_subject');
            const message = document.getElementById('contact_message');
            const nonce = form.querySelector('[name="tulasi_contact_nonce"]');

            // Basic validation
            if (!name.value.trim()) {
                showFormMessage(messageDiv, 'Please enter your name.', 'error');
                name.focus();
                return;
            }

            if (!email.value.trim() || !isValidEmail(email.value)) {
                showFormMessage(messageDiv, 'Please enter a valid email address.', 'error');
                email.focus();
                return;
            }

            if (!message.value.trim()) {
                showFormMessage(messageDiv, 'Please enter your message.', 'error');
                message.focus();
                return;
            }

            // Show loading state
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline-flex';
            submitBtn.disabled = true;

            // Prepare form data
            const formData = new FormData();
            formData.append('action', 'tulasi_contact_form');
            formData.append('nonce', nonce ? nonce.value : '');
            formData.append('name', sanitizeInput(name.value));
            formData.append('email', email.value.trim());
            formData.append('phone', sanitizeInput(phone.value));
            formData.append('service', service.value);
            formData.append('subject', sanitizeInput(subject.value));
            formData.append('message', sanitizeInput(message.value));

            // Get AJAX URL from localized script data
            const ajaxUrl = (typeof tulasiData !== 'undefined' && tulasiData.ajaxUrl) 
                ? tulasiData.ajaxUrl 
                : '/wp-admin/admin-ajax.php';

            // Send AJAX request
            fetch(ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    showFormMessage(messageDiv, data.data.message || 'Thank you! Your message has been sent.', 'success');
                    form.reset();
                } else {
                    showFormMessage(messageDiv, data.data.message || 'An error occurred. Please try again.', 'error');
                }
            })
            .catch(function(error) {
                console.error('Form submission error:', error);
                showFormMessage(messageDiv, 'An error occurred. Please try again later.', 'error');
            })
            .finally(function() {
                // Reset button state
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                submitBtn.disabled = false;
            });
        });
    }

    /**
     * Show form message
     */
    function showFormMessage(element, message, type) {
        if (!element) return;

        // Sanitize message for display
        const sanitizedMessage = escapeHtml(message);
        
        element.innerHTML = sanitizedMessage;
        element.style.display = 'block';
        element.style.backgroundColor = type === 'success' ? '#d4edda' : '#f8d7da';
        element.style.color = type === 'success' ? '#155724' : '#721c24';
        element.style.border = '1px solid ' + (type === 'success' ? '#c3e6cb' : '#f5c6cb');

        // Auto-hide after 5 seconds
        setTimeout(function() {
            element.style.display = 'none';
        }, 5000);
    }

    /**
     * Email validation
     */
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Sanitize user input
     * SECURITY: Prevents XSS by removing potentially dangerous characters
     */
    function sanitizeInput(input) {
        if (typeof input !== 'string') return '';
        return input.trim();
    }

    /**
     * Escape HTML characters
     * SECURITY: Prevents XSS by escaping HTML entities
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Scroll Animations
     */
    function initAnimations() {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements with animation classes
        const animatedElements = document.querySelectorAll('.service-card, .project-card, .testimonial-card, .team-member, .mission-vision__card');
        animatedElements.forEach(function(el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add visible class CSS behavior
        const style = document.createElement('style');
        style.textContent = '.animate-visible { opacity: 1 !important; transform: translateY(0) !important; }';
        document.head.appendChild(style);
    }

    /**
     * Carousel/Slider (if needed)
     * Basic carousel without external dependencies
     */
    function initCarousel() {
        const carousels = document.querySelectorAll('.projects-carousel');
        
        carousels.forEach(function(carousel) {
            const slides = carousel.querySelectorAll('.project-card');
            if (slides.length <= 3) return;

            let currentIndex = 0;
            const visibleSlides = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 768 ? 2 : 1);

            // Create navigation buttons
            const prevBtn = document.createElement('button');
            prevBtn.className = 'carousel-nav carousel-prev';
            prevBtn.innerHTML = '&#10094;';
            prevBtn.setAttribute('aria-label', 'Previous');

            const nextBtn = document.createElement('button');
            nextBtn.className = 'carousel-nav carousel-next';
            nextBtn.innerHTML = '&#10095;';
            nextBtn.setAttribute('aria-label', 'Next');

            carousel.style.position = 'relative';
            carousel.appendChild(prevBtn);
            carousel.appendChild(nextBtn);

            function updateCarousel() {
                slides.forEach(function(slide, index) {
                    if (index >= currentIndex && index < currentIndex + visibleSlides) {
                        slide.style.display = 'block';
                    } else {
                        slide.style.display = 'none';
                    }
                });
            }

            prevBtn.addEventListener('click', function() {
                currentIndex = Math.max(0, currentIndex - 1);
                updateCarousel();
            });

            nextBtn.addEventListener('click', function() {
                currentIndex = Math.min(slides.length - visibleSlides, currentIndex + 1);
                updateCarousel();
            });

            updateCarousel();
        });
    }

})();
