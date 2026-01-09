<?php
session_start();
require_once("db.php");

// Protect page - only admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: AdminLogin.php");
    exit();
}

$username = $_SESSION['username'];

// ================= DELETE FEEDBACK =================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM feedback WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: feedback.php");
    exit();
}

// ================= FETCH FEEDBACK =================
$stmt = $conn->prepare("SELECT * FROM feedback ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Feedback Management</title>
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
            <a href="admin_bookings.php" class="flex items-center px-6 py-3 hover:bg-white/10 transition">
                <i class="fa-solid fa-calendar-check mr-3"></i> Bookings
            </a>
            <a href="users.php" class="flex items-center px-6 py-3 hover:bg-white/10 transition">
                <i class="fa-solid fa-users mr-3"></i> Users
            </a>
            <a href="feedback.php" class="flex items-center px-6 py-3 bg-white/10 transition rounded">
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
                <h1 class="text-3xl font-bold text-[#003366] mb-4 sm:mb-0">Feedback</h1>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <thead class="bg-[#003366] text-white">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Fullname</th>
                            <th class="p-3">Phone</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Subject</th>
                            <th class="p-3 text-center">Description</th>
                            <th class="p-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="p-3"><?= $row['id'] ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['fullname']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['phone']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['email']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['subject']) ?></td>
                                <td class="p-3 text-center"><?= htmlspecialchars($row['description']) ?></td>
                                <td class="p-3 text-center">
                                    <a href="feedback.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')"
                                       class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if($result->num_rows === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center p-3 text-gray-500">No feedback yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</div>

</body>
</html>
