<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    // Send to your email
    mail("youraddress@example.com", "New Contact Form Message",
        "Name: $name\nEmail: $email\nMessage: $message");

    echo "Message sent successfully!";
}
?>