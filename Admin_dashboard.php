<?php
session_start();
require_once("db.php");

// Protect page - only admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
   header("Location: adminLogin.php");
    exit();
}

$username = $_SESSION['username'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | CoastalView Hotel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>

<body class="bg-gray-100">

<!-- MAIN WRAPPER -->
<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#003366] text-white hidden md:block">
        <div class="p-6 text-center border-b border-white/20">
            <h1 class="text-2xl font-bold">CoastalView</h1>
            <p class="text-sm text-gray-300">Admin Panel</p>
        </div>

        <nav class="mt-6">
            <a href="Admin_dashboard.php" class="flex items-center px-6 py-3 bg-white/10">
                <i class="fa-solid fa-gauge mr-3"></i> Dashboard
            </a>
            <a href="add_room.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-bed mr-3"></i> Add Room
            </a>
            <a href="listRooms.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-hotel mr-3"></i> Manage Rooms
            </a>
            <a href="admin_booking.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-calendar-check mr-3"></i> Bookings
            </a>
            <a href="users.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-users mr-3"></i> Users
            </a>
             <a href="feedback.php" class="flex items-center px-6 py-3 hover:bg-white/10 rounded transition">
                <i class="fa-solid fa-comment mr-3"></i> Feedback
            </a>

            <a href="Admin_logout.php" class="flex items-center px-6 py-3 hover:bg-red-600 mt-6">
                <i class="fa-solid fa-right-from-bracket mr-3"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1">

        <!-- TOPBAR -->
        <div class="bg-white shadow p-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold">Dashboard</h2>
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-user text-gray-600"></i>
                <span class="font-semibold">
                    <?php echo $_SESSION['username']; ?>
                </span>
            </div>
        </div>

        <!-- DASHBOARD CONTENT -->
        <div class="p-6 grid md:grid-cols-4 gap-6">

            <!-- CARD -->
            <div class="bg-white shadow rounded-lg p-5 border-l-4 border-orange-500">
                <h3 class="text-gray-500">Total Rooms</h3>
                <p class="text-3xl font-bold">
                    <?php
                    $r = mysqli_query($conn,"SELECT * FROM rooms");
                    echo mysqli_num_rows($r);
                    ?>
                </p>
            </div>

            <div class="bg-white shadow rounded-lg p-5 border-l-4 border-blue-500">
                <h3 class="text-gray-500">Bookings</h3>
                <p class="text-3xl font-bold">
                    <?php
                    $b = mysqli_query($conn,"SELECT * FROM bookings");
                    echo mysqli_num_rows($b);
                    ?>
                </p>
            </div>

            <div class="bg-white shadow rounded-lg p-5 border-l-4 border-green-500">
                <h3 class="text-gray-500">Users</h3>
                <p class="text-3xl font-bold">
                    <?php
                    $u = mysqli_query($conn,"SELECT * FROM users");
                    echo mysqli_num_rows($u);
                    ?>
                </p>
            </div>

            <div class="bg-white shadow rounded-lg p-5 border-l-4 border-red-500">
                <h3 class="text-gray-500">Available Rooms</h3>
                <p class="text-3xl font-bold">
                    <?php
                    $a = mysqli_query($conn,
                    "SELECT * FROM rooms WHERE status='available'");
                    echo mysqli_num_rows($a);
                    ?>
                </p>
            </div>

        </div>

        <!-- WELCOME -->
        <div class="p-6">
            <div class="bg-white rounded shadow p-6">
                <h2 class="text-2xl font-semibold mb-2">
                    Welcome, <?php echo $_SESSION['username']; ?> 👋
                </h2>
                <p class="text-gray-600">
                    This is your hotel management dashboard.  
                    You can manage rooms, bookings, and users from here.
                </p>
            </div>
        </div>

    </main>
</div>

</body>
</html>
