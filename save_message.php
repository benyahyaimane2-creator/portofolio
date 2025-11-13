<?php
$conn = new mysqli("localhost", "root", "", "portfolio_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
if ($conn->query($sql) === TRUE) {
  echo "<p>Message saved successfully!</p>";
  echo "<a href='contact.html'>Go back</a>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>

