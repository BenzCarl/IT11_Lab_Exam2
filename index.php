<?php
session_start();
require('db.php');

// Redirect if not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];

// Handle message POST
if (isset($_POST['message'])) {
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $time_sent = date("Y-m-d H:i:s");

    $query = "INSERT INTO messages (username, message, time_sent)
              VALUES ('$username', '$message', '$time_sent')";
    mysqli_query($con, $query);
}

// Retrieve all messages
$msg_query = "SELECT * FROM messages ORDER BY id DESC";
$msg_result = mysqli_query($con, $msg_query);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Message Board</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form">
    <h1>Welcome, <?php echo $username; ?>!</h1>

    <!-- Logout Button -->
    <p><a href="logout.php" style="color:red;">Logout</a></p>

    <!-- Message Form -->
    <form action="" method="post">
        <input type="text" name="message" placeholder="Type your message..." required />
        <input type="submit" value="Send Message" />
    </form>

    <h2>Messages</h2>

    <!-- Display Messages -->
    <?php while ($row = mysqli_fetch_assoc($msg_result)) { ?>
        <div style="border: 1px solid #ccc; padding: 10px; margin-top: 10px;">
            <strong><?php echo htmlspecialchars($row['username']); ?></strong><br>
            <span><?php echo htmlspecialchars($row['message']); ?></span><br>
            <small><?php echo $row['time_sent']; ?></small>
        </div>
    <?php } ?>

</div>

</body>
</html>
