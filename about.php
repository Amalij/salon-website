<?php require_once 'includes/db_connection.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
$owner = $conn->query("SELECT * FROM salon_owner LIMIT 1")->fetch_assoc();
?>

<!-- Hero Section -->
<section class="service-hero">
    <div class="container">
        <h1>About Our Salon</h1>
    </div>
</section>

<!-- About Details -->
<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="owner-image">
                <img src="assets/images/<?php echo $owner['image_path']; ?>" alt="<?php echo $owner['owner_name']; ?>">
            </div>
            <div class="about-text">
                <h2>Meet Our Founder</h2>
                <h3 class="owner-name"><?php echo $owner['owner_name']; ?></h3>
                <span class="experience-badge"><?php echo $owner['experience_years']; ?>+ Years Experience</span>
                <p><?php echo $owner['bio']; ?></p>
                
                <h4 style="margin-top: 30px; margin-bottom: 15px;">Expertise</h4>
                <p><?php echo $owner['expertise']; ?></p>
                
                <h4 style="margin-top: 30px; margin-bottom: 15px;">Our Mission</h4>
                <p>At Glamour Beauty Salon, we believe in enhancing natural beauty through personalized care and attention to detail. Our mission is to provide a sanctuary where every client feels pampered, confident, and beautiful.</p>
                
                <h4 style="margin-top: 30px; margin-bottom: 15px;">Our Values</h4>
                <ul style="list-style: none; padding-left: 0;">
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-pink); margin-right: 10px;"></i> Quality Service with Premium Products</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-pink); margin-right: 10px;"></i> Hygienic and Safe Environment</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-pink); margin-right: 10px;"></i> Certified Professional Staff</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-pink); margin-right: 10px;"></i> Personalized Attention to Every Client</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="services-section">
    <div class="container">
        <h2 class="section-title">Our Expert Team</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-image">
                    <img src="assets/images/stylist1.jpg" alt="Senior Stylist">
                </div>
                <div class="service-content">
                    <h3>Sarah Miller</h3>
                    <p>Senior Hair Stylist with 8 years of experience specializing in color correction and bridal hair.</p>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image">
                    <img src="assets/images/therapist1.jpg" alt="Skin Therapist">
                </div>
                <div class="service-content">
                    <h3>Lisa Chen</h3>
                    <p>Certified Skin Therapist expert in facial treatments, acne solutions, and anti-aging treatments.</p>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image">
                    <img src="assets/images/nail1.jpg" alt="Nail Artist">
                </div>
                <div class="service-content">
                    <h3>Maya Rodriguez</h3>
                    <p>Nail Art Specialist creating stunning designs with attention to detail and hygiene.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>