<?php
session_start();
include("db.php");

/* ===============================
   LOGIN CHECK
================================ */
if (!isset($_SESSION['user_id'])) {
    header("Location: SignIn.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ===============================
   FETCH LOGGED-IN USER INFO
================================ */
$user_stmt = $conn->prepare("SELECT username, profile_picture FROM users WHERE id=?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();
$user_stmt->close();

/* ===============================
   FETCH USER BOOKINGS
================================ */
$stmt = $conn->prepare("
    SELECT 
        b.id,
        b.check_in,
        b.check_out,
        b.nights,
        b.total_price,
        b.booking_status,
        b.created_at,
        r.room_name,
        r.room_type
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body class="bg-gray-100 min-h-screen flex font-sans">

<!-- ================= SIDEBAR ================= -->
<aside class="w-64 bg-[#e18a00] text-white flex flex-col shadow-xl">

  <!-- Logo -->
  <div class="p-6 text-center border-b border-white/30">
    <h1 class="text-2xl font-bold">
      Hotel<span class="text-[#FFB947]">Booking</span>
    </h1>
    <p class="text-sm opacity-90 mt-1">User Panel</p>
  </div>

  <!-- Menu -->
  <nav class="flex-1 p-4 space-y-2 text-lg">
    <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="rooms.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition">
      <i class="fas fa-bed"></i> Book Room
    </a>
    <a href="my_bookings.php" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-white hover:text-[#e18a00] transition bg-white text-[#e18a00]">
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

<!-- ================= CONTENT ================= -->
<main class="flex-1 flex flex-col">

  <!-- Top Bar -->
  <header class="bg-white shadow px-8 py-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-700">My Bookings</h2>

    <!-- User Info in Header -->
    <div class="flex items-center gap-3">
      <!-- Profile Picture -->
      <img src="images/<?= htmlspecialchars($user['profile_picture'] ?? 'default.png') ?>" 
           class="w-10 h-10 rounded-full object-cover border-2 border-gray-300">

      <!-- Username + Status -->
      <div class="flex flex-col">
        <span class="text-gray-700 font-semibold"><?= htmlspecialchars($user['username']) ?></span>
        <span class="text-xs text-green-600 font-medium">● Active</span>
      </div>
    </div>
  </header>

  <!-- Main Section -->
  <section class="p-8 flex-1 overflow-auto">

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

      <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[800px]">
          <thead class="bg-[#e18a00] text-white text-left">
            <tr>
              <th class="p-4">#</th>
              <th class="p-4">Room</th>
              <th class="p-4">Type</th>
              <th class="p-4">Check In</th>
              <th class="p-4">Check Out</th>
              <th class="p-4">Nights</th>
              <th class="p-4">Total</th>
              <th class="p-4">Status</th>
              <th class="p-4">Date</th>
            </tr>
          </thead>

          <tbody class="divide-y">
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="hover:bg-gray-50 transition">
              <td class="p-4 font-semibold"><?= $row['id']; ?></td>
              <td class="p-4 font-medium"><?= htmlspecialchars($row['room_name']); ?></td>
              <td class="p-4"><?= htmlspecialchars($row['room_type']); ?></td>
              <td class="p-4"><?= $row['check_in']; ?></td>
              <td class="p-4"><?= $row['check_out']; ?></td>
              <td class="p-4"><?= $row['nights']; ?></td>
              <td class="p-4 font-bold text-green-600">
                $<?= number_format($row['total_price'],2); ?>
              </td>

              <!-- STATUS BADGES -->
              <td class="p-4">
                <?php if ($row['booking_status'] == 'pending'): ?>
                  <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 font-semibold text-xs">Pending</span>
                <?php elseif ($row['booking_status'] == 'confirmed'): ?>
                  <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold text-xs">Confirmed</span>
                <?php else: ?>
                  <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 font-semibold text-xs">Cancelled</span>
                <?php endif; ?>
              </td>

              <td class="p-4 text-gray-500">
                <?= date("d M Y", strtotime($row['created_at'])); ?>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="p-10 text-center text-gray-500 text-lg">
                😔 You have no bookings yet
              </td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>

  </section>

</main>

</body>
</html>
