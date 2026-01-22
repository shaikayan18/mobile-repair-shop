// MobifiXX - Main JavaScript File

// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.textContent = navMenu.classList.contains('active') ? '✕' : '☰';
        });
        
        // Close menu when clicking on a link
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                mobileMenuToggle.textContent = '☰';
            });
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Repair Booking Form Handler
    const repairBookingForm = document.getElementById('repairBookingForm');
    if (repairBookingForm) {
        repairBookingForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formSuccess = document.getElementById('formSuccess');
            const formError = document.getElementById('formError');
            const submitButton = this.querySelector('button[type="submit"]');
            
            // Hide previous messages
            formSuccess.style.display = 'none';
            formError.style.display = 'none';
            
            // Disable submit button
            submitButton.disabled = true;
            submitButton.textContent = 'Submitting...';
            
            // Get form data
            const formData = {
                customerName: document.getElementById('customerName').value,
                mobileNumber: document.getElementById('mobileNumber').value,
                phoneBrand: document.getElementById('phoneBrand').value,
                phoneModel: document.getElementById('phoneModel').value,
                issueDescription: document.getElementById('issueDescription').value
            };
            
            try {
                // Send to API
                const response = await fetch('../api/repair-booking.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    formSuccess.style.display = 'block';
                    repairBookingForm.reset();
                    
                    // Optional: Open WhatsApp with pre-filled message
                    const whatsappMessage = `Hi, I've submitted a repair request for my ${formData.phoneBrand} ${formData.phoneModel}. Issue: ${formData.issueDescription}`;
                    const whatsappUrl = `https://wa.me/919964786858?text=${encodeURIComponent(whatsappMessage)}`;
                    
                    setTimeout(() => {
                        if (confirm('Would you like to notify us on WhatsApp as well?')) {
                            window.open(whatsappUrl, '_blank');
                        }
                    }, 1000);
                } else {
                    formError.textContent = result.message || 'Something went wrong. Please try again.';
                    formError.style.display = 'block';
                }
            } catch (error) {
                console.error('Error:', error);
                formError.textContent = 'Network error. Please check your connection and try again.';
                formError.style.display = 'block';
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = 'Submit Repair Request';
            }
        });
    }
    
    // Contact Form Handler
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formSuccess = document.getElementById('contactFormSuccess');
            const formError = document.getElementById('contactFormError');
            const submitButton = this.querySelector('button[type="submit"]');
            
            formSuccess.style.display = 'none';
            formError.style.display = 'none';
            
            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';
            
            const formData = {
                name: document.getElementById('contactName').value,
                email: document.getElementById('contactEmail').value,
                phone: document.getElementById('contactPhone').value,
                message: document.getElementById('contactMessage').value
            };
            
            try {
                const response = await fetch('../api/contact.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    formSuccess.style.display = 'block';
                    contactForm.reset();
                } else {
                    formError.textContent = result.message || 'Something went wrong. Please try again.';
                    formError.style.display = 'block';
                }
            } catch (error) {
                console.error('Error:', error);
                formError.textContent = 'Network error. Please try again.';
                formError.style.display = 'block';
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = 'Send Message';
            }
        });
    }
    
    // Load services dynamically (if on services page)
    const servicesGrid = document.getElementById('servicesGrid');
    if (servicesGrid && servicesGrid.dataset.dynamic === 'true') {
        loadServices();
    }
    
    // Load accessories dynamically (if on accessories page)
    const accessoriesContainer = document.getElementById('accessoriesContainer');
    if (accessoriesContainer) {
        loadAccessories();
    }
    
    // Load mobiles dynamically (if on mobiles page)
    const mobilesContainer = document.getElementById('mobilesContainer');
    if (mobilesContainer) {
        loadMobiles();
    }
});

// Function to load services from API
async function loadServices() {
    try {
        const response = await fetch('../api/services.php');
        const result = await response.json();
        
        if (result.success && result.data) {
            const servicesGrid = document.getElementById('servicesGrid');
            servicesGrid.innerHTML = '';
            
            result.data.forEach(service => {
                const serviceCard = createServiceCard(service);
                servicesGrid.appendChild(serviceCard);
            });
        }
    } catch (error) {
        console.error('Error loading services:', error);
    }
}

