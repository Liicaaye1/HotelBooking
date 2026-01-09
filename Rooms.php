<?php
  include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
    <title>Rooms page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    <!-- Header Section -->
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
      <li class="hover:text-[#FFB947] hover:border-b-2">Rooms</li>
      <li><a href="services.php" class="hover:text-[#FFB947] hover:border-b-2">Services</a></li>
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


    <!-- Hero Section -->
    <div class="bg-[#FFB947] sm:flex justify-between gap-2 sm:pl-[20px] w-[90%] mt-20 ml-[5%] sm:h-[500px] rounded-t-[35px]">
        <div class="sm:w-[400px] sm:px-0 px-3 sm:py-0 py-10 mt-20 sm:ml-5">
            <h1 class="font-bold text-4xl sm:text-5xl text-[#001F3D]">Find Your Perfect Room, Anytime, Anywhere</h1>
            <p class="mt-7 text-[20px] sm:texr-[16px] text-[#001F3D]">Effortlessly book your ideal room anytime, anywhere. Enjoy convenience and comfort with our user-friendly platform for all your travel needs.</p>
            <button class="w-[130px] rounded-[10px] hover:bg-transparent hover:border-2 text-white hover:border-[#003366] hover:text-[#001F3D] hover:font-semibold h-[45px] bg-[#003366] mt-10">Book Now</button>
        </div>
        <img class="sm:w-[50%] w-[352px] h-full rounded-t-[35px]" src="images/RoomPageHero.jpg" alt="">
    </div>

    <!-- Rooms Section -->
     <div class="mt-10 room">
    <h1 class="text-center font-semibold text-4xl sm:text-3xl">Popular Choices Among <span class="text-[#001F3D] font-bold">Guests</span></h1>
    <p class="text-center mt-4 sm:w-[500px] w-[350px] ml-5 sm:ml-[30%]">Explore our guests' top selections, offering comfort and style. Each room is thoughtfully designed to ensure a memorable stay.</p>

        <?php
          $rooms = [];
          $stmt = $conn->prepare("SELECT * FROM rooms WHERE STATUS = 'available' ORDER BY id DESC");
          $stmt->execute();
          $result = $stmt->get_result();

          while ($row = $result->fetch_assoc()) {
          $rooms[] = $row;
          }
        ?>

    <div class="grid place-items-center sm:grid-cols-4 gap-x-6 gap-y-[50px] mt-10 mx-auto max-w-[1300px]">

<?php foreach ($rooms as $room): ?>
    <div class="bg-white rounded-2xl shadow-lg w-[280px] overflow-hidden hover:scale-105 transition">

        <!-- Image -->
        <img src="images/<?= $room['room_image'] ?: 'default.png'; ?>"
             class="w-full h-[180px] object-cover">

        <!-- Content -->
        <div class="p-4">
            <h2 class="text-xl font-bold text-[#FFB947]">
                <?= htmlspecialchars($room['room_name']); ?>
            </h2>

            <p class="text-sm text-gray-600 mt-1">
                <?= htmlspecialchars($room['room_type']); ?>
            </p>

            <p class="text-gray-700 text-sm mt-2 line-clamp-3">
                <?= htmlspecialchars($room['description']); ?>
            </p>

            <div class="flex justify-between items-center mt-4">
                <span class="text-lg font-bold text-[#FFB947]">
                  $<?= number_format((float)$room['price'], 2); ?>
                </span>

               <a href="booking.php?room_id=<?= $room['id']; ?>"
   class="bg-[#FFB947] text-white px-4 py-2 rounded-lg hover:bg-[#001F3D] transition">
   Book Now
</a>


            </div>
        </div>
    </div>
<?php endforeach; ?>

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
    <img class="sm:w-[350px] w-[230px] h-[300px] sm:h-[370px] z-0 absolute right-0 mt-[-205px] opacity-20" src="images/CioffeeClubBg.png" alt="">
</div>
<div class="mb-[50px]">
    <img class="w-[150px] h-[170px] ml-[30%] sm:ml-[30%] sm:ml-[45%] " src="images/CoastalView.png" alt="">
    <div>
        <ul class="text-white flex px-[10px] sm:px-0 sm:ml-0 ml-4 sm:ml-[35%] gap-2 sm:gap-6 text-xl  ">
            <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="home.php">Home </a></li>
            <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="Rooms.php">Rooms </a> </li>
            <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="Services.php">Services</a> </li>
            <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="About.php">About</a> </li>
            <li class="hover:text-[#003366] text-black hover:font-semibold"> <a href="Contact.php">Contact</a></li>
        </ul>
    </div>
</div>
<script src="main.js"></script>

</body>
</html>



