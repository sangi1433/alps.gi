<?php

include "config.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$course = $_POST['course'];
$message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO enquiry (name, phone, email, course, message) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $phone, $email, $course, $message);

if ($stmt->execute()) {

    $text = "*ALPS Robotics Institute - New Enquiry*

Name : $name
Phone : $phone
Email : $email
Course : $course
Message : $message";

    $url = "https://wa.me/917806953288?text=" . urlencode($text);

    header("Location: " . $url);
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>