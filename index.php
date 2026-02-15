<?php require_once 'includes/db_connection.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Glamour Beauty Salon</h1>
            <p>Enhancing Your Natural Beauty</p>
            <a href="contact.php#booking" class="btn">Book Appointment</a>
        </div>
    </div>
</section>

<!-- About   -->
<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="owner-image">
                <img src="assets/images/owner.jpg" alt="Salon Owner">
            </div>
            <div class="about-text">
                <h2>About Us</h2>
                <h3 class="owner-name">Emma Johnson</h3>
                <span class="experience-badge">15+ Years Experience</span>
                <p>Welcome to Glamour Beauty Salon, where beauty meets relaxation. Founded by Emma Johnson with over 15 years of experience in the beauty industry, our salon provides premium beauty services in a luxurious and comfortable environment.</p>
                <p>Our team of certified professionals is dedicated to enhancing your natural beauty using the latest techniques and highest quality products.</p>
                <a href="about.php" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="services-section">
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <?php
            $services = $conn->query("SELECT * FROM services LIMIT 6");
            while($service = $services->fetch_assoc()):
          
            ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="assets/images/<?php echo $service['image_path']; ?>" alt="<?php echo $service['service_name']; ?>">
                </div>
                <div class="service-content">
                    <h3><?php echo $service['service_name']; ?></h3>
                    <p><?php echo substr($service['description'], 0, 100) . '...'; ?></p>
                    <a href="service-details/<?php echo $service['category']; ?>.php" class="btn btn-secondary">View More</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="services.php" class="btn">View All Services</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="hero" style="height: 60vh; margin-top: 0;">
    <div class="container">
        <div class="hero-content">
            <h2>Ready for Your Transformation?</h2>
            <p style="font-size: 1.2rem;">Book your appointment today and experience luxury beauty care</p>
            <a href="contact.php#booking" class="btn">Book Now</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>