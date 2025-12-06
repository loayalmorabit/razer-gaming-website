/**
 * Razer Website - Main JavaScript File
 *
 * This file contains interactive features for the website
 * Features: Image slider, mobile menu, form validation, gallery, scroll effects
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// ============================================
// FEATURE 1: Image Slider/Carousel
// ============================================

/**
 * Initialize and control the image slider
 */
class ImageSlider {
    constructor(sliderElement) {
        this.slider = sliderElement;
        this.slides = this.slider.querySelectorAll('.slide');
        this.currentSlide = 0;
        this.slideCount = this.slides.length;
        this.autoPlayInterval = null;
        this.init();
    }

    /**
     * Initialize slider controls and auto-play
     */
    init() {
        // Create navigation buttons if they don't exist
        this.createControls();

        // Create dots navigation
        this.createDots();

        // Start auto-play
        this.startAutoPlay();

        // Add keyboard navigation
        this.addKeyboardControls();
    }

    /**
     * Create previous/next buttons
     */
    createControls() {
        const prevBtn = this.slider.querySelector('.slider-btn.prev');
        const nextBtn = this.slider.querySelector('.slider-btn.next');

        if (prevBtn && nextBtn) {
            prevBtn.addEventListener('click', () => this.prevSlide());
            nextBtn.addEventListener('click', () => this.nextSlide());
        }
    }

    /**
     * Create dot navigation indicators
     */
    createDots() {
        const dotsContainer = this.slider.parentElement.querySelector('.slider-dots');
        if (!dotsContainer) return;

        dotsContainer.innerHTML = '';
        for (let i = 0; i < this.slideCount; i++) {
            const dot = document.createElement('span');
            dot.classList.add('dot');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => this.goToSlide(i));
            dotsContainer.appendChild(dot);
        }
    }

    /**
     * Go to specific slide
     * @param {number} index - Slide index to show
     */
    goToSlide(index) {
        this.currentSlide = index;
        const sliderInner = this.slider.querySelector('.slider');
        sliderInner.style.transform = `translateX(-${index * 100}%)`;

        // Update dots
        const dots = this.slider.parentElement.querySelectorAll('.dot');
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });

        // Reset auto-play timer
        this.resetAutoPlay();
    }

    /**
     * Go to next slide
     */
    nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.slideCount;
        this.goToSlide(this.currentSlide);
    }

    /**
     * Go to previous slide
     */
    prevSlide() {
        this.currentSlide = (this.currentSlide - 1 + this.slideCount) % this.slideCount;
        this.goToSlide(this.currentSlide);
    }

    /**
     * Start automatic slide transition
     */
    startAutoPlay() {
        this.autoPlayInterval = setInterval(() => {
            this.nextSlide();
        }, 5000); // Change slide every 5 seconds
    }

    /**
     * Reset auto-play timer
     */
    resetAutoPlay() {
        clearInterval(this.autoPlayInterval);
        this.startAutoPlay();
    }

    /**
     * Add keyboard navigation (left/right arrows)
     */
    addKeyboardControls() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                this.prevSlide();
            } else if (e.key === 'ArrowRight') {
                this.nextSlide();
            }
        });
    }
}

// ============================================
// FEATURE 2: Mobile Menu Toggle
// ============================================

/**
 * Toggle mobile navigation menu
 */
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');

            // Animate hamburger icon
            const spans = menuToggle.querySelectorAll('span');
            spans.forEach((span, index) => {
                if (navLinks.classList.contains('active')) {
                    if (index === 0) span.style.transform = 'rotate(45deg) translateY(10px)';
                    if (index === 1) span.style.opacity = '0';
                    if (index === 2) span.style.transform = 'rotate(-45deg) translateY(-10px)';
                } else {
                    span.style.transform = '';
                    span.style.opacity = '';
                }
            });
        });

        // Close menu when clicking on a link
        const links = navLinks.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    navLinks.classList.remove('active');
                    const spans = menuToggle.querySelectorAll('span');
                    spans.forEach(span => {
                        span.style.transform = '';
                        span.style.opacity = '';
                    });
                }
            });
        });
    }
}

// ============================================
// FEATURE 3: Smooth Scroll Animation
// ============================================

/**
 * Initialize smooth scrolling for anchor links
 */
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // Check if href is just "#" or points to an element
            if (href === '#' || href === '') return;

            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// ============================================
// FEATURE 4: Form Validation
// ============================================

/**
 * Validate login and signup forms
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate="true"]');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const inputs = this.querySelectorAll('input[required], textarea[required]');

            inputs.forEach(input => {
                const errorMsg = input.parentElement.querySelector('.field-error');
                if (errorMsg) errorMsg.remove();

                // Check if field is empty
                if (!input.value.trim()) {
                    isValid = false;
                    showFieldError(input, 'This field is required');
                }
                // Validate email
                else if (input.type === 'email' && !isValidEmail(input.value)) {
                    isValid = false;
                    showFieldError(input, 'Please enter a valid email address');
                }
                // Validate password length
                else if (input.type === 'password' && input.value.length < 6) {
                    isValid = false;
                    showFieldError(input, 'Password must be at least 6 characters');
                }
                // Validate password confirmation
                else if (input.name === 'confirm_password') {
                    const password = this.querySelector('input[name="password"]');
                    if (password && input.value !== password.value) {
                        isValid = false;
                        showFieldError(input, 'Passwords do not match');
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Show error message for form field
 * @param {HTMLElement} input - Input element
 * @param {string} message - Error message
 */
