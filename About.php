
<?php
  include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> About Us</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" /><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- Header Section -->
      <!-- Header  -->
     <!-- Header -->
<?php
session_start();
?>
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

    <!-- Navigation Links -->
   <ul id="links"
    class="hidden sm:flex flex-col sm:flex-row gap-5 sm:gap-[45px] text-xl sm:text-2xl absolute sm:static bg-[#e18a00] w-full left-0 top-[100px] sm:w-auto p-6 sm:p-0">
    <li><a href="home.php" class="hover:text-[#FFB947] hover:border-b-2">Home</a></li>
      <li><a href="rooms.php" class="hover:text-[#FFB947] hover:border-b-2">Rooms</a></li>
      <li><a href="services.php" class="hover:text-[#FFB947] hover:border-b-2">Services</a></li>
      <li class="hover:text-[#FFB947] hover:border-b-2">About</li>
      <li><a href="contact.php" class="hover:text-[#FFB947] hover:border-b-2">Contact</a></li>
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
        include("db.php");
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

    <div style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,1)), url(/images/ABoutHero.jpg);"  class="w-full  bg-center bg-cover  h-[350px] ">
        <h1 class="text-center text-4xl font-bold text-white pt-36 " > About <span class="text-[#e18a00]">Us</span></h1>
    </div>

    <div class="sm:flex justify-around mt-20">
        <div class="sm:w-[400px] ml-4 sm:ml-0 w-[350px] text-[20px] sm:text-xl mt-10 leading-[35px] text-[#001F3D]">
            <p class="mt-20"> Welcome to <span class="text-[#e18a00] font-semibold">CoastalView</span>! Our website was created to provide a seamless booking experience, showcase our beautiful accommodations, and highlight the unique local attractions, ensuring you enjoy an unforgettable stay filled with comfort and adventure by the ocean.</p>
        </div>
        <img class="w-[350px] rounded-[30px] ml-5 sm:ml-0 sm:mt-0 mt-6 h-[500px]" src="images/AboutHotel.jpg" alt="">
    </div>
    <div class="mt-[100px]  sm:flex justify-around ml-13">
        <div class="sm:w-[300px] w-[330px] ml-5 sm:ml-0 h-[270px] sm:h-[230px] shadow-lg shadow-[#001F3D] pt-3 px-[20px] rounded-[20px]">
            <div class="w-[70px] shadow-lg shadow-[#001F3D] h-[70px] ml-[35%] pt-4 pl-[15px] rounded-full bg-white">
                <i class="fa-solid fa-eye text-4xl text-[#e18a00]"></i>
            </div>
            <h1 class="sm:text-[25px] text-[30px] font-semibold sm:mt-0 mt-2 text-[#001F3D] text-center"> Vission </h1>
            <p class="text-center text-[18px] sm:text-[16px] sm:mt-0 mt-2 "> Our vision is to deliver exceptional beachside hospitality while promoting sustainability and preserving nature’s beauty. </p>
        </div>
        <div class="sm:w-[300px] w-[330px] sm:mt-0 mt-10 ml-5 sm:ml-0 h-[270px] sm:h-[230px] shadow-lg shadow-[#001F3D] pt-3 px-[20px] rounded-[20px]">
            <div class="w-[70px] shadow-lg shadow-[#001F3D] h-[70px] ml-[35%] pt-4 pl-[15px] rounded-full bg-white">
                <i class="fa-solid fa-bullseye text-4xl text-[#e18a00]"></i>
            </div>
            <h1 class="sm:text-[25px] text-[30px] font-semibold sm:mt-0 mt-2 text-[#001F3D] text-center"> Mission </h1>
            <p class="text-center text-[18px] sm:text-[16px] sm:mt-0 mt-2 "> Our mission is to create memorable experiences through exceptional service while fostering sustainability and environmental stewardship.</p>
        </div>
    </div>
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

    <!-- <div class=" bg-[#E18A00] mt-20 items-center w-full sm:h-[90px] sm:flex justify-between px-[100px]">
        <img class="sm:w-[95px] w-[120px] ml-12 sm:ml-0 sm:h-[100px] mt-0 " src="images/CoffeeClubWhite.png" alt="">
        <div>
            <ul class="text-white flex sm:ml-0 px-[10px] sm:px-[10px] ml-[-100px] font-semibold  gap-6 text-xl  ">
                <li class="hover:text-[#003366] hover:font-semibold"> <a href="/home.html">Home </a></li>
                <li class="hover:text-[#003366] hover:font-semibold"> <a href="/Rooms.html">Rooms</a> </li>
                <li class="hover:text-[#003366] hover:font-semibold"> <a href="/Services.html">Services</a> </li>
                <li class="hover:text-[#003366] hover:font-semibold"> <a href="/About.html">About</a> </li>
                <li class="hover:text-[#003366] hover:font-semibold"> <a href="/Contact.html">Contact</a></li>
            </ul>
        </div>
    </div> -->
    <script src="main.js"></script>


</body>
</html>