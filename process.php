<?php

// Reading form data using POST method

$name = $_POST['username'];
$email = $_POST['email'];
$age = $_POST['age'];

// Displaying the data

echo "<h2>Submitted Details</h2>";

echo "Name: " . $name . "<br>";
echo "Email: " . $email . "<br>";
echo "Age: " . $age . "<br>";
echo "Welcome";

?>