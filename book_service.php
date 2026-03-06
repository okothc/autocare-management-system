<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Service | AutoCare</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<section class="booking">
    <h2>Book a Service</h2>
    <p>Please fill in the form below</p>

    <form class="booking-form" method="post">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>

        <select name="service" required>
            <option value="">Select Service</option>
            <option>Car Servicing</option>
            <option>Engine Repair</option>
            <option>Car Wash</option>
        </select>

        <input type="date" name="service_date" required>

        <textarea name="notes" placeholder="Additional Notes (optional)"></textarea>

        <button type="submit" name="book_service">Submit Booking</button>
    </form>
</section>

<?php include '../includes/footer.php'; ?>

</body>
</html>
