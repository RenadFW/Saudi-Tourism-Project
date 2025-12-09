<?php
// Include database connection
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $destination = $_POST['destination'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests = $_POST['guests'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $special_requests = $_POST['special_requests'];
    
    // Validate dates
    if (new DateTime($checkin) >= new DateTime($checkout)) {
        die("Error: Check-out date must be after check-in date.");
    }
    
    // Insert booking into database
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (destination, checkin, checkout, guests, name, email, phone, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$destination, $checkin, $checkout, $guests, $name, $email, $phone, $special_requests]);
        
        // Redirect to success page or show success message
        echo "<script>alert('Booking submitted successfully!'); window.location.href = 'bookings.html';</script>";
    } catch(PDOException $e) {
        die("Error: Could not save booking. " . $e->getMessage());
    }
} else {
    // Redirect if accessed directly
    header('Location: bookings.html');
    exit;
}
?>