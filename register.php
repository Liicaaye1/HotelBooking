<?php
include("db.php");

$message = "";

if (isset($_POST['register'])) {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $sex        = $_POST['sex'];
    $username   = $_POST['username'];
    $phone      = $_POST['phone'];
    $email      = $_POST['email'];
    $user_type = "user";

    // Password hash
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Profile picture upload
    $image_name = $_FILES['profile_picture']['name'];
    $tmp_name   = $_FILES['profile_picture']['tmp_name'];
    $folder     = "images/" . $image_name;

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        $message = "Username already exists! Choose another.";
    } else {
        if(move_uploaded_file($tmp_name, $folder)) {

            $stmt = $conn->prepare("INSERT INTO users 
                (first_name, last_name, sex, username, password, phone, email, profile_picture, user_type, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $status = "active";

            $stmt->bind_param("ssssssssss", $first_name, $last_name, $sex, $username, $password, $phone, $email, $image_name, $user_type, $status);

            if($stmt->execute()){
                $message = "Registration successful!";
            } else {
                $message = "Error: " . $stmt->error;
            }

        } else {
            $message = "Image upload failed!";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold text-center mb-4">User Registration</h2>

    <?php if($message != "") { ?>
        <p class="text-center text-green-600 mb-3">
            <?php echo $message; ?>
        </p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="first_name" placeholder="First Name"
        class="w-full p-2 border mb-3" required>

        <input type="text" name="last_name" placeholder="Last Name"
        class="w-full p-2 border mb-3" required>

        <select name="sex" class="w-full p-2 border mb-3" required>
            <option value="">Select Sex</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <input type="text" name="username" placeholder="Username"
        class="w-full p-2 border mb-3" required>

        <input type="password" name="password" placeholder="Password"
        class="w-full p-2 border mb-3" required>

        <input type="text" name="phone" placeholder="Phone"
        class="w-full p-2 border mb-3">

        <input type="email" name="email" placeholder="Email"
        class="w-full p-2 border mb-3">

        

        <input type="file" name="profile_picture"
        class="w-full p-2 border mb-3" required>

        <button name="register"
        class="w-full bg-orange-500 text-white p-2 rounded hover:bg-[#003366]">
            Register
        </button>

        <p class="text-center mt-4">
            Already have an account?
            <a href="SignIn.php" class="text-blue-600">Login</a>
        </p>

    </form>
</div>

</body>
</html>
