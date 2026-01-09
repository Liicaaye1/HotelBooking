<?php
session_start();
require_once("db.php");

// Protect page - only admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: AdminLogin.php");
    exit();
}

$username = $_SESSION['username'];


/* DELETE ROOM */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['success'] = "Room deleted successfully!";
    header("Location: listRooms.php");
    exit();
}

/* TOGGLE ROOM STATUS */
if (isset($_GET['id'], $_GET['status'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['status'] === 'available') ? 'available' : 'booked';
    $stmt = $conn->prepare("UPDATE rooms SET STATUS=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    $_SESSION['success'] = "Room status updated!";
    header("Location: listRooms.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manage Rooms</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#003366] text-white hidden md:block">
        <div class="p-6 text-center border-b border-white/20">
            <h1 class="text-2xl font-bold">CoastalView</h1>
            <p class="text-sm text-gray-300">Admin Panel</p>
        </div>

        <nav class="mt-6">
            <a href="Admin_dashboard.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-gauge mr-3"></i> Dashboard
            </a>
            <a href="add_room.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-bed mr-3"></i> Add Room
            </a>
            <a href="listRooms.php" class="flex items-center px-6 py-3 bg-white/10">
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

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8">

        <!-- SUCCESS ALERT -->
        <?php if(isset($_SESSION['success'])): ?>
            <div id="success-alert" class="bg-green-500 text-white px-6 py-4 rounded-lg mb-6 shadow-lg flex items-center justify-between">
                <span><?= $_SESSION['success']; unset($_SESSION['success']); ?></span>
                <button onclick="this.parentElement.style.display='none'" class="font-bold">&times;</button>
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('success-alert');
                    if(alert) alert.style.display = 'none';
                }, 5000);
            </script>
        <?php endif; ?>

        <h2 class="text-3xl font-bold mb-6 text-[#003366]">Manage Rooms</h2>

        <!-- <div class="mb-4">
            <a href="add_rooms.php" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">➕ Add Room</a>
        </div> -->

        <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
            <table class="w-full text-center text-sm">
                <thead class="bg-[#003366] text-white">
                    <tr>
                        <th class="py-3">ID</th>
                        <th>Image</th>
                        <th>Room Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Description</th>
                        <th>Action</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
                while ($row = $result->fetch_assoc()):
                ?>
                    <tr class="border-b hover:bg-gray-50 transition-colors">
                        <td class="py-2"><?= $row['id']; ?></td>
                        <td class="py-2">
                            <img src="images/<?= $row['room_image'] ?: 'default.png'; ?>" class="w-16 h-16 rounded mx-auto object-cover">
                        </td>
                        <td class="font-semibold py-2"><?= htmlspecialchars($row['room_name']); ?></td>
                        <td class="py-2"><?= htmlspecialchars($row['room_type']); ?></td>
                        <td class="py-2">$<?= number_format($row['price'],2); ?></td>
                        <td class="py-2">
                            <?php if($row['STATUS'] === 'available'): ?>
                                <a href="?id=<?= $row['id']; ?>&status=booked" class="text-green-600 font-bold hover:underline">Available</a>
                                <?php else: ?>
                                    <a href="?id=<?= $row['id']; ?>&status=available" class="text-red-600 font-bold hover:underline">Booked</a>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2"><?= htmlspecialchars($row['description'],2); ?></td>
                         </td>
                 <td>
                       <!-- EDIT ICON -->
                    <a href="edit_room.php?id=<?= $row['id']; ?>" title="Edit Room"
                    class="text-blue-600 hover:text-blue-800 transition text-lg">
                    <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    </td>
                    <!-- DELETE ICON -->
                    <td>
                    <a href="?delete=<?= $row['id']; ?>" title="Delete Room"
                    onclick="return confirm('Delete this room?')"
                    class="text-red-600 hover:text-red-800 transition text-lg">
                    <i class="fa-solid fa-trash"></i>
                    </a>

                    </tr>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>
