<?php
session_start();
include("db.php");

// Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: adminLogin.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: users.php");
    exit();
}

// Fetch user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: users.php");
    exit();
}

// Update user
if (isset($_POST['update'])) {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $sex        = $_POST['sex'] ?? '';
    $username   = trim($_POST['username']);
    $phone      = trim($_POST['phone']);
    $email      = trim($_POST['email']);
    $user_type  = $_POST['user_type'] ?? 'user';

    if ($first_name && $last_name && $username && $user_type) {
        $stmt2 = $conn->prepare("UPDATE users SET first_name=?, last_name=?, sex=?, username=?, phone=?, email=?, user_type=? WHERE id=?");
        $stmt2->bind_param("sssssssi", $first_name, $last_name, $sex, $username, $phone, $email, $user_type, $id);
        $stmt2->execute();

        $_SESSION['success'] = "User updated successfully!";
        header("Location: edit_user.php?id=$id");
        exit();
    } else {
        $_SESSION['error'] = "Please fill in all required fields!";
        header("Location: edit_user.php?id=$id");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-4 text-[#003366]">Edit User</h2>

    <!-- SUCCESS ALERT -->
    <?php if (isset($_SESSION['success'])): ?>
        <div id="alert-success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= $_SESSION['success']; ?>
        </div>
        <script>
            // Redirect after 5 seconds
            setTimeout(function(){
                window.location.href = 'users.php';
            }, 5000);
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- ERROR ALERT -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" class="space-y-4">
        <div>
            <label class="block mb-1 font-semibold">First Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']); ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Last Name</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']); ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Sex</label>
            <select name="sex" class="w-full border px-3 py-2 rounded">
                <option value="Male" <?= $user['sex']=='Male'?'selected':'' ?>>Male</option>
                <option value="Female" <?= $user['sex']=='Female'?'selected':'' ?>>Female</option>
            </select>
        </div>
        <div>
            <label class="block mb-1 font-semibold">Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']); ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" class="w-full border px-3 py-2 rounded">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Role</label>
            <select name="user_type" class="w-full border px-3 py-2 rounded">
                <option value="user" <?= $user['user_type']=='user'?'selected':'' ?>>User</option>
                <option value="admin" <?= $user['user_type']=='admin'?'selected':'' ?>>Admin</option>
            </select>
        </div>

        <button type="submit" name="update" class="bg-[#003366] text-white px-4 py-2 rounded font-semibold">Update User</button>
    </form>
</div>

</body>
</html>
