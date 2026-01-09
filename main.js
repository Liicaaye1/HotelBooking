let iconButton = document.querySelector("#menuBtn")
let ulElement = document.querySelector("#links")
let buttons = document.querySelector("#buttons")
let closeButton= document.querySelector("#closeBtn")

iconButton.addEventListener("click", function(){
    ulElement.style.display = "flex"
    buttons.style.display = "block"
})
iconButton.addEventListener("click", function(){
    ulElement.style.display = "flex"
    buttons.style.display = "block"
    iconButton.style.display ="none"
    closeButton.style.display ="block"
})
closeButton.addEventListener("click" , function(){
    ulElement.style.display ="none"
    buttons.style.display= "none"
    iconButton.style.display="block"
    closeButton.style.display= "none"
})

// Number of rooms per page
const roomsPerPage = 4;
let currentPage = 1;

// Sample rooms data (this would normally come from a server)
const rooms = [
    { name: "Couple Room", image: "images/Hotel-room1.jpg", price: "$300/day", rating: 4.9 },
    { name: "Double Room", image: "images/double-Room.jpg", price: "$350/day", rating: 4.8 },
    { name: "Single Room", image: "images/Single-Room.jpg", price: "$250/day", rating: 4.7 },
    { name: "Deluxe Room", image: "images/Deluxe-Room.jpg", price: "$400/day", rating: 5.0 },
    { name: "Executive Room", image: "images/Executive-Room.jpg", price: "$500/day", rating: 4.6 },
    { name: "Suite Room", image: "images/RoomServices.jpg", price: "$600/day", rating: 4.9 },
    { name: "Penthouse", image: "images/Penthouse.jpg", price: "$700/day", rating: 4.8 },
    { name: "Budget Room", image: "images/Budget-Room.jpg", price: "$150/day", rating: 4.5 },
    { name: "Luxury Room", image: "images/ Luxury-Villa.jpg", price: "$800/day", rating: 4.9 },
    { name: " Beach Bungalow", image: "images/ Beach-Bungalow.jpg", price: "$550/day", rating: 4.8 },
    { name: " Honrymoon suitre", image: "images/Honrymoon-suitre.jpg", price: "$450/day", rating: 4.7 },
    { name: "Ocean Suite", image: "images/Ocean-room.jpeg", price: "$300/day", rating: 4.6 },
    { name: "VIP room", image: "images/VIP-Room.jpeg", price: "$950/day", rating: 4.7 },
];

// Function to display rooms
function displayRooms(page) {
    const start = (page - 1) * roomsPerPage;
    const end = page * roomsPerPage;
    const roomsToDisplay = rooms.slice(start, end);
    const roomsContainer = document.getElementById('roomsContainer');
    roomsContainer.innerHTML = ""; // Clear existing rooms

    roomsToDisplay.forEach(room => {
        const roomDiv = document.createElement('div');
        roomDiv.className = "rounded-[30px] rounded-b-[20px] sm:mt-0 mt-12 w-[330px] ml-5 sm:mb-0 mb-10 sm:w-[265px] h-[450px] sm:h-[400px] shadow-lg shadow-[#e18a00]";
        
        roomDiv.innerHTML = `
            <img class="w-full bg-cover h-[60%] rounded-[30px]" src="${room.image}" alt="${room.name}">
            <div class="px-[10px] pt-2 ml-3">
                <h1 class="sm:text-[21px] text-[28px] font-semibold">${room.name}</h1>
                <div class="flex items-center mt-2">
                    <i class="fa-solid fa-star text-xl sm:text-md text-[#e18a00]"></i>
                    <i class="fa-solid fa-star text-xl sm:text-md text-[#e18a00]"></i>
                    <i class="fa-solid fa-star text-xl sm:text-md text-[#e18a00]"></i>
                    <i class="fa-solid fa-star text-xl sm:text-md text-[#e18a00]"></i>
                    <i class="fa-solid fa-star text-xl sm:text-md text-[#e18a00]"></i>
                    <h1 class="sm:text-[16px] text-[18px] ml-2">(${room.rating})</h1>
                </div>
                <button class="sm:w-[100px] w-[120px] h-[40px] text-[18px] sm:text-[16px] sm:h-[35px] bg-[#e18a00] hover:bg-[#003366] text-white font-semibold rounded-[6px] mt-5">${room.price}</button>
            </div>
        `;
        roomsContainer.appendChild(roomDiv);
    });
    
    // Update pagination buttons
    document.getElementById('pageNumber').textContent = currentPage;
    document.getElementById('prevPage').disabled = currentPage === 1;
    document.getElementById('nextPage').disabled = currentPage * roomsPerPage >= rooms.length;
}

// Previous page button functionality
document.getElementById('prevPage').addEventListener('click', () => {
    if (currentPage > 1) {
        currentPage--;
        displayRooms(currentPage);
    }
});

// Next page button functionality
document.getElementById('nextPage').addEventListener('click', () => {
    if (currentPage * roomsPerPage < rooms.length) {
        currentPage++;
        displayRooms(currentPage);
    }
});

// Initial display
displayRooms(currentPage);


// form validation

// document.getElementById('form').addEventListener('submit', function(event) {
//     event.preventDefault(); // Prevent form submission initially

//     // Get input values
//     const email = document.getElementById('email').value;
//     const password = document.getElementById('password').value;

//     // Validate email
//     const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//     const isEmailValid = emailPattern.test(email);
//     const emailError = document.getElementById('email-error');

//     // Check email validity
//     if (!isEmailValid) {
//         emailError.classList.remove('hidden'); // Show error if invalid
//     } else {
//         emailError.classList.add('hidden'); // Hide error if valid
//     }

//     // Validate password
//     const isPasswordValid = password.length >= 6;
//     const passwordError = document.getElementById('password-error');

//     // Check password length
//     if (!isPasswordValid) {
//         passwordError.classList.remove('hidden'); // Show error if invalid
//     } else {
//         passwordError.classList.add('hidden'); // Hide error if valid
//     }

//     // If both email and password are valid, proceed
//     if (isEmailValid && isPasswordValid) {
//         alert('Form submitted successfully!');
//         // Here you can proceed with form submission or further actions
//         // e.g., send data to the server, redirect to another page, etc.
//     }
// });
