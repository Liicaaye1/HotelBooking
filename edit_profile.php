<?php
session_start();
include("db.php");

/* ================= SESSION CHECK ================= */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    echo "<script>
        alert('Session-kaagu wuu dhacay. Fadlan mar kale login samee.');
        window.location.href='signIn.php';
    </script>";
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH USER ================= */
$stmt = $conn->prepare("
    SELECT first_name, last_name, sex, username, phone, email, profile_picture 
    FROM users WHERE id=?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* ================= UPDATE PROFILE ================= */
if (isset($_POST['update_profile'])) {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $phone      = trim($_POST['phone']);
    $sex        = $_POST['sex'];

    /* IMAGE UPLOAD */
    $profile_picture = $user['profile_picture'];

    if (!empty($_FILES['profile_picture']['name'])) {
        $img_name = time() . "_" . $_FILES['profile_picture']['name'];
        $tmp_name = $_FILES['profile_picture']['tmp_name'];
        $path = "images/" . $img_name;

        if (move_uploaded_file($tmp_name, $path)) {
            $profile_picture = $img_name;
        } else {
            echo "<script>alert('❌ Sawirka lama upload gareyn');</script>";
        }
    }

    $stmt = $conn->prepare("
        UPDATE users 
        SET first_name=?, last_name=?, phone=?, sex=?, profile_picture=? 
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssssi",
        $first_name,
        $last_name,
        $phone,
        $sex,
        $profile_picture,
        $user_id
    );

    if ($stmt->execute()) {
        echo "<script>
            alert('✅ Profile-kaaga si guul leh ayaa loo cusbooneysiiyay');
            window.location.href='profile.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('❌ Update ma guuleysan, fadlan mar kale isku day');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white w-full max-w-2xl p-8 rounded-xl shadow">

<h2 class="text-2xl font-bold text-[#e18a00] mb-6 text-center">
Edit Profile
</h2>

<form method="POST" enctype="multipart/form-data" class="space-y-5">

<!-- Profile Image -->
<div class="flex flex-col items-center gap-3">
    <img src="images/<?= !empty($user['profile_picture']) ? $user['profile_picture'] : 'default.png' ?>"
         class="w-28 h-28 rounded-full border-4 border-[#e18a00] object-cover">

    <input type="file" name="profile_picture"
           class="text-sm text-gray-600">
</div>

<!-- First Name -->
<div>
<label class="block font-semibold mb-1">First Name</label>
<input type="text" name="first_name" required
       value="<?= htmlspecialchars($user['first_name']) ?>"
       class="w-full border px-4 py-2 rounded">
</div>

<!-- Last Name -->
<div>
<label class="block font-semibold mb-1">Last Name</label>
<input type="text" name="last_name" required
       value="<?= htmlspecialchars($user['last_name']) ?>"
       class="w-full border px-4 py-2 rounded">
</div>

<!-- Phone -->
<div>
<label class="block font-semibold mb-1">Phone</label>
<input type="text" name="phone" required
       value="<?= htmlspecialchars($user['phone']) ?>"
       class="w-full border px-4 py-2 rounded">
</div>

<!-- Gender -->
<div>
<label class="block font-semibold mb-1">Gender</label>
<select name="sex" class="w-full border px-4 py-2 rounded">
    <option value="Male" <?= $user['sex']=='Male'?'selected':'' ?>>Male</option>
    <option value="Female" <?= $user['sex']=='Female'?'selected':'' ?>>Female</option>
</select>
</div>

<!-- Buttons -->
<div class="flex gap-4 justify-end">
    <a href="profile.php"
       class="px-5 py-2 border rounded hover:bg-gray-100">
       Cancel
    </a>

    <button type="submit" name="update_profile"
            class="px-6 py-2 bg-[#e18a00] text-white rounded hover:bg-[#FF7235]">
        Save Changes
    </button>
</div>

</form>
</div>

</body>
</html>
