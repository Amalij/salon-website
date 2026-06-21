// =========================================================================
// 🚀 CLEANED SCRIPT.JS - ONLY FOR MOBILE MENU & BOOKING VALIDATION
// =========================================================================

document.addEventListener('DOMContentLoaded', function() {
    
    const timeSelect = document.getElementById('time');

    // =========================================================================
    // 1. MOBILE MENU LOGIC
    // =========================================================================
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const closeMenuBtn = document.querySelector('.close-menu-btn');
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileMenuLinks = document.querySelectorAll('.mobile-menu a');
    
    if (mobileMenuBtn && closeMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.style.display = 'block';
            document.body.style.overflow = 'hidden';
        });
        
        closeMenuBtn.addEventListener('click', () => {
            mobileMenu.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
        });
    }
    
    // =========================================================================
    // 2. BOOKING FORM VALIDATION & WHATSAPP REDIRECTION
    // =========================================================================
    const bookingForm = document.getElementById('bookingForm');
    
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            const nameEl = document.getElementById('name');
            const phoneEl = document.getElementById('phone');
            const emailEl = document.getElementById('email');
            const serviceEl = document.getElementById('service');
            const dateEl = document.getElementById('date');
            const timeEl = document.getElementById('time');

            if (!nameEl || !phoneEl || !serviceEl || !dateEl || !timeEl) return;

            const name = nameEl.value.trim();
            const phone = phoneEl.value.trim();
            const email = emailEl ? emailEl.value.trim() : '';
            const service = serviceEl.value;
            const date = dateEl.value;
            const time = timeSelect ? timeSelect.value : timeEl.value;
            
            let isValid = true;
            let errorMessage = '';
            
            if (!name) { isValid = false; errorMessage += 'Please enter your name.\n'; }
            if (!phone) { isValid = false; errorMessage += 'Please enter your phone number.\n'; }
            
            const phoneRegex = /^[0-9]{10}$/;
            if (phone && !phoneRegex.test(phone.replace(/[^0-9]/g, ''))) {
                isValid = false;
                errorMessage += 'Please enter a valid 10-digit phone number.\n';
            }
            
            if (!isValid) {
                e.preventDefault(); 
                alert('Please fix the following errors:\n\n' + errorMessage);
                return false;
            }
            
            const whatsappMessage = `Hello, I would like to book a ${service} service on ${date} at ${time}. My name is ${name}. Phone: ${phone}${email ? ', Email: ' + email : ''}`;
            const encodedMessage = encodeURIComponent(whatsappMessage);
            const whatsappUrl = `https://wa.me/94771234567?text=${encodedMessage}`;
            
            window.open(whatsappUrl, '_blank');
        });
    }
    
    const dateInput = document.getElementById('date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }
    
    if (timeSelect) {
        const timeSlots = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
        if (timeSelect.options.length <= 1) { 
            timeSlots.forEach(time => {
                const option = document.createElement('option');
                option.value = time;
                option.textContent = time;
                timeSelect.appendChild(option);
            });
        }
    }
    
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) value = value.substring(0, 10);
            if (value.length > 3 && value.length <= 6) {
                value = '(' + value.substring(0, 3) + ') ' + value.substring(3);
            } else if (value.length > 6) {
                value = '(' + value.substring(0, 3) + ') ' + value.substring(3, 6) + '-' + value.substring(6, 10);
            }
            e.target.value = value;
        });
    }

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({ top: targetElement.offsetTop - 80, behavior: 'smooth' });
            }
        });
    });
});