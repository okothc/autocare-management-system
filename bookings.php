<?php
include "../includes/db.php";
?>


<link rel="stylesheet" href="assets/css/admin.css">

<div class="dashboard">
    <div class="overlay">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2>AutoCare</h2>

            <a href="bookings.php">📋 Bookings</a>
            <a href="../index.php">🚪 Logout</a>
        </div>

        <!-- Content -->
        <div class="content">
            <h1>Customer Bookings</h1>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                $query = "SELECT * FROM bookings ORDER BY id DESC";
                $result = mysqli_query($conn, $query);

                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['service_type']; ?></td>
                        <td><?php echo $row['service_date']; ?></td>
                        <td><?php echo $row['booking_time']; ?></td>
                        <td><?php echo $row['status']; ?></td>

                        <td>
                            <a class="btn approve" href="approve.php?id=<?php echo $row['id']; ?>">Approve</a>
                            <a class="btn reject" href="reject.php?id=<?php echo $row['id']; ?>">Reject</a>
                        </td>
                    </tr>
                    
                <?php } ?>
        

            </table>

        </div>
    </div>
</div>
