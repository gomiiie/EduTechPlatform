<?php

$errors = array();
$departments = ["Operations", "Content", "Finance"];

if (isset($_POST["submit"])) {

    $fullName   = trim($_POST["fullName"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $pw         = $_POST["password"] ?? "";
    $cpw        = $_POST["confirmPassword"] ?? "";
    $adminId    = trim($_POST["adminId"] ?? "");
    $department = $_POST["department"] ?? "";
    $accessCode = trim($_POST["accessCode"] ?? "");

    if ($fullName === "") {
        $errors[] = "Full Name cannot be empty";
    } elseif (!preg_match("/^[A-Za-z\s]+$/", $fullName)) {
        $errors[] = "Full Name should contain only letters and spaces";
    } elseif (strlen($fullName) < 3 || strlen($fullName) > 40) {
        $errors[] = "Full Name length must be between 3 and 40 characters";
    }

    if ($email === "") {
        $errors[] = "Email cannot be empty";
    } elseif ($email !== strtolower($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be valid and entirely lowercase";
    }

    if ($pw === "") {
        $errors[] = "Password cannot be empty";
    } elseif (
        strlen($pw) < 6
        || !preg_match("/\d/", $pw)
        || !preg_match("/[A-Z]/", $pw)
        || !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $pw)
    ) {
        $errors[] = "Password must be 6+ chars with 1 number, 1 uppercase, and 1 special char";
    }

    if ($cpw === "" || $pw !== $cpw) {
        $errors[] = "Passwords do not match";
    }

    if ($adminId === "") {
        $errors[] = "Admin ID cannot be empty";
    } elseif (!preg_match("/^ADM-\d{4}$/", $adminId)) {
        $errors[] = "Admin ID must match pattern like ADM-1234";
    }

    if ($department === "") {
        $errors[] = "Please select a department";
    } elseif (!in_array($department, $departments)) {
        $errors[] = "Invalid department";
    }

    if ($accessCode === "") {
        $errors[] = "Access code cannot be empty";
    } elseif (!preg_match("/^[A-Za-z0-9]{8}$/", $accessCode)) {
        $errors[] = "Access code must be exactly 8 characters (letters and digits only)";
    }

    if (empty($errors)) {
        header("Location: ../../commonui/view/admin_success_message.html");
        exit;
    }
}
?>