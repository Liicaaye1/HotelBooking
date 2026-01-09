<?php
session_start();
require_once("../icluldes/db.php");

// Protect page - only admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: AdminLogin.php");
    exit();
}

$username = $_SESSION['username'];



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_name = trim($_POST['room_name']);
    $room_type = trim($_POST['room_type']);
    $price = floatval($_POST['price']);
    $status = ($_POST['status'] === 'booked') ? 'booked' : 'available';
    $description = trim($_POST['description']); // NEW

    // Image handling
    $image_name = 'default.png';
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] === 0) {
        $ext = pathinfo($_FILES['room_image']['name'], PATHINFO_EXTENSION);
        $image_name = 'room_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['room_image']['tmp_name'], 'images/' . $image_name);
    }

    // Insert into database with description
    $stmt = $conn->prepare("INSERT INTO rooms (room_name, room_type, price, STATUS, room_image, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsss", $room_name, $room_type, $price, $status, $image_name, $description);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Room added successfully!";
        header("Location: listRooms.php");
        exit();
    } else {
        $error = "Error adding room: " . $stmt->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Room | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <aside class="w-64 bg-[#003366] text-white hidden md:block">
        <div class="p-6 text-center border-b border-white/20">
            <h1 class="text-2xl font-bold">CoastalView</h1>
            <p class="text-sm text-gray-300">Admin Panel</p>
        </div>

        <nav class="mt-6">
            <a href="Admin_dashboard.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-gauge mr-3"></i> Dashboard
            </a>
            <a href="add_room.php" class="flex items-center px-6 py-3 bg-white/10">
                <i class="fa-solid fa-bed mr-3"></i> Add Room
            </a>
            <a href="listRooms.php" class="flex items-center px-6 py-3 hover:bg-white/10">
                <i class="fa-solid fa-hotel mr-3"></i> Manage Rooms
            </a>
            <a href="bookings.php" class="flex items-center px-6 py-3 hover:bg-white/10">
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
        <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg">

            <h2 class="text-2xl font-bold mb-6 text-[#003366]">Add New Room</h2>

            <!-- ERROR MESSAGE -->
            <?php if(isset($error)): ?>
                <div class="bg-red-500 text-white p-4 rounded mb-4 shadow">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="post" enctype="multipart/form-data" class="space-y-5">

                <!-- Room Name -->
                <div>
                    <label class="block mb-1 font-semibold">Room Name</label>
                    <input type="text" name="room_name" required
                           class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <!-- Room Type -->
                <div>
                    <label class="block mb-1 font-semibold">Room Type</label>
                    <input type="text" name="room_type" required
                           class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <!-- Price -->
                <div>
                    <label class="block mb-1 font-semibold">Price (USD)</label>
                    <input type="number" step="0.01" name="price" required
                           class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                
                <!-- Status -->
                <div>
                    <label class="block mb-1 font-semibold">Status</label>
                    <select name="status" class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="available">Available</option>
                        <option value="booked">Booked</option>
                    </select>
                </div>
                
                <!-- Description -->
                <div>
                    <label class="block mb-1 font-semibold">Description</label>
                    <textarea name="description" rows="4" required
                    class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Describe the room features, amenities, etc."></textarea>
                </div>

                <!-- Room Image -->
                <div>
                    <label class="block mb-1 font-semibold">Room Image</label>
                    <input type="file" name="room_image" accept="image/*"
                           class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <!-- Submit -->
                <div class="flex items-center">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition shadow">
                        ➕ Add Room
                    </button>
                    <a href="listRooms.php" class="ml-4 text-gray-600 hover:underline">Cancel</a>
                </div>

            </form>
        </div>
    </main>

</body>
</html>
