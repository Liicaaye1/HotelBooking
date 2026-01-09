<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'user') {
    header("Location: signIn.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch full user info */
$stmt = $conn->prepare("
    SELECT first_name, last_name, sex, username, phone, email, profile_picture 
    FROM users 
    WHERE id=?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard | Hotel Booking</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body class="bg-gray-100 flex min-h-screen">

<!-- ================= SIDEBAR ================= -->
<aside class="w-64 bg-[#e18a00] text-white flex flex-col shadow-xl">

  <!-- Logo -->
  <div class="p-6 text-center border-b border-white/30">
    <h1 class="text-2xl font-bold">
      Hotel<span class="text-[#FFB947]">Booking</span>
    </h1>
    <p class="text-sm opacity-90 mt-1">User Panel</p>
  </div>

  <!-- </div> -->

  <!-- Menu -->
  <nav class="flex-1 p-4 space-y-2 text-lg">
    <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transitiond">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="rooms.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition">
      <i class="fas fa-bed"></i> Book Room
    </a>
    <a href="my_bookings.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition">
      <i class="fas fa-calendar-check"></i> My Bookings
    </a>
    <a href="profile.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition">
      <i class="fas fa-user"></i> Profile
    </a>
  </nav>

  <!-- Logout -->
  <div class="p-4">
    <a href="logout.php" class="flex items-center justify-center gap-3 px-4 py-3 rounded bg-red-500 hover:bg-red-600 transition">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</aside>

<!-- ================= MAIN ================= -->
<main class="flex-1 flex flex-col">

  <!-- Top Bar -->
  <header class="bg-white shadow px-8 py-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-700">Profile</h2>

    <!-- User Info in Header -->
    <div class="flex items-center gap-3">
      <!-- Profile Picture -->
      <img src="images/<?= $user['profile_picture'] ?? 'default.png' ?>" 
           class="w-10 h-10 rounded-full object-cover border-2 border-gray-300">

      <!-- Username + Status -->
      <div class="flex flex-col">
        <span class="text-gray-700 font-semibold"><?= htmlspecialchars($user['username']) ?></span>
        <span class="text-xs text-green-600 font-medium">● Active</span>
      </div>
    </div>
  </header>

 <!-- Content -->
<section class="p-8">

  <!-- Profile Header Card -->
  <div class="bg-white p-6 rounded-xl shadow mb-10 flex flex-col md:flex-row items-center gap-6">
    <!-- Profile Picture -->
    <img src="images/<?= $user['profile_picture'] ?? 'default.png' ?>" 
         class="w-32 h-32 rounded-full border-4 border-[#e18a00] object-cover">

    <!-- User Info -->
    <div class="flex-1">
      <h2 class="text-2xl font-bold text-gray-700 mb-2">
        <?= htmlspecialchars($user['first_name'] . " " . $user['last_name']) ?>
      </h2>
      <p class="text-gray-600 mb-1"><b>Username:</b> <?= htmlspecialchars($user['username']) ?></p>
      <p class="text-gray-600 mb-1"><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
      <p class="text-gray-600 mb-1"><b>Phone:</b> <?= htmlspecialchars($user['phone']) ?></p>
      <p class="text-gray-600 mb-1">
        <b>Gender:</b>
        <span class="px-3 py-1 rounded-full text-sm <?= $user['sex']=='Male' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' ?>">
          <?= htmlspecialchars($user['sex']) ?>
        </span>
      </p>

      <!-- Status Badge -->
      <span class="inline-block mt-3 px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full font-medium">
        ● Active
      </span>
    </div>
  </div>

  <!-- Quick Actions Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-xl font-bold text-[#e18a00] mb-2">Edit Profile</h3>
      <p class="text-gray-600 mb-4">
        Update your personal information and profile picture.
      </p>
      <a href="edit_profile.php"
         class="inline-block bg-[#e18a00] text-white px-5 py-2 rounded hover:bg-[#FF7235]">
        Edit Now
      </a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-xl font-bold text-[#e18a00] mb-2">Change Password</h3>
      <p class="text-gray-600 mb-4">
        Secure your account by updating your password regularly.
      </p>
      <a href="change_password.php"
         class="inline-block bg-[#e18a00] text-white px-5 py-2 rounded hover:bg-[#FF7235]">
        Change Password
      </a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-xl font-bold text-[#e18a00] mb-2">My Bookings</h3>
      <p class="text-gray-600 mb-4">
        Check your booking history and upcoming reservations.
      </p>
      <a href="my_bookings.php"
         class="inline-block bg-[#e18a00] text-white px-5 py-2 rounded hover:bg-[#FF7235]">
        View Bookings
      </a>
    </div>

  </div>

</section>


</main>

</body>
</html>
