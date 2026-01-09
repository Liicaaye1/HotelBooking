<?php
session_start();
include("db.php");

/* ===============================
   LOGIN CHECK
================================ */
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('❌ Fadlan login ka samee si aad u book gareyso'); window.location='SignIn.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

/* ===============================
   ROOM ID CHECK
================================ */
if (!isset($_GET['room_id'])) {
    echo "<script>alert('❌ Room lama dooran'); window.location='Rooms.php';</script>";
    exit();
}

$room_id = intval($_GET['room_id']);

/* ===============================
   FETCH ROOM
================================ */
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id=?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    echo "<script>alert('❌ Room ma jiro'); window.location='Rooms.php';</script>";
    exit();
}

/* ===============================
   CHECK EXISTING BOOKING
   (pending OR confirmed)
================================ */
$stmt = $conn->prepare("
    SELECT id FROM bookings 
    WHERE room_id=? AND booking_status IN ('pending','confirmed')
");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$room_locked = $stmt->get_result()->num_rows > 0;

/* ===============================
   BOOKING LOGIC
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($room_locked) {
        echo "<script>alert('❌ Room-kan horey ayaa loo book gareeyay ama pending ayuu ku jiraa'); window.location='Rooms.php';</script>";
        exit();
    }

    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    // DATE VALIDATION
    $date_in  = new DateTime($check_in);
    $date_out = new DateTime($check_out);
    $today    = new DateTime(date('Y-m-d'));

    if ($date_in < $today || $date_out <= $date_in) {
        echo "<script>alert('❌ Taariikhaha ma saxna'); window.location='booking.php?room_id=$room_id';</script>";
        exit();
    }

    $nights = $date_in->diff($date_out)->days;
    $total_price = $nights * $room['price'];

    // INSERT BOOKING (PENDING)
    $stmt = $conn->prepare("
        INSERT INTO bookings 
        (user_id, room_id, check_in, check_out, nights, total_price, booking_status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending')
    ");
  $stmt->bind_param(
    "iissid",
    $user_id,      // i
    $room_id,      // i
    $check_in,     // s ✅
    $check_out,    // s ✅
    $nights,       // i
    $total_price   // d
);
    $stmt->execute();

    echo "<script>
        alert('✅ Booking waa la sameeyay (PENDING)\\nHabeen: $nights\\nTotal: $$total_price\\nSug admin confirm.');
        window.location='Rooms.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Room</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-20 bg-white p-6 rounded shadow">

    <!-- ROOM INFO -->
    <h2 class="text-2xl font-bold text-[#003366] mb-2">
        <?= htmlspecialchars($room['room_name']); ?>
    </h2>

    <p class="text-gray-700">Type:
        <strong><?= htmlspecialchars($room['room_type']); ?></strong>
    </p>

    <p class="text-gray-700">
        Price per night:
        <strong>$<?= number_format((float)$room['price'],2); ?></strong>
    </p>

    <p class="text-gray-600 mb-4">
        <?= htmlspecialchars($room['description']); ?>
    </p>

    <!-- BOOKING FORM -->
    <form method="POST">

        <label class="block mb-1">Check-in</label>
        <input type="date"
               name="check_in"
               id="check_in"
               min="<?= date('Y-m-d'); ?>"
               class="w-full border p-2 rounded"
               <?= $room_locked ? 'disabled' : '' ?>
               required>

        <label class="block mt-3 mb-1">Check-out</label>
        <input type="date"
               name="check_out"
               id="check_out"
               class="w-full border p-2 rounded"
               <?= $room_locked ? 'disabled' : '' ?>
               required>

        <button type="submit"
                id="bookBtn"
                class="mt-5 w-full bg-[#FFB947] text-white py-2 rounded hover:bg-[#001F3D] transition
                       <?= $room_locked ? 'opacity-50 cursor-not-allowed' : '' ?>"
                <?= $room_locked ? 'disabled' : '' ?>>
            <?= $room_locked ? 'Room Not Available' : 'Book Now (Pending)' ?>
        </button>
    </form>

    <a href="Rooms.php"
       class="inline-block mt-4 text-[#003366] hover:underline">
        ← Back to Rooms
    </a>
</div>

<script>
const checkIn  = document.getElementById('check_in');
const checkOut = document.getElementById('check_out');
const bookBtn  = document.getElementById('bookBtn');

function validateDates() {

    if (!checkIn.value || !checkOut.value) return;

    const inDate  = new Date(checkIn.value);
    const outDate = new Date(checkOut.value);
    const today   = new Date();
    today.setHours(0,0,0,0);

    if (inDate < today || outDate <= inDate) {
        bookBtn.disabled = true;
        bookBtn.classList.add('opacity-50','cursor-not-allowed');
    } else {
        bookBtn.disabled = false;
        bookBtn.classList.remove('opacity-50','cursor-not-allowed');
    }
}

checkIn.addEventListener('change', () => {
    if (checkIn.value) {
        const minOut = new Date(checkIn.value);
        minOut.setDate(minOut.getDate() + 1);
        checkOut.min = minOut.toISOString().split('T')[0];
    }
    validateDates();
});

checkOut.addEventListener('change', validateDates);
</script>

</body>
</html>
