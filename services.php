<?php require_once 'includes/db_connection.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="service-hero">
    <div class="container">
        <h1>Our Premium Services</h1>
    </div>
</section>

<!-- All Services -->
<section class="services-section">
    <div class="container">
        <h2 class="section-title">Beauty Services</h2>
        <div class="services-grid">
            <?php
            $services = $conn->query("SELECT * FROM services");
            while($service = $services->fetch_assoc()):
            ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="assets/images/<?php echo $service['image_path']; ?>" alt="<?php echo $service['service_name']; ?>">
                </div>
                <div class="service-content">
                    <h3><?php echo $service['service_name']; ?></h3>
                    <p><?php echo $service['description']; ?></p>
                    <a href="service-details/<?php echo $service['category']; ?>.php" class="btn btn-secondary">View Details & Book</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="hero" style="height: 50vh; margin-top: 0;">
    <div class="container">
        <div class="hero-content">
            <h2>Special Offer</h2>
            <p style="font-size: 1.2rem;">Book any 3 services and get 20% off on your total bill!</p>
            <a href="contact.php#booking" class="btn">Book Now</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>