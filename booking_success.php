<?php
include 'database.php';

// Get booking ID from URL
$booking_id = $_GET['id'] ?? 0;

// Fetch booking details
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header('Location: bookings.html');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Saudi Tourism</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="index.html">Saudi Tourism</a>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="index.html" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="destinations.html" class="nav-link">Destinations</a></li>
                    <li class="nav-item"><a href="bookings.html" class="nav-link">Book Now</a></li>
                    <li class="nav-item"><a href="map.html" class="nav-link">Map</a></li>
                    <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
                </ul>
                <div class="language-selector">
                    <select id="language">
                        <option value="en">English</option>
                        <option value="ar">العربية</option>
                    </select>
                </div>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="page-header">
            <h1>Booking Confirmed!</h1>
            <p>Thank you for choosing Saudi Tourism</p>
        </section>

        <section class="booking-confirmation">
            <div class="confirmation-card">
                <div class="confirmation-header">
                    <h2>Booking Details</h2>
                    <div class="confirmation-id">Booking ID: #<?php echo $booking['id']; ?></div>
                </div>
                
                <div class="confirmation-details">
                    <div class="detail-row">
                        <span class="detail-label">Destination:</span>
                        <span class="detail-value"><?php echo ucfirst($booking['destination']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Check-in:</span>
                        <span class="detail-value"><?php echo $booking['checkin']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Check-out:</span>
                        <span class="detail-value"><?php echo $booking['checkout']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Guests:</span>
                        <span class="detail-value"><?php echo $booking['guests']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value"><?php echo $booking['name']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value"><?php echo $booking['email']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value"><?php echo $booking['phone']; ?></span>
                    </div>
                    <?php if (!empty($booking['special_requests'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Special Requests:</span>
                        <span class="detail-value"><?php echo $booking['special_requests']; ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="confirmation-actions">
                    <a href="index.html" class="cta-button">Back to Home</a>
                    <a href="bookings.html" class="cta-button secondary">Book Another Trip</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2023 Saudi Tourism. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>