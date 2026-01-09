<?php
  include("db.php");
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoastalView Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    

</head>
<body>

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
      class="hidden sm:flex flex-col sm:flex-row gap-5 sm:gap-[45px] text-xl sm:text-2xl absolute sm:static bg-[#e18a00] w-full left-0 top-[100px] sm:w-auto p-6 sm:p-0 z-50">
      <li class="hover:text-[#FFB947] hover:border-b-2">Home</li>
      <li><a href="rooms.php" class="hover:text-[#FFB947] hover:border-b-2">Rooms</a></li>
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

<!-- <script>
  const menuBtn = document.getElementById("menuBtn");
  const closeBtn = document.getElementById("closeBtn");
  const links = document.getElementById("links");

  menuBtn.addEventListener("click", () => {
    links.classList.remove("hidden");
    menuBtn.classList.add("hidden");
    closeBtn.classList.remove("hidden");
  });

  closeBtn.addEventListener("click", () => {
    links.classList.add("hidden");
    menuBtn.classList.remove("hidden");
    closeBtn.classList.add("hidden");
  });
</script> -->





    <div style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(images/Heroimage.png);"  class="w-full  bg-cover h-screen ">
        <div class="sm:w-[405px] w-[340px] pt-[100px] text-white    px-[20px] sm:px-0 sm:ml-[40px] ">
            <h1 class="text-4xl font-semibold"> Breathe in the Ocean Air, Live in Ultimate Comfort. </h1>
            <p class="mt-4 text-[20px] sm:text-lg">Smoothe your senses with fresh ocean air and plush accommodations in our coastal paradise.</p>
        </div>
        <button class="sm:w-[130px] w-[170px] sm:mt-[40px] mt-[60px] text-[17px] sm:text-[18px] h-[48px] sm:h-[40px] hover:bg-[#003366] text-white font-semibold ml-4 sm:ml-10  rounded-[10px]  bg-[#E18A00]"> Book Now </button>
    </div>

    


    <div class="sm:flex sm:justify-between px-[20px] sm:px-[100px] mt-[50px] sm:mt-[100px]">
        <div class="sm:w-[650px] w-full flex sm:flex   sm:gap-5 h-[400px] sm:h-[450px]">
            <div class="sm:w-[50%] w-[250px] h-full sm:relative">
                <img class="w-full h-full object-cover" src="images/WelcomeRoom.jpg" alt="">
            </div>
            <img class="sm:w-[20%] sm:ml-[350px] w-[140px] ml-[210px]  absolute sm:flex h-[300px] object-cover sm:h-[390px] sm:mt-8  mt-12" src="images/Reception (1).jpg" alt="">
        </div>
        <div class="sm:w-[400px] w-full h-[450px] mt-[40px] sm:mt-[80px]">
            <h1 class="font-bold text-[40px] sm:leading-0 leading-[40px] sm:text-4xl mb-4"> Ocean Views & Endless Relaxation </h1>
            <p class="text-[18px] sm:text-lg"> Escape to our tranquil beachfront hotel, where stunning views and the sound of the ocean surround you. Whether you're here to relax or explore, [Hotel Name] offers the perfect blend of comfort and natural beauty. Book your stay with ease and let us make your seaside getaway unforgettable.</p>
            <button class="sm:w-[110px] w-[130px] h-[45px]  text-white font-semibold mt-6 rounded-[8px] bg-[#E18A00]"> Book Now </button>
        </div>
    </div>
    <h1 class="font-semibold text-[40px] sm:leading-0 leading-[40px]  sm:text-3xl sm:ml-0 ml-3 sm:text-center"> Relax by the Waves, Stay in <span class="text-[#e18a00]">Luxury</span> </h1>

    <div class="sm:px-[100px] px-[20px]  mt-10">
        <div class="sm:flex sm:justify-between">
            <div class="sm:w-[350px] w-[330px] mt-14 border-l-[3px] sm:pl-6 pl-3 h-[280px] sm:h-[200px] border-l-[#003366]">
                <h1 class="sm:text-3xl text-4xl font-semibold"> Private Beach Access </h1>
                <p class="mt-3 text-xl sm:text-[16px]"> Enjoy exclusive access to our pristine private beach, where you can relax, sunbathe, or take a peaceful walk along the shore, away from the crowds. </p>
                <button class="w-[110px] h-[35px] mt-3 text-white  bg-orange-500 rounded-[6px]"> Explore </button>
            </div>
            <img class="sm:w-[450px] w-[350px] sm:mt-5 mt-[50px] h-[280px]" src="images/Ocean View.jpg" alt="">
        </div>

        <div class="sm:flex justify-between mt-[50px]">
            <div class=" w-[350px] mt-20 border-l-[3px] pl-3 sm:pl-6 h-[210px] sm:h-[200px] border-l-[#003366]">
                <h1 class="sm:text-3xl text-4xl font-semibold"> Oceanfront Dining </h1>
                <p class="mt-3 text-xl sm:text-[16px] "> Savor delicious meals with a view at our beachfront restaurant, offering fresh, locally sourced cuisine and a breathtaking backdrop of the ocean. </p>
                <button class="w-[110px] h-[35px] mt-3 text-white  bg-orange-500 rounded-[6px]"> Explore </button>
            </div>
            <img class="w-[450px] sm:mt-10 mt-[50px]  h-[280px]" src="images/Ocean Dinning.jpg" alt="">
        </div>
    </div>


    <div class="mt-[100px] ml-5   sm:px-0 items-center px-[10px] ">
        <h1 class="sm:text-[30px]  text-[27px] font-semibold sm:text-center"> Discover Your Perfect Room</h1>
        <p class=" text-[20px] sm:text-[15px] sm:text-center mt-4   "> Explore our cozy rooms and luxurious suites, each designed for comfort and relaxation. Find your perfect stay by the sea.</p>
        <div class="sm:grid sm:grid-cols-[300px_300px_300px_300px] px-[10px] sm:px-[50px] mt-14">
            <!-- Room 1 -->
            <div class="rounded-[30px] rounded-b-[20px] sm:mb-0 mb-10 w-[310px] sm:w-[265px] h-[500px] sm:h-[400px] shadow-lg shadow-[#e18a00]">
                <img class="w-full bg-cover h-[60%] rounded-[30px]" src="images/VIP-Room.jpeg" alt="">
                <div class="px-[10px] pt-2 ml-3">
                    <h1 class="sm:text-[21px] text-[35px] font-semibold "> VIP Room </h1>
                    <div class="flex items-center mt-2">
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg mr-2 sm:text-md text-[#e18a00]"></i>
                        <h1 class=" sm:ml-2 sm:text-[20px] text-[20px]"> (4.9) </h1>
                    </div>
                    <button class="sm:w-[100px] w-[120px] h-[40px] text-[18px] sm:h-[35px] bg-[#e18a00] hover:bg-[#003366] text-white font-semibold rounded-[6px] mt-5"> $90/day</button>
                </div>
            </div>
            <!-- Room 2 -->
            <div class="rounded-[30px] rounded-b-[20px] mt-12 sm:mb-0 mb-10 sm:mt-0 w-[310px] sm:w-[265px] h-[500px] sm:h-[400px] shadow-lg shadow-[#e18a00]">
                <img class="w-full bg-cover h-[60%] rounded-[30px]" src="images/Hotel-room1.jpg" alt="">
                <div class="px-[10px] pt-2 ml-3">
                    <h1 class="sm:text-[21px] text-[35px] font-semibold "> Couple Room </h1>
                    <div class="flex items-center mt-2">
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg mr-2 sm:text-md text-[#e18a00]"></i>
                        <h1 class=" sm:ml-2 sm:text-[20px] text-[20px]"> (4.9) </h1>
                    </div>
                    <button class="sm:w-[100px] w-[120px] h-[40px] text-[18px] sm:h-[35px] bg-[#e18a00] hover:bg-[#003366] text-white font-semibold rounded-[6px] mt-5"> $300/day</button>
                </div>
            </div>
            <!-- Room 3 -->
            <div class="rounded-[30px] rounded-b-[20px] sm:mb-0 mb-10 w-[310px] sm:w-[265px] h-[500px] sm:h-[400px] shadow-lg shadow-[#e18a00]">
                <img class="w-full bg-cover h-[60%] rounded-[30px]" src="images/double-Room.jpg" alt="">
                <div class="px-[10px] pt-2 ml-3">
                    <h1 class="sm:text-[21px] text-[35px] font-semibold ">Double Room </h1>
                    <div class="flex items-center mt-2">
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg mr-2 sm:text-md text-[#e18a00]"></i>
                        <h1 class=" sm:ml-2 sm:text-[20px] text-[20px]"> (4.9) </h1>
                    </div>
                    <button class="sm:w-[100px] w-[120px] h-[40px] text-[18px] sm:h-[35px] bg-[#e18a00] hover:bg-[#003366] text-white font-semibold rounded-[6px] mt-5"> $350/day</button>
                </div>
            </div>
            <!-- Room 4 -->
            <div class="rounded-[30px] rounded-b-[20px] w-[310px] sm:mb-0 mb-10 sm:w-[265px] h-[500px] sm:h-[400px] shadow-lg shadow-[#e18a00]">
                <img class="w-full bg-cover h-[60%] rounded-[30px]" src="images/single.jpeg" alt="">
                <div class="px-[10px] pt-2 ml-3">
                    <h1 class="sm:text-[21px] text-[35px] font-semibold "> Single Room </h1>
                    <div class="flex items-center mt-2">
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg ml-1 sm:text-md text-[#e18a00]"></i>
                        <i class="fa-solid fa-star text-lg mr-2 sm:text-md text-[#e18a00]"></i>
                        <h1 class=" sm:ml-2 sm:text-[20px] text-[20px]"> (4.9) </h1>
                    </div>
                    <button class="sm:w-[100px] w-[120px] h-[40px] text-[18px] sm:h-[35px] bg-[#e18a00] hover:bg-[#003366] text-white font-semibold rounded-[6px] mt-5"> $250/day</button>
                </div>
            </div>
        </div>
        <!-- Scrolling Dots -->
        <div class="flex gap-4 ml-[35%] sm:ml-[45%] mt-10">
            <div class="w-[20px] h-[20px] rounded-full bg-black"></div>
            <div class="w-[20px] h-[20px] rounded-full bg-slate-500"></div>
            <div class="w-[20px] h-[20px] rounded-full bg-slate-500"></div>
        </div>
           
    </div>
    <!-- Testmonials -->
    <div class="mt-16">
        <h1 class=" text-[28px] sm:text-3xl font-semibold text-center"> What Our Customers Say</h1>
        <div class="sm:flex justify-around mt-[60px]">
            <div class="sm:w-[300px] sm:mt-0 mt-10 w-[310px] ml-7 sm:ml-0 h-[300px] pt-7 shadow-lg shadow-[#E18A00] rounded-[20px]">
                <div class="w-[80px] border-2 border-[#003366] rounded-full p-1 ml-[36%] h-[80px]">
                    <img class=" w-full  h-full object-top  object-cover  rounded-full  relative" src="https://img.freepik.com/free-photo/portrait-man-playing-poker-casino_23-2151831189.jpg?t=st=1730318647~exp=1730322247~hmac=f9b4150f69eeb4717aeadd91305bae99bb6db6f15123968aa2fa38076be83f59&w=360" alt="">
                </div>
                <h1 class=" text-[20px] sm:text-xl font-semibold text-center mt-2"> Eng Bakar</h1>
                <p class="px-[20px] text-[17px] sm:text-[16px] mt-3"> "The perfect getaway! The view from the room was stunning, and the beach is just steps away. We had the most relaxing stay and can't wait to come back."</p>
            </div>

            <div class="sm:w-[300px] sm:mt-0 mt-10 w-[310px] ml-7 sm:ml-0  h-[300px] pt-7 shadow-lg shadow-[#E18A00] rounded-[20px]">
                <div class="w-[80px] border-2 border-[#003366] rounded-full p-1 ml-[36%] h-[80px]">
                    <img class=" w-full  h-full object-top  object-cover  rounded-full  relative" src="https://img.freepik.com/free-photo/portrait-man-playing-poker-casino_23-2151831189.jpg?t=st=1730318647~exp=1730322247~hmac=f9b4150f69eeb4717aeadd91305bae99bb6db6f15123968aa2fa38076be83f59&w=360" alt="">
                </div>
                <h1 class=" text-[20px] sm:text-xl font-semibold text-center mt-2"> Abdihakim Bashir</h1>
                <p class="px-[20px] text-[17px] sm:text-[16px] mt-3">The service was exceptional, and the rooms were spotless. We loved the peaceful environment and the private beach access. A true gem!</p>
            </div>

            <div class="sm:w-[300px] sm:mt-0 mt-10 w-[310px] ml-7 sm:ml-0  h-[300px] pt-7 shadow-lg shadow-[#E18A00] rounded-[20px]">
                <div class="w-[80px] border-2 border-[#003366] rounded-full p-1 ml-[36%] h-[80px]">
                    <img class=" w-full  h-full object-top  object-cover  rounded-full  relative" src="https://img.freepik.com/free-photo/portrait-man-playing-poker-casino_23-2151831189.jpg?t=st=1730318647~exp=1730322247~hmac=f9b4150f69eeb4717aeadd91305bae99bb6db6f15123968aa2fa38076be83f59&w=360" alt="">
                </div>
                <h1 class=" text-[20px] sm:text-xl font-semibold text-center mt-2"> Mohamed Amin</h1>
                <p class="px-[20px] text-[17px] sm:text-[16px] mt-3"> An unforgettable experience! The staff made us feel so welcome, and the views were out of this world. Highly recommend this hotel!""</p>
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


    <!-- Login Form and bg dark  -->
    <!-- <div class="bg-black/90 w-full h-screen fixed top-0">
        <div class="w-[300px] h-[250px] px-[10px] pt-[10px] bg-white ml-8 sm:ml-[40%] mt-40 rounded-[20px]">
            <h1 class="text-center font-semibold text-2xl"> Login Form </h1>
            <input class="w-[280px] bg-transparent mt-5 border-[#e18a00] border-2 hover:border-[#003366] p-2 h-[35px] rounded-[10px] outline-none" type="text" placeholder="Username">
            <input class="w-[280px] bg-transparent mt-5 border-[#e18a00] border-2 hover:border-[#003366] p-2 h-[35px] rounded-[10px] outline-none" type="password" placeholder="Password">
            <button class="w-[280px] h-[35px] rounded-[8px] bg-[#e18a00] hover:bg-[#003366] text-white mt-7"> Submit</button>
        </div>
    </div> -->
</body>
</html>