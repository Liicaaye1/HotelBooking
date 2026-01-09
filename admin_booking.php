<?php
session_start();
require_once("db.php");

// Protect page - only admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: AdminLogin.php");
    exit();
}

$username = $_SESSION['username'];



/* ===============================
   UPDATE BOOKING STATUS
================================ */
if (isset($_GET['action'], $_GET['id'])) {

    $booking_id = intval($_GET['id']);
    $action = $_GET['action'];

    // Get booking + room info
    $booking = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT room_id FROM bookings WHERE id=$booking_id")
    );

    if (!$booking) {
        header("Location: admin_bookings.php");
        exit();
    }

    $room_id = $booking['room_id'];

    /* CONFIRM BOOKING */
    if ($action === 'confirm') {

        mysqli_query($conn,
            "UPDATE bookings 
             SET booking_status='confirmed' 
             WHERE id=$booking_id"
        );

        mysqli_query($conn,
            "UPDATE rooms 
             SET STATUS='booked' 
             WHERE id=$room_id"
        );
    }

    /* CANCEL BOOKING */
    if ($action === 'cancel') {

        mysqli_query($conn,
            "UPDATE bookings 
             SET booking_status='cancelled' 
             WHERE id=$booking_id"
        );

        mysqli_query($conn,
            "UPDATE rooms 
             SET STATUS='available' 
             WHERE id=$room_id"
        );
    }

    header("Location: admin_booking.php");
    exit();
}

/* FETCH BOOKINGS */
$result = mysqli_query($conn, "
    SELECT b.*, u.username, r.room_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Booking Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>

<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#003366] text-white hidden md:block">
        <div class="p-6 text-center border-b border-white/20">
            <h1 class="text-2xl font-bold">CoastalView</h1>
            <p class="text-sm text-gray-300">Admin Panel</p>
        </div>

        <nav class="mt-6">
            <a href="Admin_dashboard.php" class="flex items-center px-6 py-3 hover:bg-white/10 transition">
                <i class="fa-solid fa-gauge mr-3"></i> Dashboard
            </a>
            <a href="add_room.php" class="flex items-center px-6 py-3 hover:bg-white/10 transition">
                <i class="fa-solid fa-bed mr-3"></i> Add Room
            </a>
            <a href="listRooms.php" class="flex items-center px-6 py-3 hover:bg-white/10 transition">
                <i class="fa-solid fa-hotel mr-3"></i> Manage Rooms
            </a>
            <a href="admin_bookings.php" class="flex items-center px-6 py-3 bg-white/10 transition">
                <i class="fa-solid fa-calendar-check mr-3"></i> Bookings
            </a>
            <a href="users.php" class="flex items-center px-6 py-3 hover:bg-white/10 transition">
                <i class="fa-solid fa-users mr-3"></i> Users
            </a>
               <a href="feedback.php" class="flex items-center px-6 py-3 hover:bg-white/10 rounded transition">
                <i class="fa-solid fa-comment mr-3"></i> Feedback
            </a>
            <a href="Admin_logout.php" class="flex items-center px-6 py-3 hover:bg-red-600 transition mt-6">
                <i class="fa-solid fa-right-from-bracket mr-3"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8">

        <div class="bg-white rounded-xl shadow-lg p-6">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                <h1 class="text-3xl font-bold text-[#003366] mb-4 sm:mb-0">
                    Booking Management
                </h1>
                <!-- <a href="dashboard.php"
                   class="bg-[#003366] text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">
                    ← Dashboard
                </a> -->
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <thead class="bg-[#003366] text-white">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">User</th>
                            <th class="p-3">Room</th>
                            <th class="p-3">Check In</th>
                            <th class="p-3">Check Out</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="text-center hover:bg-gray-50 transition">
                            <td class="p-3 font-medium"><?= $row['id']; ?></td>
                            <td class="p-3 font-semibold"><?= htmlspecialchars($row['username']); ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['room_name']); ?></td>
                            <td class="p-3"><?= $row['check_in']; ?></td>
                            <td class="p-3"><?= $row['check_out']; ?></td>

                            <!-- STATUS -->
                            <td class="p-3">
                                <?php if ($row['booking_status'] == 'confirmed'): ?>
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold">
                                        Confirmed
                                    </span>
                                <?php elseif ($row['booking_status'] == 'cancelled'): ?>
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 font-semibold">
                                        Cancelled
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                                        Pending
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- ACTION -->
                            <td class="p-3 flex justify-center gap-2">
                                <?php if ($row['booking_status'] == 'pending'): ?>
                                    <a href="admin_booking.php?action=confirm&id=<?= $row['id']; ?>"
                                       class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">
                                        Confirm
                                    </a>
                                    <a href="admin_booking.php?action=cancel&id=<?= $row['id']; ?>"
                                       onclick="return confirm('Cancel this booking?')"
                                       class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                                        Cancel
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400">No Action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</div>

</body>
</html>