function showFieldError(input, message) {
    const error = document.createElement('div');
    error.className = 'field-error';
    error.style.color = '#ff6666';
    error.style.fontSize = '0.85rem';
    error.style.marginTop = '5px';
    error.textContent = message;
    input.parentElement.appendChild(error);
    input.style.borderColor = '#ff6666';

    // Remove error on input
    input.addEventListener('input', function() {
        const errorMsg = this.parentElement.querySelector('.field-error');
        if (errorMsg) errorMsg.remove();
        this.style.borderColor = '';
    }, { once: true });
}

/**
 * Validate email format
 * @param {string} email - Email to validate
 * @returns {boolean} - True if valid
 */
function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// ============================================
// FEATURE 5: Gallery Lightbox
// ============================================

/**
 * Create and control image lightbox for gallery
 */
function initGalleryLightbox() {
    const galleryItems = document.querySelectorAll('.gallery-item');

    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            if (!img) return;

            // Create lightbox overlay
            const lightbox = document.createElement('div');
            lightbox.className = 'lightbox';
            lightbox.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.95);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                cursor: pointer;
            `;

            // Create image
            const lightboxImg = document.createElement('img');
            lightboxImg.src = img.src;
            lightboxImg.alt = img.alt;
            lightboxImg.style.cssText = `
                max-width: 90%;
                max-height: 90%;
                border-radius: 8px;
                box-shadow: 0 10px 50px rgba(0, 255, 0, 0.3);
            `;

            // Create close button
            const closeBtn = document.createElement('button');
            closeBtn.innerHTML = '&times;';
            closeBtn.style.cssText = `
                position: absolute;
                top: 20px;
                right: 40px;
                background: #00FF00;
                color: #111;
                border: none;
                font-size: 3rem;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                cursor: pointer;
                line-height: 1;
            `;

            lightbox.appendChild(lightboxImg);
            lightbox.appendChild(closeBtn);
            document.body.appendChild(lightbox);

            // Prevent body scroll
            document.body.style.overflow = 'hidden';

            // Close lightbox
            const closeLightbox = () => {
                lightbox.remove();
                document.body.style.overflow = '';
            };

            lightbox.addEventListener('click', closeLightbox);
            closeBtn.addEventListener('click', closeLightbox);

            // Prevent closing when clicking on image
            lightboxImg.addEventListener('click', (e) => {
                e.stopPropagation();
            });

            // Close on Escape key
            document.addEventListener('keydown', function escHandler(e) {
                if (e.key === 'Escape') {
                    closeLightbox();
                    document.removeEventListener('keydown', escHandler);
                }
            });
        });
    });
}

// ============================================
// FEATURE 6: Scroll to Top Button
// ============================================

/**
 * Create and control scroll-to-top button
 */
function initScrollToTop() {
    // Create button
    const scrollBtn = document.createElement('button');
    scrollBtn.innerHTML = '&uarr;';
    scrollBtn.className = 'scroll-to-top';
    scrollBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #00FF00;
        color: #111;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        display: none;
        z-index: 1000;
        box-shadow: 0 5px 15px rgba(0, 255, 0, 0.3);
        transition: all 0.3s ease;
    `;

    document.body.appendChild(scrollBtn);

    // Show/hide button based on scroll position
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollBtn.style.display = 'block';
        } else {
            scrollBtn.style.display = 'none';
        }
    });

    // Scroll to top on click
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Hover effect
    scrollBtn.addEventListener('mouseenter', () => {
        scrollBtn.style.transform = 'translateY(-5px)';
    });

    scrollBtn.addEventListener('mouseleave', () => {
        scrollBtn.style.transform = 'translateY(0)';
    });
}

// ============================================
// FEATURE 7: Active Navigation Highlighting
// ============================================

/**
 * Highlight active navigation link based on current page
 */
function initActiveNavigation() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.nav-links a');

    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
}

// ============================================
// Admin Panel Functions
// ============================================

/**
 * Confirm before deleting items
 */
function confirmDelete(itemName) {
    return confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`);
}

/**
 * Toggle product form visibility
 */
function toggleProductForm(show = true) {
    const form = document.getElementById('productForm');
    if (form) {
        form.style.display = show ? 'block' : 'none';
        if (!show) {
            form.reset();
        }
    }
}

/**
 * Populate edit form with product data
 * @param {Object} product - Product data
 */
function editProduct(product) {
    const form = document.getElementById('productForm');
    if (!form) return;

    // Populate form fields
    document.getElementById('product_id').value = product.product_id || '';
    document.getElementById('product_name').value = product.product_name || '';
    document.getElementById('category').value = product.category || '';
    document.getElementById('price').value = product.price || '';
    document.getElementById('description').value = product.description || '';
    document.getElementById('specifications').value = product.specifications || '';
    document.getElementById('stock_quantity').value = product.stock_quantity || '';

    // Show form
    toggleProductForm(true);

    // Scroll to form
    form.scrollIntoView({ behavior: 'smooth' });
}

// ============================================
// Initialize All Features on DOM Load
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('Razer Website - JavaScript Loaded');

    // Initialize image slider if exists
    const sliderElement = document.querySelector('.slider-container .slider');
    if (sliderElement) {
        new ImageSlider(document.querySelector('.slider-container'));
    }

    // Initialize mobile menu
    initMobileMenu();

    // Initialize smooth scroll
    initSmoothScroll();

    // Initialize form validation
    initFormValidation();

    // Initialize gallery lightbox
    initGalleryLightbox();

    // Initialize scroll to top
    initScrollToTop();

    // Initialize active navigation
    initActiveNavigation();

    console.log('All interactive features initialized');
});
