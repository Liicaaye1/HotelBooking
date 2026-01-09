<?php
session_start();
require_once("db.php");

/* ===============================
   ADMIN PROTECTION
================================ */
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: AdminLogin.php");
    exit();
}

/* ===============================
   ROOM ID CHECK
================================ */
if (!isset($_GET['id'])) {
    header("Location: listRooms.php");
    exit();
}

$room_id = intval($_GET['id']);

/* ===============================
   FETCH ROOM DATA
================================ */
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id=?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    header("Location: listRooms.php");
    exit();
}

/* ===============================
   UPDATE LOGIC
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $room_name   = trim($_POST['room_name']);
    $room_type   = trim($_POST['room_type']);
    $price       = floatval($_POST['price']);
    $status      = ($_POST['status'] === 'booked') ? 'booked' : 'available';
    $description = trim($_POST['description']);

    // Image handling
    $image_name = $room['room_image']; // default = old image

    if (!empty($_FILES['room_image']['name'])) {
        $ext = pathinfo($_FILES['room_image']['name'], PATHINFO_EXTENSION);
        $image_name = 'room_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['room_image']['tmp_name'], 'images/' . $image_name);
    }

    // UPDATE QUERY
    $stmt = $conn->prepare("
        UPDATE rooms 
        SET room_name=?, room_type=?, price=?, STATUS=?, room_image=?, description=? 
        WHERE id=?
    ");
    $stmt->bind_param(
        "ssdsssi",
        $room_name,
        $room_type,
        $price,
        $status,
        $image_name,
        $description,
        $room_id
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Room updated successfully!";
        header("Location: listRooms.php");
        exit();
    } else {
        $error = "Error updating room!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Room | Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
</head>

<body class="bg-gray-100 min-h-screen flex">



<!-- MAIN -->
<main class="flex-1 p-8">
<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg">

<h2 class="text-2xl font-bold mb-6 text-[#003366]">Edit Room</h2>

<?php if(isset($error)): ?>
<div class="bg-red-500 text-white p-4 rounded mb-4">
    <?= $error ?>
</div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="space-y-5">

    <div>
        <label class="block font-semibold mb-1">Room Name</label>
        <input type="text" name="room_name" required
               value="<?= htmlspecialchars($room['room_name']); ?>"
               class="w-full border p-3 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Room Type</label>
        <input type="text" name="room_type" required
               value="<?= htmlspecialchars($room['room_type']); ?>"
               class="w-full border p-3 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Price</label>
        <input type="number" step="0.01" name="price" required
               value="<?= $room['price']; ?>"
               class="w-full border p-3 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border p-3 rounded">
            <option value="available" <?= $room['STATUS']=='available'?'selected':'' ?>>Available</option>
            <option value="booked" <?= $room['STATUS']=='booked'?'selected':'' ?>>Booked</option>
        </select>
    </div>

    <div>
        <label class="block font-semibold mb-1">Description</label>
        <textarea name="description" rows="4" required
        class="w-full border p-3 rounded"><?= htmlspecialchars($room['description']); ?></textarea>
    </div>

    <div>
        <label class="block font-semibold mb-1">Room Image</label>
        <input type="file" name="room_image" class="w-full border p-2 rounded">
        <p class="text-sm text-gray-500 mt-1">Current Image:</p>
        <img src="images/<?= $room['room_image']; ?>" class="w-32 mt-2 rounded">
    </div>

    <div class="flex items-center">
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            💾 Update Room
        </button>
        <a href="listRooms.php" class="ml-4 text-gray-600 hover:underline">Cancel</a>
    </div>

</form>
</div>
</main>

</body>
</html>
