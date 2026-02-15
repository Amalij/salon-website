<?php
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $customer_name = sanitize_input($_POST['name']);
    $phone = sanitize_input($_POST['phone']);
    $email = sanitize_input($_POST['email']);
    $service_category = sanitize_input($_POST['service']);
    $booking_date = sanitize_input($_POST['date']);
    $booking_time = sanitize_input($_POST['time']);
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    
    // Validation
    $errors = [];
    
    if (empty($customer_name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($service_category)) {
        $errors[] = "Service category is required";
    }
    
    if (empty($booking_date)) {
        $errors[] = "Booking date is required";
    }
    
    if (empty($booking_time)) {
        $errors[] = "Booking time is required";
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO bookings (customer_name, phone, email, service_category, booking_date, booking_time, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $customer_name, $phone, $email, $service_category, $booking_date, $booking_time, $message);
        
        if ($stmt->execute()) {
            // Generate WhatsApp message
            $whatsapp_message = "Hello, I would like to book a {$service_category} on {$booking_date} at {$booking_time}. My name is {$customer_name}. Phone: {$phone}" . ($email ? ", Email: {$email}" : "");
            $encoded_message = urlencode($whatsapp_message);
            $whatsapp_url = "https://wa.me/" . WHATSAPP_NUMBER . "?text={$encoded_message}";
            
            // Store success message in session
            $_SESSION['booking_success'] = true;
            $_SESSION['whatsapp_url'] = $whatsapp_url;
            
            // Redirect to thank you page or show success message
            header("Location: " . $_SERVER['HTTP_REFERER'] . "?success=1");
            exit();
        } else {
            $errors[] = "Error booking appointment. Please try again.";
        }
        
        $stmt->close();
    }
    
    // Store errors in session if any
    if (!empty($errors)) {
        $_SESSION['booking_errors'] = $errors;
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=1");
        exit();
    }
}

$conn->close();
?>