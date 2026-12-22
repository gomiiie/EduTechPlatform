<?php

session_start();

$errors = array();

if (isset($_POST["submit"])) {

    $role = trim($_POST["role"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pw = $_POST["password"] ?? "";

    $types = ["Student", "Instructor", "Admin", "Customer Support"];

    if (empty($role)) {
        $errors[] = "Please select a user type";
    } elseif (!in_array($role, $types)) {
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
        $_SESSION["role"] = $role;
        $_SESSION["email"] = $email;

        if ($userType === "Student") {
            header("Location: ../../student/view/dashboard_student.php");
        } else {
            header("Location: login_success_message.html");
        }
        exit;
    }
}
?>