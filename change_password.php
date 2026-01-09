<?php
session_start();
include("db.php");

/* ========== SESSION CHECK ========== */
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'user') {
    echo "<script>
        alert('❌ Session-kaagu wuu dhacay. Fadlan login samee.');
        window.location.href='signIn.php';
    </script>";
    exit;
}

$user_id = $_SESSION['user_id'];

/* ========== FETCH USER ========== */
$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* ========== PASSWORD UPDATE ========== */
if (isset($_POST['change_password'])) {
    $old_password     = trim($_POST['old_password']);
    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Verify old password
    if (!password_verify($old_password, $user['password'])) {
        echo "<script>
            alert('❌ Old password-kaaga waa khalad.');
            window.location.href='change_password.php';
        </script>";
        exit;
    }

    // Check new password match
    if ($new_password !== $confirm_password) {
        echo "<script>
            alert('❌ New password iyo confirm password ma iswaafaqayaan.');
            window.location.href='change_password.php';
        </script>";
        exit;
    }

    // Hash new password and update
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $hashed_password, $user_id);

    if ($stmt->execute()) {
        echo "<script>
            alert('✅ Password-kaaga waa la badalay guul!');
            window.location.href='profile.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('❌ Waxbaa qaldamay, isku day mar kale.');
            window.location.href='change_password.php';
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password | Hotel Booking</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white w-full max-w-md p-8 rounded-xl shadow">

<h2 class="text-2xl font-bold text-[#e18a00] mb-6 text-center">Change Password</h2>

<form method="POST" class="space-y-5">

    <div>
        <label class="block font-semibold mb-1">Old Password</label>
        <input type="password" name="old_password" required
               class="w-full border px-4 py-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">New Password</label>
        <input type="password" name="new_password" required
               class="w-full border px-4 py-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Confirm New Password</label>
        <input type="password" name="confirm_password" required
               class="w-full border px-4 py-2 rounded">
    </div>

    <div class="flex gap-4 justify-end">
        <a href="profile.php"
           class="px-5 py-2 border rounded hover:bg-gray-100">
           Cancel
        </a>

        <button type="submit" name="change_password"
                class="px-6 py-2 bg-[#e18a00] text-white rounded hover:bg-[#FF7235]">
            Change Password
        </button>
    </div>

</form>

</div>
</body>
</html>
