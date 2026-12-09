
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: admin.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "hotel");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$notice = "";

if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM massages WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $notice = mysqli_stmt_affected_rows($stmt) > 0
        ? "Message deleted successfully!"
        : "Message not found.";

    mysqli_stmt_close($stmt);
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM massages ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages | The Royal Hotel Admin</title>

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#f5f3ee;color:#171717}
.layout{display:flex;min-height:100vh}
.sidebar{width:267px;flex:0 0 267px;background:#151515;color:#eee;padding:27px 19px;display:flex;flex-direction:column}
.brand{text-align:center;color:#d8b333;font-size:23px;font-weight:800;letter-spacing:1px;line-height:1.2;padding:0 0 24px;border-bottom:1px solid #393939}
.brand small{display:block;color:#aaa;font-size:12px;font-weight:400;letter-spacing:2px;margin-top:8px}
.nav{padding-top:23px}
.nav a{display:block;color:#ddd;text-decoration:none;padding:15px 17px;border-radius:10px;margin-bottom:5px;font-size:15px}
.nav a:hover,.nav a.active{background:#d9b331;color:#111;font-weight:700}
.logout{margin-top:auto;display:block;text-align:center;text-decoration:none;color:#d9b331;border:1px solid #d9b331;border-radius:10px;padding:15px;font-weight:700}
.main{flex:1;min-width:0;padding:29px 36px}
.topbar{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:30px}
.page-title{font-size:30px;font-weight:700;margin:0}
.page-title span{color:#d5ae2f}
.subtitle{color:#777;margin:7px 0 0;font-size:14px}
.login-info{background:#fff;border:1px solid #e9e1d6;border-radius:13px;padding:13px 17px;box-shadow:0 5px 18px #00000008;font-size:14px}
.login-info strong{color:#ad810b}
.panel{background:#fff;border:1px solid #e9e1d6;border-radius:17px;padding:24px;box-shadow:0 8px 22px #00000008;min-height:390px}
.panel-head{display:flex;justify-content:space-between;align-items:center;gap:14px;margin-bottom:20px}
.panel h2{font-size:21px;margin:0}
.back-link{color:#a87900;text-decoration:none;font-size:14px;font-weight:700;white-space:nowrap}
.back-link:hover{text-decoration:underline}
.notice{margin:0 0 14px;color:#218838;font-weight:600}
.table-wrap{width:100%;overflow-x:auto}
table{width:100%;border-collapse:collapse;background:#fff}
thead th{background:#faf8f4;color:#77716a;padding:14px 14px;text-align:left;font-size:14px;font-weight:700;white-space:nowrap}
tbody td{padding:15px 14px;border-bottom:1px solid #f0ede7;text-align:left;vertical-align:top;overflow-wrap:anywhere;font-size:14px}
tbody tr:hover{background:#fffdf9}
.action-form{display:inline-block;margin:0}
button{border:0;border-radius:8px;background:#e83245;color:#fff;padding:10px 16px;font-weight:700;cursor:pointer}
button:hover{background:#c82333}
.empty-row{text-align:center;color:#777;padding:30px}
.message-cell{min-width:180px;max-width:360px;white-space:pre-wrap}
@media(max-width:900px){.sidebar{width:210px;flex-basis:210px}.main{padding:22px 18px}.topbar{align-items:flex-start;flex-direction:column}}
@media(max-width:600px){.layout{display:block}.sidebar{width:100%;min-height:auto}.nav{display:flex;flex-wrap:wrap;padding-top:12px}.nav a{padding:10px}.logout{margin-top:12px}.main{padding:18px 10px}.panel{padding:16px}.page-title{font-size:25px}}
</style>

</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">THE ROYAL<br>HOTEL<small>ADMIN PANEL</small></div>
        <nav class="nav">
            <a href="desbord.php">⌂ &nbsp; Dashboard</a>
            <a href="rooms.php">▣ &nbsp; Rooms</a>
            <a href="booking.php">▤ &nbsp; Bookings</a>
            <a href="admin-users.php" >♟ &nbsp; Users</a>
            <a href="admin-messages.php" class="active">✉ &nbsp; Messages</a>
        </nav>
        <a class="logout" href="logout.php">↪ &nbsp; Logout</a>
    </aside>
    <main class="main">
        <header class="topbar">
            <div>
                <h1 class="page-title">Admin <span>Messages</span></h1>
                <p class="subtitle">Manage your hotel from one place.</p>
            </div>
            <div class="login-info">Logged in as <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong></div>
        </header>
        <section class="panel">
            <div class="panel-head">
                <h2>Contact Messages</h2>
               
            </div>
            <p class="notice"><?php echo htmlspecialchars($notice); ?></p>
            <div class="table-wrap"><table>
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php if ($result && mysqli_num_rows($result) > 0) { ?>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo (int)$row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['subject']); ?></td>
    <td class="message-cell"><?php echo nl2br(htmlspecialchars($row['massage'])); ?></td>
    <td>
        <form class="action-form" method="post"
          onsubmit="return confirm('Delete this message?');">
            <input type="hidden" name="delete_id"
              value="<?php echo (int)$row['id']; ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php } ?>

<?php } else { ?>
<tr>
    <td colspan="7">No messages found.</td>
</tr>
<?php } ?>

</tbody>
</table></div>
        </section>
    </main>
</div>
</body>
</html>
