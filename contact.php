<?php require_once 'includes/db_connection.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="service-hero">
    <div class="container">
        <h1>Contact Us</h1>
    </div>
</section>

<!-- Contact & Booking Section -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="contact-content">
            <!-- Contact Information -->
            <div class="contact-info">
                <h3>Get In Touch</h3>
                
                <div class="contact-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Our Location</h4>
                        <p>123 Beauty Street,<br>Colombo 05, Sri Lanka</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone Number</h4>
                        <p>+94 77 123 4567</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email Address</h4>
                        <p>info@glamourbeauty.com</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Opening Hours</h4>
                        <p>Monday - Friday: 9:00 AM - 7:00 PM<br>
                        Saturday: 9:00 AM - 5:00 PM<br>
                        Sunday: 10:00 AM - 4:00 PM</p>
                    </div>
                </div>
                
                <h4 style="margin-top: 30px;">Follow Us</h4>
                <div class="social-links">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/94771234567" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <!-- Booking Form -->
            <div class="booking-form" id="booking">
                <h3>Book Your Appointment</h3>
                
                <?php
                // Display messages
                if (isset($_GET['success'])) {
                    echo '<div class="message success">Booking successful! Check your WhatsApp for confirmation.</div>';
                }
                
                if (isset($_SESSION['booking_errors'])) {
                    echo '<div class="message error">';
                    foreach ($_SESSION['booking_errors'] as $error) {
                        echo '<p>' . $error . '</p>';
                    }
                    echo '</div>';
                    unset($_SESSION['booking_errors']);
                }
                ?>
                
                <form id="bookingForm" action="includes/booking-process.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="(077) 123-4567">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email">
                    </div>
                    
                    <div class="form-group">
                        <label for="service">Service Category *</label>
                        <select id="service" name="service" required>
                            <option value="">Select a Service</option>
                            <option value="Waxing">Waxing</option>
                            <option value="Hair">Hair Styling</option>
                            <option value="Skin">Skin Treatments</option>
                            <option value="Nail">Nail Care</option>
                            <option value="Body">Body Massage</option>
                            <option value="Kids">Kids Services</option>
                            <option value="Bridal">Bridal Package</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Preferred Date *</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="time">Preferred Time *</label>
                        <select id="time" name="time" required>
                            <option value="">Select Time</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Special Requests (Optional)</label>
                        <textarea id="message" name="message" rows="4" placeholder="Any specific requirements or allergies?"></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Book Appointment</button>
                    
                    <p style="margin-top: 15px; font-size: 0.9rem; color: #666;">
                        <i class="fas fa-info-circle"></i> After booking, you'll be redirected to WhatsApp to confirm your appointment.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="services-section">
    <div class="container">
        <h2 class="section-title">Find Our Salon</h2>
        <div style="border-radius: var(--border-radius); overflow: hidden; box-shadow: var(--shadow);">
            <!-- Replace with actual Google Maps embed code -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.798511757678!2d79.85877441522963!3d6.914649195003791!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25963120b1509%3A0x2f3d2b63c8f6d6b1!2sColombo%2005%2C%20Sri%20Lanka!5e0!3m2!1sen!2sus!4v1622541234567!5m2!1sen!2sus" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>