<?php
  include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services page </title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" /><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <!-- header -->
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
      <!-- <li><a href="services.php" class="hover:text-[#FFB947] hover:border-b-2">Services</a></li> -->
      <li class="hover:text-[#FFB947] hover:border-b-2">services</li>
      <li><a href="about.php" class="hover:text-[#FFB947] hover:border-b-2">About</a></li>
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


    <div style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.9)), url(images/SunsetPool.jpg);"  class="w-full  bg-cover  h-[550px] ">
        <div class="sm:w-[450px] w-[300px] ml-5 sm:ml-10 pt-40">
            <h1 class="sm:text-5xl text-4xl leading-[40px] sm:leading-[60px] font-bold text-white"> Relax and Recharge with Our <span class="text-[#FFB947]">Premium</span> Services </h1>
            <p class="text-md mt-3 w-[250px] text-white"> Discover ultimate relaxation with our top-tier services.</p>
        </div>
        <button class="sm:w-[130px] w-[170px] sm:mt-[40px] mt-[60px] text-[17px] sm:text-[18px] h-[48px] sm:h-[40px] hover:bg-[#003366] text-white font-semibold ml-4 sm:ml-10  rounded-[10px]  bg-[#E18A00]"> Book Now </button>
    </div>
    <div class="mt-10 w-[350px] sm:w-[900px]  sm:ml-[15%]">
        <h1 class=" text-3xl  sm:text-4xl font-bold ml-[100px] sm:text-center text-[#003366]"> Our Services </h1>
        <p class="sm:text-center text-[16px] sm:ml-0 text-center ml-3 sm:text-lg mt-4"> At <span>CoastalView</span>, we go above and beyond to ensure that your stay is not only comfortable but unforgettable. Whether you're visiting for business, relaxation, or adventure, our range of premium services caters to your every need</p>
    </div>
    <div>
        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-10">
            <img class="w-full h-full object-cover" src="images/247-Concierge.jpg" alt="">
            <div class=" w-[250px] sm:w-[200px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> 24/7 Concierge </h1>
            </div>
        </div>

        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-[10%]">
            <img class="w-full h-full object-cover" src="images/RoomServices.jpg" alt="">
            <div class=" w-[250px] sm:w-[200px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> Room Services </h1>
            </div>
        </div>

        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-[10%]">
            <img class="w-full h-full object-cover" src="images/SPA.jpg" alt="">
            <div class=" w-[250px] sm:w-[270px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> SPA & Wellness Center </h1>
            </div>
        </div>

        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-[10%]">
            <img class="w-full h-full object-cover" src="images/fitness.jpg" alt="">
            <div class=" w-[250px] sm:w-[200px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> Fitness Center </h1>
            </div>
        </div>

        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-[10%]">
            <img class="w-full h-full object-cover" src="images/Swimming pool.jpg" alt="">
            <div class=" w-[250px] sm:w-[200px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> Swimming Pool </h1>
            </div>
        </div>

        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-[10%]">
            <img class="w-full h-full object-cover" src="images/Dinning.jpg" alt="">
            <div class=" w-[250px] sm:w-[230px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> Dining Restaurant </h1>
            </div>
        </div>

        <div class="sm:w-[900px] w-[330px] h-[340px] sm:h-[450px] ml-7 sm:ml-[15%] mt-[20%] sm:mt-[10%]">
            <img class="w-full h-full object-cover" src="images/Conference Hall.jpg" alt="">
            <div class=" w-[250px] sm:w-[280px] sm:ml-[28%] mt-[-30px] ml-[10%] sm:mt-[-25px] absolute bg-white h-[45px]">
                <h1 class="text-center pt-2  font-semibold text-xl"> Event & Conference Halls </h1>
            </div>
        </div>
    </div>
    <!-- Footer --> 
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
    <div class="mb-[50px]">
        <img class="w-[150px] h-[170px] ml-[30%] sm:ml-[30%] sm:ml-[45%] " src="images/CoastalView.png" alt="">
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