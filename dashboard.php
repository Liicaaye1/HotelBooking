<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'user') {
    header("Location: SignIn.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch user info */
$stmt = $conn->prepare("SELECT first_name, last_name, sex, username, phone, email, profile_picture FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* Available rooms */
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM rooms WHERE STATUS='available'");
$stmt->execute();
$availableRooms = $stmt->get_result()->fetch_assoc()['total'];

/* My total bookings */
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bookings WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$myBookings = $stmt->get_result()->fetch_assoc()['total'];

/* My pending bookings */
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bookings WHERE user_id=? AND booking_status='pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pendingBookings = $stmt->get_result()->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard | Hotel Booking</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

<!-- ================= SIDEBAR ================= -->
<aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-[#e18a00] text-white flex flex-col shadow-xl transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
  <!-- Logo -->
  <div class="p-6 text-center border-b border-white/30">
    <h1 class="text-2xl font-bold">Hotel<span class="text-[#FFB947]">Booking</span></h1>
    <p class="text-sm opacity-90 mt-1">User Dashboard</p>
  </div>

  <!-- Menu -->
  <nav class="flex-1 p-4 space-y-2 text-lg">
    <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition font-semibold"><i class="fas fa-home"></i> Dashboard</a>
    <a href="rooms.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition font-semibold"><i class="fas fa-bed"></i> Book Room</a>
    <a href="my_bookings.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition font-semibold"><i class="fas fa-calendar-check"></i> My Bookings</a>
    <a href="profile.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition font-semibold"><i class="fas fa-user"></i> Profile</a>
  </nav>

  <!-- Logout -->
  <div class="p-4">
    <a href="logout.php" class="flex items-center justify-center gap-3 px-4 py-3 rounded bg-red-500 hover:bg-red-600 transition font-semibold"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<!-- Mobile Toggle Button -->
<div class="md:hidden fixed top-4 left-4 z-50">
  <button id="menu-btn" class="text-white bg-[#e18a00] p-2 rounded shadow hover:bg-[#FFB947] transition">
    <i class="fas fa-bars fa-lg"></i>
  </button>
</div>

<!-- ================= MAIN ================= -->
<main class="flex-1 flex flex-col md:ml-64 transition-all duration-300">

  <!-- Top Header -->
  <header class="bg-white shadow px-8 py-4 flex justify-between items-center sticky top-0 z-20">
    <h2 class="text-2xl font-bold text-gray-700">Dashboard Overview</h2>

    <!-- User Info -->
    <div class="flex items-center gap-3">
      <img src="images/<?= $user['profile_picture'] ?? 'default.png' ?>" class="w-10 h-10 rounded-full object-cover border-2 border-gray-300">
      <div class="flex flex-col">
        <span class="text-gray-700 font-semibold"><?= htmlspecialchars($user['username']) ?></span>
        <span class="text-xs text-green-600 font-medium">● Active</span>
      </div>
    </div>
  </header>

  <section class="p-4 md:p-8 space-y-8">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition flex items-center gap-4">
        <i class="fas fa-bed text-4xl text-[#e18a00]"></i>
        <div>
          <p class="text-gray-500 text-sm sm:text-base">Available Rooms</p>
          <h3 class="text-xl sm:text-2xl font-bold"><?= $availableRooms ?></h3>
        </div>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition flex items-center gap-4">
        <i class="fas fa-calendar-check text-4xl text-green-500"></i>
        <div>
          <p class="text-gray-500 text-sm sm:text-base">My Bookings</p>
          <h3 class="text-xl sm:text-2xl font-bold"><?= $myBookings ?></h3>
        </div>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition flex items-center gap-4">
        <i class="fas fa-clock text-4xl text-blue-500"></i>
        <div>
          <p class="text-gray-500 text-sm sm:text-base">Pending Bookings</p>
          <h3 class="text-xl sm:text-2xl font-bold"><?= $pendingBookings ?></h3>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition">
        <h3 class="text-lg sm:text-xl font-bold text-[#e18a00] mb-2">Book a Room</h3>
        <p class="text-gray-600 text-sm sm:text-base mb-4">Browse available rooms and make a reservation.</p>
        <a href="rooms.php" class="inline-block bg-[#e18a00] text-white px-5 py-2 rounded hover:bg-[#FF7235] text-sm sm:text-base">Book Now</a>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition">
        <h3 class="text-lg sm:text-xl font-bold text-[#e18a00] mb-2">My Bookings</h3>
        <p class="text-gray-600 text-sm sm:text-base mb-4">Check your booking history and status.</p>
        <a href="my_bookings.php" class="inline-block bg-[#e18a00] text-white px-5 py-2 rounded hover:bg-[#FF7235] text-sm sm:text-base">View</a>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition">
        <h3 class="text-lg sm:text-xl font-bold text-[#e18a00] mb-2">Profile</h3>
        <p class="text-gray-600 text-sm sm:text-base mb-4">Update your personal information.</p>
        <a href="profile.php" class="inline-block bg-[#e18a00] text-white px-5 py-2 rounded hover:bg-[#FF7235] text-sm sm:text-base">Edit Profile</a>
      </div>
    </div>

  </section>

</main>

<script>
  const menuBtn = document.getElementById('menu-btn');
  const sidebar = document.getElementById('sidebar');
  menuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });
</script>

</body>
</html>
