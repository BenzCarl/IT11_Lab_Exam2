<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
require('db.php');

if (isset($_POST['message'])) {
    $msg = mysqli_real_escape_string($con, $_POST['message']);
    $user = $_SESSION['username'];
    $time = date("Y-m-d H:i:s");

    mysqli_query($con, 
        "INSERT INTO messages (username, message, time_sent)
         VALUES('$user', '$msg', '$time')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Messaging</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form">
<h1>Messages</h1>

<form method="POST">
    <input type="text" name="message" placeholder="Enter message" required>
    <input type="submit" value="Send">
</form>

<h2>Chat Messages:</h2>
<?php
$result = mysqli_query($con, "SELECT * FROM messages ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><b>{$row['username']}:</b> {$row['message']} <br><small>{$row['time_sent']}</small></p><hr>";
}
?>
</div>
</body>
</html>