// Function to create service card element
function createServiceCard(service) {
    const card = document.createElement('div');
    card.className = 'service-card';
    
    const icons = {
        'Screen Replacement': '📱',
        'Battery Replacement': '🔋',
        'Charging Port Repair': '🔌',
        'Speaker/Mic Issues': '🔊',
        'Software Issues': '⚙️'
    };
    
    card.innerHTML = `
        <div class="service-icon">${icons[service.name] || '🔧'}</div>
        <h3>${service.name}</h3>
        <p>${service.description}</p>
        <a href="services.html#${service.name.toLowerCase().replace(/\s+/g, '-')}" class="service-link">
            View Details →
        </a>
    `;
    
    return card;
}

// Function to load accessories from API
async function loadAccessories() {
    try {
        const response = await fetch('../api/accessories.php');
        const result = await response.json();
        
        if (result.success && result.data) {
            const container = document.getElementById('accessoriesContainer');
            
            // Group by category
            const categories = {};
            result.data.forEach(item => {
                if (!categories[item.category]) {
                    categories[item.category] = [];
                }
                categories[item.category].push(item);
            });
            
            // Render each category
            Object.keys(categories).forEach(category => {
                const section = createAccessorySection(category, categories[category]);
                container.appendChild(section);
            });
        }
    } catch (error) {
        console.error('Error loading accessories:', error);
    }
}

// Function to create accessory section
function createAccessorySection(category, items) {
    const section = document.createElement('div');
    section.className = 'accessory-category';
    
    let itemsHTML = '';
    items.forEach(item => {
        itemsHTML += `
            <div class="accessory-card">
                <div class="accessory-image">
                    ${item.image_url ? `<img src="${item.image_url}" alt="${item.name}">` : '<div class="placeholder-image">📦</div>'}
                </div>
                <h4>${item.name}</h4>
                <p>${item.description || ''}</p>
                ${item.price ? `<p class="price">₹${item.price}</p>` : ''}
                <div class="accessory-actions">
                    <a href="https://wa.me/919964786858?text=I'm interested in ${encodeURIComponent(item.name)}" 
                       target="_blank" class="btn btn-primary btn-sm">
                        Enquire on WhatsApp
                    </a>
                </div>
            </div>
        `;
    });
    
    section.innerHTML = `
        <h3>${category}</h3>
        <div class="accessories-grid">
            ${itemsHTML}
        </div>
    `;
    
    return section;
}

// Function to load mobiles from API
async function loadMobiles() {
    try {
        const response = await fetch('../api/mobiles.php');
        const result = await response.json();
        
        if (result.success && result.data) {
            const container = document.getElementById('mobilesContainer');
            container.innerHTML = '';
            
            result.data.forEach(mobile => {
                const card = createMobileCard(mobile);
                container.appendChild(card);
            });
        }
    } catch (error) {
        console.error('Error loading mobiles:', error);
    }
}

// Function to create mobile card
function createMobileCard(mobile) {
    const card = document.createElement('div');
    card.className = 'mobile-card';
    
    card.innerHTML = `
        <div class="mobile-badge ${mobile.condition}">${mobile.condition === 'new' ? 'New' : 'Used'}</div>
        <h4>${mobile.brand} ${mobile.model}</h4>
        <p>${mobile.description || ''}</p>
        ${mobile.price ? `<p class="price">₹${mobile.price}</p>` : '<p class="price">Price on Request</p>'}
        <a href="https://wa.me/919964786858?text=I'm interested in ${encodeURIComponent(mobile.brand + ' ' + mobile.model)}" 
           target="_blank" class="btn btn-primary">
            Contact for Availability
        </a>
    `;
    
    return card;
}

// Utility function to format phone numbers
function formatPhoneNumber(phone) {
    return phone.replace(/(\d{5})(\d{5})/, '$1 $2');
}

// Utility function to validate phone number
function validatePhone(phone) {
    const phoneRegex = /^[0-9]{10}$/;
    return phoneRegex.test(phone);
}

// Utility function to validate email
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}
