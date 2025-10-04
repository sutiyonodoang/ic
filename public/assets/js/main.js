document.addEventListener('DOMContentLoaded', function() {
    // Initialize all interactive components
    initNavbar();
    initForms();
    initScrollEffects();
    initHeroCarousel();
    initDonationForm();
    initProgramFilters();
    initContactForm();
    initNewsletterForm();
});

// Hero Carousel initialization
function initHeroCarousel() {
    const heroCarousel = document.getElementById('heroCarousel');
    if (!heroCarousel) return;

    // Initialize Bootstrap carousel with custom options
    const carousel = new bootstrap.Carousel(heroCarousel, {
        interval: 5000,  // 5 seconds auto-slide
        wrap: true,      // Enable infinite loop
        pause: 'hover'   // Pause on hover
    });

    // Add smooth transition effects
    heroCarousel.addEventListener('slide.bs.carousel', function (e) {
        const activeItem = heroCarousel.querySelector('.carousel-item.active');
        const nextItem = e.relatedTarget;
        
        // Add fade effect
        activeItem.style.transition = 'opacity 0.6s ease-in-out';
        nextItem.style.transition = 'opacity 0.6s ease-in-out';
    });

    // Add touch/swipe support for mobile
    let startX = 0;
    let endX = 0;

    heroCarousel.addEventListener('touchstart', function(e) {
        startX = e.touches[0].clientX;
    });

    heroCarousel.addEventListener('touchend', function(e) {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    });

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = startX - endX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                carousel.next();
            } else {
                // Swipe right - previous slide
                carousel.prev();
            }
        }
    }
}

// Navbar scroll effect
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

// Form utilities
function initForms() {
    // Add floating labels effect
    const formControls = document.querySelectorAll('.form-control');
    formControls.forEach(control => {
        control.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        control.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
}

// Smooth scrolling and animations
function initScrollEffects() {
    // Smooth scroll for anchor links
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

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
            }
        });
    }, observerOptions);

    // Observe stat cards and program cards
    document.querySelectorAll('.stat-card, .program-card, .card').forEach(card => {
        observer.observe(card);
    });
}

// Donation form functionality
function initDonationForm() {
    const donationForm = document.getElementById('donationForm');
    if (!donationForm) return;

    // Handle custom amount toggle
    const customAmountRadio = document.getElementById('customAmount');
    const customAmountInput = document.getElementById('customAmountInput');
    
    if (customAmountRadio && customAmountInput) {
        document.querySelectorAll('input[name="amount"]').forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'custom') {
                    customAmountInput.style.display = 'block';
                    customAmountInput.focus();
                    customAmountInput.required = true;
                } else {
                    customAmountInput.style.display = 'none';
                    customAmountInput.required = false;
                }
            });
        });
    }

    // Handle form submission
    donationForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const messageDiv = document.getElementById('donationMessage');
        const submitBtn = this.querySelector('button[type="submit"]');
        
        // Get selected amount
        const selectedAmount = document.querySelector('input[name="amount"]:checked')?.value;
        let amount = selectedAmount;
        
        if (selectedAmount === 'custom') {
            amount = customAmountInput.value;
        }
        
        if (!amount || amount <= 0) {
            showMessage(messageDiv, 'Mohon pilih atau masukkan jumlah donasi yang valid.', 'danger');
            return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        
        // Simulate donation processing
        setTimeout(() => {
            // In real application, this would integrate with payment processor
            showMessage(messageDiv, 
                `Terima kasih atas donasi murah hati Anda sebesar $${amount}! Anda akan menerima email konfirmasi segera.`, 
                'success'
            );
            
            // Reset form
            donationForm.reset();
            customAmountInput.style.display = 'none';
            
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-heart me-2"></i>Donasi Sekarang';
        }, 2000);
    });
}

