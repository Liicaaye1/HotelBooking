<?php
session_start();
require_once("db.php");

$message = "";

/* ===============================
   AUTO LOGIN USING SECURE TOKEN
================================ */
if (!isset($_SESSION['user_type']) && isset($_COOKIE['admin_token'])) {
    $token = $_COOKIE['admin_token'];

    $stmt = $conn->prepare("SELECT username FROM admin_tokens WHERE token=? AND expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_type'] = 'admin';
        header("Location: Admin_dashboard.php");
        exit();
    } else {
        // Invalid token, remove cookie
        setcookie("admin_token", "", time() - 3600, "/", "", false, true);
    }
}

/* ===============================
   LOGIN PROCESS
================================ */
if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = "Fadlan buuxi meelaha bannaan!";
    } else {
        $stmt = $conn->prepare("SELECT username, password, user_type FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($user['user_type'] === 'admin' && password_verify($password, $user['password'])) {
                
                // Set session
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_type'] = 'admin';

                // REMEMBER ME SECURELY
                if (isset($_POST['rememberme'])) {
                    $token = bin2hex(random_bytes(16));
                    $expires = date("Y-m-d H:i:s", time() + 60*60*24*30);

                    $stmt2 = $conn->prepare("INSERT INTO admin_tokens (username, token, expires) VALUES (?, ?, ?)");
                    $stmt2->bind_param("sss", $user['username'], $token, $expires);
                    $stmt2->execute();

                    setcookie("admin_token", $token, time() + 60*60*24*30, "/", "", false, true);
                }

                header("Location: Admin_dashboard.php");
                exit();

            } else {
                $message = "Username ama password waa khalad!";
            }
        } else {
            $message = "Username ama password waa khalad!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white shadow-2xl rounded-xl w-full max-w-md p-8">
    <h1 class="text-3xl font-bold text-[#003366] text-center mb-6">Admin Login</h1>

    <?php if($message != ""): ?>
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-center">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Username</label>
            <input type="text" name="username" required
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="rememberme" id="rememberme" class="accent-blue-500">
            <label for="rememberme" class="text-gray-700 font-medium">Remember me</label>
        </div>

        <button type="submit" name="submit"
                class="w-full bg-[#003366] hover:bg-[#FF7235] text-white py-2 rounded font-bold transition">
            Login
        </button>
    </form>
</div>

</body>
</html>
