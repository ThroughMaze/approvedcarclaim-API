// Custom modal and form logic
(function() {
  var request, b = document.body, c = 'className', cs = 'customize-support', rcs = new RegExp('(^|\\s+)(no-)?'+cs+'(\\s+|$)');
  request = true;
  b[c] = b[c].replace( rcs, ' ' );
  b[c] += ( window.postMessage && request ? ' ' : ' no-' ) + cs;
})();

// Enhanced JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all components
    initModals();
    initCounters();
    initBackToTop();
    initSmoothScrolling();
    initFormValidation();
    initAnimations();
    
    // Modal functionality
    function initModals() {
        const modals = document.querySelectorAll('.overlay');
        const closeButtons = document.querySelectorAll('.closeButton');
        
        // Close modal when clicking close button
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.overlay');
                closeModal(modal);
            });
        });
        
        // Close modal when clicking outside
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this);
                }
            });
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const openModal = document.querySelector('.overlay[style*="display: flex"]');
                if (openModal) {
                    closeModal(openModal);
                }
            }
        });
    }
    
    function openModal(modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            modal.querySelector('.modal').classList.add('show-modal');
        }, 10);
    }
    
    function closeModal(modal) {
        modal.querySelector('.modal').classList.remove('show-modal');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }, 300);
    }
    
    // Counter animation
    function initCounters() {
        const counters = document.querySelectorAll('.counter-number');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'));
                    animateCounter(counter, target);
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
    
    function animateCounter(element, target) {
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current).toLocaleString();
        }, 16);
    }
    
    // Back to top functionality
    function initBackToTop() {
        const backToTop = document.querySelector('.back-to-top');
        
        if (backToTop) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTop.style.display = 'block';
                } else {
                    backToTop.style.display = 'none';
                }
            });
            
            backToTop.addEventListener('click', () => {
                window.scrollTo({ 
                    top: 0, 
                    behavior: 'smooth' 
                });
            });
        }
    }
    
    // Smooth scrolling for anchor links
    function initSmoothScrolling() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    // Form validation
    function initFormValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Basic validation
                const inputs = form.querySelectorAll('input[required], select[required]');
                let isValid = true;
                
                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        isValid = false;
                        showError(input, 'This field is required');
                    } else {
                        clearError(input);
                    }
                });
                
                if (isValid) {
                    // Show loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.classList.add('loading');
                        submitBtn.textContent = 'Processing...';
                    }
                    
                    // Simulate form submission
                    setTimeout(() => {
                        if (submitBtn) {
                            submitBtn.classList.remove('loading');
                            submitBtn.textContent = 'FIND MY AGREEMENTS';
                        }
                        // Handle successful submission
                        showSuccessMessage('Form submitted successfully!');
                    }, 2000);
                }
            });
        });
    }
    
    function showError(input, message) {
        clearError(input);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        errorDiv.style.color = '#dc3545';
        errorDiv.style.fontSize = '12px';
        errorDiv.style.marginTop = '5px';
        input.parentNode.appendChild(errorDiv);
        input.style.borderColor = '#dc3545';
    }
    
    function clearError(input) {
        const errorDiv = input.parentNode.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.remove();
        }
        input.style.borderColor = '';
    }
    
    function showSuccessMessage(message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'success-message';
        successDiv.textContent = message;
        successDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            z-index: 10000;
            animation: slideInRight 0.3s ease;
        `;
        document.body.appendChild(successDiv);
        
        setTimeout(() => {
            successDiv.remove();
        }, 3000);
    }
    
    // Animation on scroll
    function initAnimations() {
        const animatedElements = document.querySelectorAll('.step-card, .counter-wrapper');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, { threshold: 0.1 });
        
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }
    
    // Header scroll effect
    let lastScrollTop = 0;
    const header = document.querySelector('.header-fancy');
    
    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .header-fancy.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
    
});

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Approved Car Claims - Enhanced Custom JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Loading screen management
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        // Hide loading screen after page loads
        window.addEventListener('load', function() {
            setTimeout(() => {
                loadingScreen.classList.add('hidden');
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 500);
            }, 1000);
        });
    }
    
    // Header scroll effect with enhanced performance
    const header = document.getElementById('header');
    let lastScrollTop = 0;
    let ticking = false;
    
    function updateHeader() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header?.classList.add('sticky');
        } else {
            header?.classList.remove('sticky');
        }
        
        // Back to top button
        const backToTop = document.querySelector('.back-to-top');
        if (backToTop) {
            if (scrollTop > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        }
        
        lastScrollTop = scrollTop;
        ticking = false;
    }
    
    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(updateHeader);
            ticking = true;
        }
    });
    
    // Enhanced counter animation with intersection observer
    function animateCounters() {
        const counters = document.querySelectorAll('.counter-number');
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;
                    
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        
                        // Format number with commas
                        const formattedNumber = Math.floor(current).toLocaleString();
                        counter.textContent = formattedNumber;
                    }, 16);
                    
                    observer.unobserve(counter);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
    
    // Initialize counter animation
    animateCounters();
    
    // Enhanced smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const headerHeight = header?.offsetHeight || 0;
                const targetPosition = target.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Enhanced back to top functionality
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Enhanced modal functionality
    const modal = document.getElementById('error-modal-1');
    const closeButton = document.querySelector('.closeButton');
    
    if (closeButton && modal) {
        closeButton.addEventListener('click', function() {
            hideModal();
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                hideModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                hideModal();
            }
        });
    }
    
    function hideModal() {
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }
    
    function showModal() {
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }
    
    // Enhanced form handling with validation
    const vehicleForm = document.getElementById('vehicle-form-1');
    if (vehicleForm) {
        vehicleForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('.checkButton');
            const originalText = button.textContent;
            
            // Add loading state
            button.classList.add('loading');
            button.textContent = 'SEARCHING...';
            button.disabled = true;
            
            // Simulate form processing with progress
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += 10;
                if (progress >= 100) {
                    clearInterval(progressInterval);
                    button.classList.remove('loading');
                    button.textContent = originalText;
                    button.disabled = false;
                    
                    // Show modal (simulating no vehicle found)
                    showModal();
                }
            }, 200);
        });
    }
    
    // Enhanced FAQ item interactions
    const faqItems = document.querySelectorAll('.faq-key-item');
    faqItems.forEach((item, index) => {
        // Add staggered animation delay
        item.style.animationDelay = `${index * 0.1}s`;
        
        item.addEventListener('mouseenter', function() {
            this.classList.add('fade-in');
        });
        
        item.addEventListener('mouseleave', function() {
            this.classList.remove('fade-in');
        });
        
        // Add click functionality for mobile
        item.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                this.classList.toggle('active');
            }
        });
    });
    
    // Enhanced lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                }
            });
        }, {
            rootMargin: '50px 0px'
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
    
    // Enhanced responsive design handling
    function handleResponsiveDesign() {
        const windowWidth = window.innerWidth;
        const faqGrid = document.querySelector('.faq-key-grid');
        
        if (windowWidth <= 992 && faqGrid) {
            // Mobile layout adjustments
            faqGrid.style.flexDirection = 'column';
        } else if (faqGrid) {
            // Desktop layout
            faqGrid.style.flexDirection = 'row';
        }
        
        // Adjust floating contact position
        const floatingContact = document.getElementById('floating-contact');
        if (floatingContact) {
            if (windowWidth <= 768) {
                floatingContact.style.bottom = '15px';
                floatingContact.style.right = '15px';
            } else {
                floatingContact.style.bottom = '30px';
                floatingContact.style.right = '30px';
            }
        }
    }
    
    // Handle window resize with debouncing
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(handleResponsiveDesign, 250);
    });
    
    // Initialize responsive design
    handleResponsiveDesign();
    
    // Enhanced keyboard accessibility
    document.addEventListener('keydown', function(e) {
        // Navigate with arrow keys in FAQ section
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            const focusedElement = document.activeElement;
            const faqItems = Array.from(document.querySelectorAll('.faq-key-item'));
            const currentIndex = faqItems.indexOf(focusedElement.closest('.faq-key-item'));
            
            if (currentIndex !== -1) {
                e.preventDefault();
                let nextIndex;
                
                if (e.key === 'ArrowDown') {
                    nextIndex = (currentIndex + 1) % faqItems.length;
                } else {
                    nextIndex = (currentIndex - 1 + faqItems.length) % faqItems.length;
                }
                
                faqItems[nextIndex].focus();
            }
        }
        
        // Tab navigation enhancement
        if (e.key === 'Tab') {
            document.body.classList.add('keyboard-navigation');
        }
    });
    
    // Remove keyboard navigation class on mouse use
    document.addEventListener('mousedown', function() {
        document.body.classList.remove('keyboard-navigation');
    });
    
    // Enhanced performance optimization with debouncing
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Enhanced scroll performance
    const debouncedScrollHandler = debounce(function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Update header state
        if (scrollTop > 100) {
            header?.classList.add('sticky');
        } else {
            header?.classList.remove('sticky');
        }
        
        // Update back to top button
        const backToTop = document.querySelector('.back-to-top');
        if (backToTop) {
            backToTop.classList.toggle('show', scrollTop > 300);
        }
    }, 10);
    
    window.addEventListener('scroll', debouncedScrollHandler);
    
    // Enhanced fade-in animation for elements
    const fadeInObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                fadeInObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    // Observe elements for fade-in animation
    document.querySelectorAll('.counter-wrapper, .faq-key-item, .form-container, .testimonial-card').forEach(el => {
        fadeInObserver.observe(el);
    });
    
    // Enhanced error handling
    window.addEventListener('error', function(e) {
        console.warn('Script error caught:', e.error);
        // Graceful degradation - ensure basic functionality still works
    });
    
    // Enhanced UI enhancements
    function initializeUIEnhancements() {
        // Enhanced hover effects for buttons
        document.querySelectorAll('.checkButton, .cta-button').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Enhanced ripple effect for clickable elements
        document.querySelectorAll('.checkButton, .faq-key-item, .cta-button').forEach(element => {
            element.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
        
        // Enhanced testimonial card interactions
        document.querySelectorAll('.testimonial-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    }
    
    // Initialize UI enhancements
    initializeUIEnhancements();
    
    // Enhanced floating contact functionality
    const floatingButton = document.getElementById('floating-button');
    const floatingMenu = document.getElementById('floating-menu');
    
    if (floatingButton && floatingMenu) {
        floatingButton.addEventListener('click', function(e) {
            e.stopPropagation();
            floatingMenu.classList.toggle('active');
            
            // Add rotation animation
            this.style.transform = floatingMenu.classList.contains('active') 
                ? 'rotate(45deg)' 
                : 'rotate(0deg)';
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.floating-contact')) {
                floatingMenu.classList.remove('active');
                floatingButton.style.transform = 'rotate(0deg)';
            }
        });
        
        // Close menu with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && floatingMenu.classList.contains('active')) {
                floatingMenu.classList.remove('active');
                floatingButton.style.transform = 'rotate(0deg)';
            }
        });
    }
    
    // Enhanced scroll to top functionality
    window.scrollToTop = function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    };
    
    // Enhanced analytics tracking (placeholder)
    function trackEvent(eventName, eventData) {
        // Placeholder for analytics tracking
        console.log('Event tracked:', eventName, eventData);
        
        // Example: Google Analytics 4
        if (typeof gtag !== 'undefined') {
            gtag('event', eventName, eventData);
        }
        
        // Example: Facebook Pixel
        if (typeof fbq !== 'undefined') {
            fbq('track', eventName, eventData);
        }
    }
    
    // Track form submissions
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            trackEvent('form_submit', {
                form_id: this.id || 'vehicle-form',
                form_type: 'eligibility_check'
            });
        });
    });
    
    // Track button clicks
    const trackButtons = document.querySelectorAll('.checkButton, .cta-button');
    trackButtons.forEach(button => {
        button.addEventListener('click', function() {
            trackEvent('button_click', {
                button_text: this.textContent.trim(),
                button_class: this.className
            });
        });
    });
    
    // Enhanced performance monitoring
    window.addEventListener('load', function() {
        if ('performance' in window) {
            const perfData = performance.getEntriesByType('navigation')[0];
            const loadTime = perfData.loadEventEnd - perfData.loadEventStart;
            
            trackEvent('page_load', {
                load_time: loadTime,
                page_url: window.location.href
            });
        }
    });
    
    // Enhanced error tracking
    window.addEventListener('error', function(e) {
        trackEvent('javascript_error', {
            message: e.message,
            filename: e.filename,
            lineno: e.lineno
        });
    });
    
    // Enhanced console welcome message
    console.log('%c🚗 Approved Car Claims', 'color: #db2d2e; font-size: 24px; font-weight: bold;');
    console.log('%cWebsite enhanced and loaded successfully!', 'color: #333; font-size: 14px;');
    console.log('%cFeatures: Loading screen, Floating contact, Enhanced animations, Performance optimizations', 'color: #666; font-size: 12px;');
    
    // Enhanced accessibility features
    function enhanceAccessibility() {
        // Add ARIA labels to interactive elements
        document.querySelectorAll('.faq-key-item').forEach((item, index) => {
            item.setAttribute('tabindex', '0');
            item.setAttribute('role', 'button');
            item.setAttribute('aria-expanded', 'false');
            item.setAttribute('aria-label', `FAQ item ${index + 1}`);
        });
        
        // Add skip link for keyboard navigation
        const skipLink = document.createElement('a');
        skipLink.href = '#main';
        skipLink.textContent = 'Skip to main content';
        skipLink.className = 'skip-link';
        skipLink.style.cssText = `
            position: absolute;
            top: -40px;
            left: 6px;
            background: #db2d2e;
            color: white;
            padding: 8px;
            text-decoration: none;
            border-radius: 4px;
            z-index: 10000;
        `;
        
        skipLink.addEventListener('focus', function() {
            this.style.top = '6px';
        });
        
        skipLink.addEventListener('blur', function() {
            this.style.top = '-40px';
        });
        
        document.body.insertBefore(skipLink, document.body.firstChild);
    }
    
    // Initialize accessibility enhancements
    enhanceAccessibility();
    
});

// Export functions for external use
window.AcceptedClaims = {
    showErrorModal: function() {
        const modal = document.getElementById('error-modal-1');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    },
    
    hideErrorModal: function() {
        const modal = document.getElementById('error-modal-1');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    },
    
    animateCounters: function() {
        const counters = document.querySelectorAll('.counter-number');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                counter.textContent = Math.floor(current).toLocaleString();
            }, 16);
        });
    }
}; 