<?php
include("db.php");
session_start();

$feedback_message = "";

/* ===============================
   HANDLE FEEDBACK FORM SUBMISSION
================================ */
if (isset($_POST['submit_feedback'])) {
    $fullname    = trim($_POST['fullname']);
    $phone       = trim($_POST['phone']);
    $email       = trim($_POST['email']);
    $subject     = trim($_POST['subject']);
    $description = trim($_POST['description']);

    if ($fullname && $phone && $email && $subject && $description) {
        $stmt = $conn->prepare("INSERT INTO feedback (fullname, phone, email, subject, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $phone, $email, $subject, $description);

        if ($stmt->execute()) {
            $feedback_message = "Thank you! Your feedback has been submitted.";
        } else {
            $feedback_message = "Sorry, something went wrong. Please try again.";
        }
    } else {
        $feedback_message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Page </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<header class="bg-[#e18a00] text-white shadow-md">
  <div class="flex items-center justify-between px-[30px] sm:px-[60px] py-3">

    <!-- Logo -->
    <div class="flex items-center gap-2">
      <img src="images/CoffeeClubWhite.png" class="w-[75px] h-[75px]" alt="Hotel Logo">
      <h1 class="text-3xl font-bold hidden sm:block">
        <!-- Hotel<span class="text-[#FFB947]">Booking</span> -->
      </h1>
    </div>

    <!-- Mobile Menu Icons -->
    <div class="sm:hidden text-3xl cursor-pointer">
      <i id="menuBtn" class="fa-solid fa-bars"></i>
      <i id="closeBtn" class="fa-solid fa-x hidden"></i>
    </div>

    <ul id="links"
      class="hidden sm:flex flex-col sm:flex-row gap-5 sm:gap-[45px] text-xl sm:text-2xl absolute sm:static bg-[#e18a00] w-full left-0 top-[100px] sm:w-auto p-6 sm:p-0">
      <li><a href="home.php" class="hover:text-[#FFB947] hover:border-b-2">Home</a></li>
      <li><a href="rooms.php" class="hover:text-[#FFB947] hover:border-b-2">Rooms</a></li>
      <li><a href="services.php" class="hover:text-[#FFB947] hover:border-b-2">Services</a></li>
      <li><a href="about.php" class="hover:text-[#FFB947] hover:border-b-2">About</a></li>
      <li class="hover:text-[#FFB947] hover:border-b-2">Contact</li>
    </ul>

    <!-- Buttons / User Info -->
    <div id="buttons" class="hidden sm:flex items-center gap-4">
      <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="SignIn.php"
          class="border-2 px-6 py-2 rounded-lg text-xl hover:bg-white hover:text-[#e18a00] transition">
          Login
        </a>
        <a href="register.php"
          class="bg-white text-[#e18a00] px-6 py-2 rounded-lg text-xl font-semibold hover:bg-[#FF7235] hover:text-white transition">
          Register
        </a>
      <?php else: ?>
        <?php
        // include("db.php");
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT username, profile_picture FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        ?>
        <div class="flex items-center gap-3">
          <img src="images/<?= $user['profile_picture'] ?? 'default.png' ?>"
               class="w-10 h-10 rounded-full object-cover border-2 border-gray-300">
          <div class="flex flex-col">
            <span class="font-semibold"><?= htmlspecialchars($user['username']) ?></span>
            <span class="text-xs text-green-500 font-medium">● Active</span>
          </div>
        </div>
        <a href="dashboard.php"
          class="border-2 px-6 py-2 rounded-lg text-xl hover:bg-white hover:text-[#e18a00] transition">
          Dashboard
        </a>
        <a href="logout.php"
          class="bg-white text-[#e18a00] px-6 py-2 rounded-lg text-xl font-semibold hover:bg-[#FF7235] hover:text-white transition">
          Logout
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>

    <div class="sm:w-full h-[450px]">
        <iframe class="w-full h-full object-cover" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127597.47096328429!2d45.174134869280145!3d1.986318047345138!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3d5843723e261f23%3A0xc14f1130bd150427!2sLiido%20beach!5e0!3m2!1sen!2sso!4v1730442523855!5m2!1sen!2sso" width="1300" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <div class="w-[250px] flex gap-3 px-[20px] items-center h-[150px] mt-[-200px] sm:mt-[-400px] right-10 bg-white/80 rounded-[20px] absolute">
            <i class="fa-solid fa-location-dot text-5xl text-[#E18A00]"></i>
            <div class="ml-2">
                <h1 class="font-bold text-xl text-[#003366]"> Liido Beach</h1>
                <p> 29R7+45P, Wadada Liido, Muqdisho </p>
            </div>
        </div>
    </div>
    <div class="sm:px-[100px] ml-5 sm:ml-0 sm:flex sm:justify-between mt-20">
        <div class="w-[350px] sm:px-0 px-[10px] sm:w-[250px] mt-28">
            <h1 class=" text-5xl sm:text-4xl font-bold w-[350px]"> Don’t <span class="text-[#e18a00]">Hesitate,</span> <span class="text-[#001F3D]">Contact</span> Us </h1>
            <div class=" flex gap-4 items-center mt-10">
                <i class="fa-solid fa-location-dot text-5xl sm:text-3xl mt-1 text-[#e18a00]"></i>
                <h1 class=" text-[22px] sm:text-lg text-[#001F3D] font-semibold leading-[25px] sm:leading-[20px]">Abdiaziz district, <br> Mogadishu, Somalia  </h1>
            </div>
            <div class=" flex gap-4 items-center mt-6">
                <i class="fa-solid fa-phone-volume text-3xl mt-1 text-[#e18a00]"></i>
                <h1 class="text-[22px] sm:text-lg text-[#001F3D] font-semibold leading-[25px] sm:leading-[20px]"> +252617000000 <br>+252615000000 </h1>
            </div>
            <div class=" flex gap-4 items-center mt-6">
                <i class="fa-solid fa-envelope text-3xl mt-1 text-[#e18a00]"></i>
                <h1 class="text-[22px] sm:text-lg text-[#001F3D] font-semibold leading-[25px] sm:leading-[20px]"> info@coffeeclub.com </h1>
            </div>
            </div>
            <!-- Feedback Form -->
    <div class="w-[350px] sm:w-[360px] sm:mr-[60px] ml-[-5px] sm:ml-0 px-4 sm:px-8 pt-5 mt-10 border-2 border-[#e18a00] rounded-[30px] bg-white">
        <!-- DISPLAY FEEDBACK MESSAGE -->
        <?php if($feedback_message != ""): ?>
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-center">
                <?= htmlspecialchars($feedback_message) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <input name="fullname" class="w-full h-10 mt-3 rounded-[8px] border-2 border-[#E18A00] p-2" type="text" placeholder="Full Name" required>
            <input name="phone" class="w-full h-10 mt-3 rounded-[8px] border-2 border-[#E18A00] p-2" type="tel" placeholder="Your phone number" required>
            <input name="email" class="w-full h-10 mt-3 rounded-[8px] border-2 border-[#E18A00] p-2" type="email" placeholder="Your email address" required>
            <input name="subject" class="w-full h-10 mt-3 rounded-[8px] border-2 border-[#E18A00] p-2" type="text" placeholder="Subject" required>
            <textarea name="description" class="w-full h-28 mt-3 rounded-[8px] border-2 border-[#E18A00] p-2" placeholder="Enter your message" required></textarea>
            <button type="submit" name="submit_feedback" class="w-full h-10 mt-4 rounded-[10px] bg-[#E18A00] hover:bg-[#001F3D] text-white font-semibold">Submit</button>
        </form>
    </div>
        </div>
    </div>
    <!-- footer -->
    <div class="w-full h-[300px] pt-2 sm:pt-20 px-[20px] sm:px-[50px] bg-[#E18A00] mt-[100px]"> 
        <div class="sm:flex justify-around z-10 gap-10">
            <div class="w-[300px]">
                <h1 class="w-[300px] text-4xl font-bold text-white"> Sign up for our Newsletter</h1>
                <p class="text-white text-[18px] sm:text-[16px] font-semibold mt-3"> Get exclusive offers and 10% off your first booking. Sign up now! </p>
            </div>
            <div class=" mt-12 z-10">
                <input class="w-[310px]  h-[40px] pr-[100px] rounded-[20px] px-3 outline-none placeholder:text-slate-500" type="text" placeholder="Enter Email">
                <button class="w-[100px] rounded-[20px] ml-[-100px] absolute text-white h-[40px] bg-[#003366]"> Submit </button>
            </div>
        </div>
        <img class="sm:w-[350px] w-[230px] h-[300px] sm:mt-[-242px] sm:h-[370px] z-0 absolute right-0 mt-[-205px] opacity-20" src="images/CioffeeClubBg.png" alt="">
    </div>
    <div class="mb-[50px] ml-2">
        <img class="w-[150px] h-[170px] ml-[30%] s sm:ml-[45%] " src="images/CoastalView.png" alt="">
        <div>
            <ul class="text-white flex px-[10px] sm:px-0 sm:ml-[35%] gap-2 sm:gap-6 text-xl  ">
                <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="home.php">Home </a></li>
                <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="Rooms.php">Rooms</a> </li>
                <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="Services.php">Services</a> </li>
                <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="About.php">About</a> </li>
                <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="Contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
    <script src="main.js"></script>

</body>
</html>