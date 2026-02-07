<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'salon_website_db');

// WhatsApp configuration
define('WHATSAPP_NUMBER', '94771234567'); // Replace with actual number
define('SALON_NAME', 'Glamour Beauty Salon');
?>

<!-- WhatsApp button styling -->
<style>
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 40px;
    right: 40px;
    background-color: #25d366;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 3px #999;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}
.whatsapp-float:hover {
    background-color: #128C7E;
    color: #FFF;
}
</style>

<a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=Hello%20<?php echo urlencode(SALON_NAME); ?>%2C%20I%20would%20like%20to%20book%20an%20appointment" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>