// Program filters
function initProgramFilters() {
    const filterButtons = document.querySelectorAll('#programFilter button');
    const programItems = document.querySelectorAll('.program-item');
    
    if (!filterButtons.length || !programItems.length) return;
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Get filter value
            const filter = this.getAttribute('data-filter');
            
            // Add filtering class to all items first
            programItems.forEach(item => {
                item.classList.add('filtering');
            });
            
            // Filter program items with delay for smooth animation
            setTimeout(() => {
                programItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    
                    if (filter === 'all' || category === filter) {
                        item.style.display = 'block';
                        item.classList.remove('filtering');
                        item.classList.add('show');
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('show');
                    }
                });
            }, 150);
            
            // Update visible count and show message
            setTimeout(() => {
                const visibleItems = Array.from(programItems).filter(item => 
                    item.style.display !== 'none'
                );
                
                // Remove any existing filter messages
                const existingMessage = document.querySelector('.filter-message');
                if (existingMessage) {
                    existingMessage.remove();
                }
                
                // Add filter result message
                if (filter !== 'all') {
                    const programsGrid = document.getElementById('programsGrid');
                    const message = document.createElement('div');
                    message.className = 'alert alert-info filter-message mb-4';
                    message.innerHTML = `<i class="fas fa-filter me-2"></i>Menampilkan ${visibleItems.length} program kategori <strong>${filter}</strong>`;
                    programsGrid.insertBefore(message, programsGrid.firstChild);
                }
            }, 300);
        });
    });
}

// Contact form functionality
function initContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;

    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const messageDiv = document.getElementById('contactMessage');
        const submitBtn = this.querySelector('button[type="submit"]');
        
        // Basic validation
        const name = formData.get('firstName') + ' ' + formData.get('lastName');
        const email = formData.get('email');
        const message = formData.get('message');
        
        if (!name.trim() || !email || !message.trim()) {
            showMessage(messageDiv, 'Mohon isi semua bidang yang diperlukan.', 'danger');
            return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
        
        // Prepare data for API
        const data = {
            name: name,
            email: email,
            message: message,
            subject: formData.get('subject')
        };
        
        // Send to API
        fetch('/api/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(messageDiv, data.success, 'success');
                contactForm.reset();
            } else {
                showMessage(messageDiv, data.error || 'Terjadi kesalahan. Silakan coba lagi.', 'danger');
            }
        })
        .catch(error => {
            showMessage(messageDiv, 'Terjadi kesalahan. Silakan coba lagi.', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Kirim Pesan';
        });
    });
}

// Newsletter form functionality
function initNewsletterForm() {
    const newsletterForm = document.getElementById('newsletterForm');
    if (!newsletterForm) return;

    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = this.querySelector('input[type="email"]').value;
        const messageDiv = document.getElementById('newsletterMessage');
        const submitBtn = this.querySelector('button[type="submit"]');
        
        if (!email || !isValidEmail(email)) {
            showMessage(messageDiv, 'Mohon masukkan alamat email yang valid.', 'danger');
            return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Berlangganan...';
        
        // Send to API
        fetch('/api/newsletter', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(messageDiv, data.success, 'success');
                newsletterForm.reset();
            } else {
                showMessage(messageDiv, data.error || 'Terjadi kesalahan. Silakan coba lagi.', 'danger');
            }
        })
        .catch(error => {
            showMessage(messageDiv, 'Terjadi kesalahan. Silakan coba lagi.', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Berlangganan';
        });
    });
}

// Utility functions
function showMessage(container, message, type) {
    container.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Counter animation for statistics
function animateCounter(element, target, duration = 2000) {
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString();
    }, 16);
}

// Initialize counter animations when elements are visible
function initCounterAnimations() {
    const counters = document.querySelectorAll('.stat-card h3');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                const target = parseInt(entry.target.textContent.replace(/[^0-9]/g, ''));
                if (target) {
                    entry.target.classList.add('animated');
                    animateCounter(entry.target, target);
                }
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
}

// Initialize counter animations
initCounterAnimations();

// Program card click handler
document.querySelectorAll('.program-card').forEach(card => {
    card.addEventListener('click', function(e) {
        if (e.target.tagName !== 'A' && e.target.tagName !== 'BUTTON') {
            const link = this.querySelector('a[href^="/programs/"]');
            if (link) {
                window.location.href = link.href;
            }
        }
    });
});

// Back to top button
function initBackToTop() {
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    backToTopBtn.className = 'btn btn-primary position-fixed';
    backToTopBtn.style.cssText = `
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: none;
    `;
    
    document.body.appendChild(backToTopBtn);
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopBtn.style.display = 'block';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Initialize back to top button
initBackToTop();