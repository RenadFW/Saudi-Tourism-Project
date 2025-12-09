<?php
// Include database connection
include 'database.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_booking'])) {
        // Add new booking
        $destination = $_POST['destination'];
        $checkin = $_POST['checkin'];
        $checkout = $_POST['checkout'];
        $guests = $_POST['guests'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $special_requests = $_POST['special_requests'];
        
        $stmt = $pdo->prepare("INSERT INTO bookings (destination, checkin, checkout, guests, name, email, phone, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$destination, $checkin, $checkout, $guests, $name, $email, $phone, $special_requests]);
        
        echo "<div class='alert success'>Booking added successfully!</div>";
    } elseif (isset($_POST['delete_booking'])) {
        // Delete booking
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        
        echo "<div class='alert success'>Booking deleted successfully!</div>";
    } elseif (isset($_POST['update_booking'])) {
        // Update booking
        $id = $_POST['id'];
        $destination = $_POST['destination'];
        $checkin = $_POST['checkin'];
        $checkout = $_POST['checkout'];
        $guests = $_POST['guests'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $special_requests = $_POST['special_requests'];
        
        $stmt = $pdo->prepare("UPDATE bookings SET destination = ?, checkin = ?, checkout = ?, guests = ?, name = ?, email = ?, phone = ?, special_requests = ? WHERE id = ?");
        $stmt->execute([$destination, $checkin, $checkout, $guests, $name, $email, $phone, $special_requests, $id]);
        
        echo "<div class='alert success'>Booking updated successfully!</div>";
    }
}

// Fetch all bookings
$bookings = $pdo->query("SELECT * FROM bookings")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings & Contact - Saudi Tourism</title>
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
    <li class="nav-item"><a href="restaurants-hotels.html" class="nav-link">Restaurants & Hotels</a></li>
    <li class="nav-item"><a href="tourism-guide.html" class="nav-link">Tourism Guide</a></li>
    <li class="nav-item"><a href="bookings.html" class="nav-link">Book Now</a></li>
    <li class="nav-item"><a href="map.html" class="nav-link">Map</a></li>
    <li class="nav-item"><a href="admin.php" class="nav-link">Bookings & Contact</a></li>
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
      <section class="hero" style="background-image: url('hero1.jpg')">
    <div class="hero-content">
        <h1>Bookings & Contact</h1>
        <p>Manage bookings and contact information</p>
    </div>
</section>

       <section class="admin-section">
    <h2>Contact Information</h2>
    <div class="contact-cards">
        <div class="contact-card">
            <div class="contact-icon">📞</div>
            <h3>Phone Number</h3>
            <p>+966 55 123 4567</p>
        </div>
        
        <div class="contact-card">
            <div class="contact-icon">✉️</div>
            <h3>Email Address</h3>
            <p>sauditourism@hotmail.com</p>
        </div>
        
        <div class="contact-card">
            <div class="contact-icon">🕒</div>
            <h3>Working Hours</h3>
            <p>10:00 AM - 10:00 PM</p>
            <p class="hours-note">Tour guides available during these hours</p>
        </div>
    </div>
</section>

        <section class="admin-section">
            <h2>Existing Bookings</h2>
            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Destination</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Guests</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo ucfirst($booking['destination']); ?></td>
                            <td><?php echo $booking['checkin']; ?></td>
                            <td><?php echo $booking['checkout']; ?></td>
                            <td><?php echo $booking['guests']; ?></td>
                            <td><?php echo $booking['name']; ?></td>
                            <td><?php echo $booking['email']; ?></td>
                            <td><?php echo $booking['phone']; ?></td>
                            <td class="actions">
                                <button class="edit-btn" onclick="editBooking(<?php echo $booking['id']; ?>)">Edit</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="delete_booking" value="1">
                                    <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Edit Booking Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Edit Booking</h2>
                <form method="POST" id="editForm">
                    <input type="hidden" name="update_booking" value="1">
                    <input type="hidden" name="id" id="editId">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editDestination">Destination</label>
                            <select id="editDestination" name="destination" required>
                                <option value="">Select a destination</option>
                                <option value="riyadh">Riyadh & Diriyah</option>
                                <option value="jeddah">Jeddah</option>
                                <option value="alula">Al-Ula</option>
                                <option value="shoura">Shoura Island</option>
                                <option value="farasan">Farasan Islands</option>
                                <option value="taif">Taif</option>
                                <option value="dammam">Dammam</option>
                                <option value="abha">Abha</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editGuests">Number of Guests</label>
                            <input type="number" id="editGuests" name="guests" min="1" max="10" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editCheckin">Check-in Date</label>
                            <input type="date" id="editCheckin" name="checkin" required>
                        </div>
                        <div class="form-group">
                            <label for="editCheckout">Check-out Date</label>
                            <input type="date" id="editCheckout" name="checkout" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editName">Full Name</label>
                            <input type="text" id="editName" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="editEmail">Email</label>
                            <input type="email" id="editEmail" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editPhone">Phone Number</label>
                            <input type="tel" id="editPhone" name="phone" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="editSpecialRequests">Special Requests</label>
                        <textarea id="editSpecialRequests" name="special_requests" rows="4"></textarea>
                    </div>
                    <button type="submit" class="cta-button">Update Booking</button>
                </form>
            </div>
        </div>
    </main>

   <footer>
    <div class="footer-content">
        <p>&copy; <span class="footer-year">2025</span> Saudi Tourism. All rights reserved.</p>
    </div>
</footer>

    <script src="script.js"></script>
    <script>
        // Edit booking functionality
        function editBooking(id) {
            
            document.getElementById('editId').value = id;
            
            // Show the modal
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Close modal when clicking the X
        document.querySelector('.close').addEventListener('click', function() {
            document.getElementById('editModal').style.display = 'none';
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>