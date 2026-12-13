<?php

$errors = array();

if (isset($_POST["submit"])) {

    $userType = trim($_POST["userType"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pw = $_POST["password"] ?? "";

    $types = ["Student", "Instructor", "Admin", "Customer Support"];

    if (empty($userType)) {
        $errors[] = "Please select a user type";
    } elseif (!in_array($userType, $types)) {
        $errors[] = "Invalid user type";
    }

    if (empty($email)) {
        $errors[] = "Email cannot be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be valid and contain a .com domain";
    }

    if (empty($pw)) {
        $errors[] = "Password cannot be empty";
    }
    elseif (strlen($pw) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }

    if (empty($errors)) {
        header("Location: login_success_message.html");
    }
}
?>