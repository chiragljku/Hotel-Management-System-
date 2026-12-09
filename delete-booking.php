<?php
 session_start();
 
$host = "localhost";
$username = "root";
$password = "";
$database = "Hotel";
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // પહેલા bookingમાંથી room number મેળવો
    $stmt = mysqli_prepare(
        $conn,
        "SELECT room_no FROM booking WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $booking = mysqli_fetch_assoc($result);

    if ($booking) {

        $room_no = $booking['room_no'];

        // Booking delete
        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM booking WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        // Room ફરી Available
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE rooms SET status = 'Available'
             WHERE room_no = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $room_no);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: desbord.php");
exit();

?>
