<?php
session_start();
include("db.php");

/* AUTO LOGIN */
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {

    $token = $_COOKIE['remember_token'];

    $stmt = $conn->prepare("
        SELECT u.id, u.username, u.user_type, u.profile_picture
        FROM user_tokens t
        JOIN users u ON u.id = t.user_id
        WHERE t.token=? AND t.expires_at > NOW()
    ");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['profile_picture'] = $user['profile_picture'];

        header("Location: home.php");
        exit;
    }
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $remember = isset($_POST['remember']);

    /* ================= CHECK INACTIVE USER ================= */
    $checkStmt = $conn->prepare("
        SELECT id 
        FROM users 
        WHERE username=? AND status='inactive'
    ");
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows === 1) {
         $error ="Account-kaagu waa INACTIVE. Fadlan la xiriir Admin.";
    }
    else {

        /* ================= ORIGINAL CODE (SIDA UU YAHAY) ================= */
        $stmt = $conn->prepare("
            SELECT id, username, password, user_type, profile_picture
            FROM users
            WHERE username=? AND status='active'
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                if ($user['user_type'] !== 'user') {
                    $error = "Access denied: Kaliya users-ka caadiga ah ayaa gali kara.";
                } else {

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['user_type'] = $user['user_type'];
                    $_SESSION['profile_picture'] = $user['profile_picture'];

                    if ($remember) {
                        $token = bin2hex(random_bytes(32));
                        $expires = date("Y-m-d H:i:s", time() + (86400 * 30));

                        $stmt2 = $conn->prepare("
                            INSERT INTO user_tokens (user_id, token, expires_at)
                            VALUES (?, ?, ?)
                        ");
                        $stmt2->bind_param("iss", $user['id'], $token, $expires);
                        $stmt2->execute();

                        setcookie(
                            "remember_token",
                            $token,
                            time() + (86400 * 30),
                            "/",
                            "",
                            false,
                            true
                        );
                    }

                    header("Location: home.php");
                    exit;
                }

            } else {
                $error = "Password waa khalad.";
            }

        } else {
            $error = "Username ama password waa qalad.";
        }
    }

}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white p-8 rounded-xl shadow w-[400px]">
    <h2 class="text-2xl font-bold text-center text-[#e18a00] mb-4">Login</h2>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-2 rounded mb-3 text-center">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <input type="text" name="username" placeholder="Username" required
               class="w-full border px-3 py-2 rounded">

        <input type="password" name="password" placeholder="Password" required
               class="w-full border px-3 py-2 rounded">

        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember">
            <label>Remember Me</label>
        </div>

        <button name="login"
            class="w-full bg-[#e18a00] text-white py-2 rounded">
            Login
        </button>
    </form>
</div>

</body>
</html>
