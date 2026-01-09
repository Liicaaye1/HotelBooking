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
   DELETE USER (ADMIN ONLY)
================================ */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("SELECT user_type FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && $user['user_type'] !== 'admin') {
        $stmt2 = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
    }

    header("Location: users.php");
    exit();
}

/* ===============================
   UPDATE USER STATUS
================================ */
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$status = $_GET['status'] ?? null;

if ($id !== null && ($status === 'active' || $status === 'inactive')) {
    $stmt = $conn->prepare(
        "UPDATE users SET status=? WHERE id=? AND user_type!='admin'"
    );
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: users.php");
    exit();
}

/* ===============================
   SEARCH FUNCTIONALITY
================================ */
$search = $_GET['search'] ?? '';
$search_sql = '';
if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $search_sql = "WHERE first_name LIKE '%$search%' 
                    OR last_name LIKE '%$search%'
                    OR username LIKE '%$search%' 
                    OR email LIKE '%$search%'";
}

$result = $conn->query("
    SELECT id, first_name, last_name, sex, username,
           phone, email, profile_picture, user_type, status
    FROM users
    $search_sql
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manage Users</title>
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
            <a href="listRooms.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-hotel mr-3"></i> Manage Rooms
            </a>
            <a href="admin_booking.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-calendar-check mr-3"></i> Bookings
            </a>
            <a href="users.php" class="flex items-center px-6 py-3 bg-white/10">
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

    <!-- MAIN -->
    <main class="flex-1 p-8">

        <h2 class="text-3xl font-bold mb-4 text-[#003366]">Manage Users</h2>

        <!-- SEARCH BAR -->
        <form method="GET" class="mb-4">
            <div class="flex items-center max-w-md">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search by name, username or email..."
                    class="flex-1 px-4 py-2 border rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-r-md hover:bg-blue-600">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
            </div>
        </form>

        <div class="bg-white shadow rounded-xl overflow-x-auto">

            <table class="w-full text-center text-sm">
                <thead class="bg-[#003366] text-white">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Full Name</th>
                        <th>Sex</th>
                        <th>Username</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-gray-50">

                        <td><?= $row['id']; ?></td>

                        <!-- IMAGE -->
                        <td>
                            <img src="images/<?= $row['profile_picture'] ?: 'default.png'; ?>"
                                 class="w-10 h-10 rounded-full mx-auto">
                        </td>

                        <td class="font-semibold">
                            <?= htmlspecialchars($row['first_name']." ".$row['last_name']); ?>
                        </td>

                        <td><?= htmlspecialchars($row['sex']); ?></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td><?= htmlspecialchars($row['phone']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>

                        <td class="capitalize font-semibold"><?= $row['user_type']; ?></td>

                        <td>
                            <?php if ($row['status'] === 'active'): ?>
                                <a href="?id=<?= $row['id']; ?>&status=inactive"
                                   class="text-green-600 font-bold">Active</a>
                            <?php else: ?>
                                <a href="?id=<?= $row['id']; ?>&status=active"
                                   class="text-red-600 font-bold">Inactive</a>
                            <?php endif; ?>
                        </td>
                        <td>
                        <a href="edit_user.php?id=<?= $row['id']; ?>"
                        class="text-blue-600 hover:underline">Edit</a>
                        </td>


                        <td>
                            <?php if ($row['user_type'] !== 'admin'): ?>
                                <a href="?delete=<?= $row['id']; ?>"
                                   onclick="return confirm('Delete this user?')"
                                   class="text-red-600 hover:underline">Delete</a>
                            <?php else: ?>
                                ---
                            <?php endif; ?>
                        </td>

                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>

        </div>

    </main>
</div>
</body>
</html>
