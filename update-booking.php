<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "Hotel";
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    header("Location: desbord.php");
    exit();
}

$id = (int)$_GET['id'];

/* Get booking */
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, customer_name, room_no, check_in, check_out, members
     FROM booking
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    die("Booking not found");
}

/* Update booking */
if (isset($_POST['update'])) {

    $customer_name = $_POST['customer_name'];
    $new_room = $_POST['room_no'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $members = $_POST['members'];

    $old_room = $booking['room_no'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE booking
         SET customer_name = ?,
             room_no = ?,
             check_in = ?,
             check_out = ?,
             members = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssii",
        $customer_name,
        $new_room,
        $check_in,
        $check_out,
        $members,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        /* Old room available */
        $stmt2 = mysqli_prepare(
            $conn,
            "UPDATE rooms
             SET status = 'Available'
             WHERE room_no = ?"
        );

        mysqli_stmt_bind_param($stmt2, "s", $old_room);
        mysqli_stmt_execute($stmt2);

        /* New room booked */
        $stmt3 = mysqli_prepare(
            $conn,
            "UPDATE rooms
             SET status = 'Booked'
             WHERE room_no = ?"
        );

        mysqli_stmt_bind_param($stmt3, "s", $new_room);
        mysqli_stmt_execute($stmt3);

        header("Location: desbord.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Booking</title>

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f5f3ee;
        color: #222;
    }

    .update-container {
        width: 600px;
        margin: 60px auto;
        background: white;
        padding: 35px 40px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .update-container h2 {
        margin-top: 0;
        margin-bottom: 30px;
        font-size: 30px;
        color: #222;
        border-bottom: 3px solid #d4af37;
        padding-bottom: 12px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #555;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ddd;
        border-radius: 7px;
        font-size: 15px;
        outline: none;
    }

    .form-group input:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 2px rgba(212,175,55,0.15);
    }

    .update-btn {
        width: 100%;
        padding: 13px;
        background: #d4af37;
        color: white;
        border: none;
        border-radius: 7px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }

    .update-btn:hover {
        background: #b8941f;
    }

    .back-btn {
        display: block;
        text-align: center;
        margin-top: 15px;
        padding: 11px;
        border: 1px solid #ddd;
        border-radius: 7px;
        text-decoration: none;
        color: #555;
    }

    .back-btn:hover {
        background: #f5f3ee;
    }

    @media (max-width: 650px) {
        .update-container {
            width: 90%;
            padding: 25px;
            margin: 30px auto;
        }
    }
</style>

</head>

<body>
   <div class="update-container">

    <h2>Update Booking</h2>

    <form method="POST">

        <div class="form-group">
            <label>Guest Name</label>
            <input type="text"
                   name="customer_name"
                   value="<?php echo htmlspecialchars($booking['customer_name']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Room Number</label>
            <input type="text"
                   name="room_no"
                   value="<?php echo htmlspecialchars($booking['room_no']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Check In</label>
            <input type="date"
                   name="check_in"
                   value="<?php echo htmlspecialchars($booking['check_in']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Check Out</label>
            <input type="date"
                   name="check_out"
                   value="<?php echo htmlspecialchars($booking['check_out']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Members</label>
            <input type="number"
                   name="members"
                   value="<?php echo htmlspecialchars($booking['members']); ?>"
                   min="1"
                   required>
        </div>

        <button type="submit" name="update" class="update-btn">
            Update Booking
        </button>

        <a href="desbord.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </form>

</div>

</body>
</html>