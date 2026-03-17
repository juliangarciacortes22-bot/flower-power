<?php
// backend/register.php

$conn = mysqli_connect("localhost", "root", "", "fp");
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $first_name = isset($_POST["First_Name"]) ? trim($_POST["First_Name"]) : "";
  $last_name  = isset($_POST["last_Name"])  ? trim($_POST["last_Name"])  : "";
  $gender     = isset($_POST["gender"])     ? trim($_POST["gender"])     : "";
  $email      = isset($_POST["EMAIL"])      ? trim($_POST["EMAIL"])      : "";
  $phone      = isset($_POST["Phone"])      ? trim($_POST["Phone"])      : "";
  $pass       = isset($_POST["password"])   ? trim($_POST["password"])   : "";

  if ($first_name === "" || $last_name === "" || $gender === "" || $email === "" || $phone === "" || $pass === "") {
    echo "<h2 style='text-align:center;margin-top:40px;color:red;'>Please fill in all fields.</h2>";
    echo "<p style='text-align:center;'><a href='../register.html'>Go back</a></p>";
    exit;
  }

  // Basic safety
  $first_name = mysqli_real_escape_string($conn, $first_name);
  $last_name  = mysqli_real_escape_string($conn, $last_name);
  $gender     = mysqli_real_escape_string($conn, $gender);
  $email      = mysqli_real_escape_string($conn, $email);
  $phone      = mysqli_real_escape_string($conn, $phone);
  $pass       = mysqli_real_escape_string($conn, $pass);

  // Insert into your existing table: rf
  $sql = "INSERT INTO rf (First_Name, last_Name, gender, EMAIL, Phone, password)
          VALUES ('$first_name', '$last_name', '$gender', '$email', '$phone', '$pass')";

  if (mysqli_query($conn, $sql)) {
    echo "<h2 style='text-align:center;margin-top:40px;color:green;'>Registered Successfully! ✅</h2>";
    echo "<p style='text-align:center;'>Redirecting to login...</p>";
    echo "<script>
            setTimeout(function() {
              window.location.href = '../login.html';
            }, 1500);
          </script>";
  } else {
    echo "<h2 style='text-align:center;margin-top:40px;color:red;'>Error saving data ❌</h2>";
    echo "<p style='text-align:center;'>" . mysqli_error($conn) . "</p>";
    echo "<p style='text-align:center;'><a href='../register.html'>Go back</a></p>";
  }

  mysqli_close($conn);

} else {
  header("Location: ../register.html");
  exit;
}
?>
