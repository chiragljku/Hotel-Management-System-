<?php
session_start();

// Admin dashboard protection
if (!isset($_SESSION['user'])) {
    header('Location: admin.php');
    exit();
}

$adminEmail = $_SESSION['user'];

// Connect to Hotel database
$host = "localhost";
$username = "root";
$password = "";
$database = "hotel";
$conn = mysqli_connect($host, $username, $password, $database);

$bookings = [];
$totalBookings = 0;
$todayBookings = 0;
$bookingError = "";

$totalRooms = 0;
$availableRooms = 0;

if ($conn) {

    // Total Rooms
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM rooms"
    );

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $totalRooms = $row['total'];
    }

    // Available Rooms
    $availableResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM rooms
     WHERE status = 'Available'"
);

if ($availableResult) {
    $row = mysqli_fetch_assoc($availableResult);
    $availableRooms = (int)$row['total'];
}

}

if ($conn) {
    $countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking");
    if ($countResult) {
        $row = mysqli_fetch_assoc($countResult);
        $totalBookings = (int)$row['total'];
    }

   $todayResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM booking
     WHERE DATE(check_in) = CURDATE()"
);

if ($todayResult) {

    $row = mysqli_fetch_assoc($todayResult);

    $todayBookings = (int)$row['total'];
}

    $bookingResult = mysqli_query(
    $conn,
    "SELECT id, customer_name, room_no, check_in, check_out, members
     FROM booking
     ORDER BY check_in DESC
     LIMIT 5"
);

    if ($bookingResult) {
        while ($row = mysqli_fetch_assoc($bookingResult)) {
            $bookings[] = $row;
        }
    } else {
        $bookingError = mysqli_error($conn);
    }
} else {
    $bookingError = mysqli_connect_error();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | The Royal Hotel</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f5f3ee;color:#222;min-height:100vh}
.sidebar{position:fixed;left:0;top:0;width:245px;height:100vh;background:#151515;color:#fff;padding:28px 18px;box-shadow:4px 0 18px rgba(0,0,0,.12)}
.logo{text-align:center;border-bottom:1px solid #3b3b3b;padding-bottom:24px;margin-bottom:22px}
.logo h2{color:#d4af37;font-size:21px;letter-spacing:1px}
.logo p{font-size:11px;color:#aaa;margin-top:6px;letter-spacing:2px}
.menu-title{font-size:11px;color:#888;text-transform:uppercase;letter-spacing:1.5px;margin:18px 12px 9px}
.nav a{display:flex;align-items:center;gap:12px;color:#ddd;text-decoration:none;padding:12px 13px;border-radius:9px;margin:5px 0;font-size:14px;transition:.25s}
.nav a:hover,.nav a.active{background:#d4af37;color:#111;font-weight:bold}
.nav .icon{width:22px;text-align:center;font-size:17px}
.logout{position:absolute;bottom:25px;left:18px;right:18px}
.logout a{display:block;text-align:center;padding:12px;border:1px solid #d4af37;border-radius:9px;color:#d4af37;text-decoration:none;font-weight:bold;transition:.25s}
.logout a:hover{background:#d4af37;color:#111}
.main{margin-left:245px;padding:28px 34px}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
.topbar h1{font-size:28px;color:#222}
.topbar h1 span{color:#d4af37}
.user{background:#fff;border:1px solid #e7e2d7;padding:10px 15px;border-radius:10px;box-shadow:0 4px 14px rgba(0,0,0,.05);font-size:13px}
.user strong{color:#9a7925}
.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:25px}
.card{background:#fff;border:1px solid #e8e3d9;border-radius:14px;padding:21px;box-shadow:0 5px 18px rgba(0,0,0,.05);position:relative;overflow:hidden}
.card:after{content:"";position:absolute;right:-20px;top:-20px;width:70px;height:70px;background:rgba(212,175,55,.10);border-radius:50%}
.card .small{font-size:13px;color:#777}
.card h2{font-size:29px;margin-top:9px}
.card .gold{color:#b08d2e}
.grid{display:grid;grid-template-columns:1.35fr .65fr;gap:20px}
.panel{background:#fff;border:1px solid #e8e3d9;border-radius:14px;padding:22px;box-shadow:0 5px 18px rgba(0,0,0,.05)}
.panel-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:17px}
.panel h3{font-size:18px}
.panel-head a{font-size:12px;color:#a17d20;text-decoration:none;font-weight:bold}
table{width:100%;border-collapse:collapse;font-size:13px}th{background:#faf8f3;color:#777;text-align:left;padding:12px}td{padding:12px;border-bottom:1px solid #eee}tr:last-child td{border-bottom:0}
.status{padding:5px 9px;border-radius:20px;font-size:11px;font-weight:bold;background:#eee}.available{background:#e7f5e9;color:#28733b}.booked{background:#fff0d5;color:#966516}.clean{background:#e9f0ff;color:#315b9c}
.quick{display:grid;grid-template-columns:1fr 1fr;gap:12px}.quick a{text-decoration:none;color:#222;background:#faf8f3;border:1px solid #e7e0d1;border-radius:10px;padding:16px;font-size:13px;font-weight:bold;transition:.2s}.quick a:hover{border-color:#d4af37;transform:translateY(-2px)}
.footer{margin-top:25px;text-align:center;color:#999;font-size:12px}
@media(max-width:1000px){.cards{grid-template-columns:repeat(2,1fr)}.grid{grid-template-columns:1fr}}
@media(max-width:700px){.sidebar{position:relative;width:100%;height:auto}.logout{position:static;margin-top:20px}.main{margin-left:0;padding:20px}.topbar{gap:15px;align-items:flex-start;flex-direction:column}.cards{grid-template-columns:1fr}.quick{grid-template-columns:1fr}}
.action-btn {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-right: 5px;
    border: none;
    cursor: pointer;
}

.update-btn {
    background: #d4af37;
    color: white;
}

.update-btn:hover {
    background: #b8941f;
}

.delete-btn {
    background: #dc3545;
    color: white;
}

.delete-btn:hover {
    background: #b02a37;
}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <h2>THE ROYAL HOTEL</h2>
        <p>ADMIN PANEL</p>
    </div>

    
<nav class="nav">
    <a href="desbord.php" class="active">
        <span class="icon">⌂</span> Dashboard
    </a>

    <a href="rooms.php">
        <span class="icon">▣</span> Rooms
    </a>

    <a href="desbord.php">
        <span class="icon">▤</span> Bookings
    </a>

    <a href="admin-users.php">
        <span class="icon">♟</span> Users
    </a>

    <a href="admin-messages.php">
        <span class="icon">✉</span> Messages
    </a>
</nav>


    <div class="logout">
        <a href="logout.php">↪ &nbsp; Logout</a>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <h1>Admin <span>Dashboard</span></h1>
            <p style="color:#777;font-size:13px;margin-top:6px">Manage your hotel from one place.</p>
        </div>
        <div class="user">Logged in as <strong><?php echo htmlspecialchars($adminEmail); ?></strong></div>
    </div>

    <section class="cards">


    <div class="card">
        <div class="small">Total Rooms</div>
        <h2 class="gold">
            <?php echo $totalRooms; ?>
        </h2>
    </div>

    <div class="card">
        <div class="small">Available Rooms</div>
        <h2>
            <?php echo $availableRooms; ?>
        </h2>
    </div>

    <div class="card">
        <div class="small">Today's Bookings</div>
        <h2>
            <?php echo $todayBookings; ?>
        </h2>
    </div>

    <div class="card">
        <div class="small">Total Bookings</div>
        <h2 class="gold">
            <?php echo $totalBookings; ?>
        </h2>
    </div>

</section>
    

    <section class="grid">
        <div class="panel">
            <div class="panel-head"><h3>Recent Bookings</h3><a href="booking.php">View All →</a></div>
            <table>
                <thead><tr><th>Guest</th><th>Room</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
<?php if ($bookingError != "") { ?>
    <tr><td colspan="4" style="color:#b00020;">Database error: <?php echo htmlspecialchars($bookingError); ?></td></tr>
<?php } elseif (count($bookings) == 0) { ?>
    <tr><td colspan="4" style="text-align:center;color:#777;">No bookings found.</td></tr>
<?php } else { ?>
    <?php foreach ($bookings as $booking) { ?>
        <tr>
            <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
            <td>Room <?php echo htmlspecialchars($booking['room_no']); ?></td>
            <td><?php echo date('d M Y', strtotime($booking['check_in'])); ?></td>
            <td><span class="status booked">Booked</span></td>
            <td>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) { ?>

                    <a href="update-booking.php?id=<?php echo $booking['id']; ?>"
                    class="action-btn update-btn">
                        Update
                    </a>

                    <a href="delete-booking.php?id=<?php echo $booking['id']; ?>"
                    class="action-btn delete-btn"
                    onclick="return confirm('Are you sure you want to delete this booking?');">
                        Delete
                    </a>

                <?php } ?>
            </td>
        </tr>
    <?php } ?>
<?php } ?>
                </tbody>
            </table>
        </div>

        <div class="panel">
            <div class="panel-head"><h3>Quick Actions</h3></div>
            <div class="quick">
                <a href="booking.php">＋ New Booking</a>
                <a href="update-booking.php">＋ Update Booking</a>
                <a href="delete-booking.php">＋ Delete Booking</a>
                <a href="contact.php">⚙ Settings</a>
            </div>
            <div style="margin-top:22px;padding:16px;background:#faf8f3;border-radius:10px">
                <div style="font-size:12px;color:#777">Hotel Status</div>
                <div style="font-size:18px;font-weight:bold;margin-top:5px"><span style="color:#4c8a55">●</span> Online &nbsp; <small style="font-size:11px;color:#888">System running normally</small></div>
            </div>
        </div>
    </section>

    <div class="footer">© <?php echo date('D-M-Y'); ?> The Royal Hotel · Admin Panel</div>
</main>

</body>
</html>
