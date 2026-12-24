<?php
include __DIR__ . "/../model/login_db.php";

session_start();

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

    // the email goes straight into SQL, so these characters are not allowed
    if (str_contains($email, "'") || str_contains($email, "\\")) {
        $errors[] = "Email cannot contain ' or \\";
    }

    if (empty($errors)) {
        // role value saved in the database for each user type
        $roles = ["Student" => "student", "Instructor" => "instructor", "Admin" => "admin", "Customer Support" => "support"];

        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $role = $mydb->checkLogin($conobj, "user", $email, $pw);
        $conobj->close();

        if ($role !== $roles[$userType]) {
            $errors[] = "Invalid user type, email or password";
        } else {
            $_SESSION["role"] = $userType;
            $_SESSION["email"] = $email;

            if ($userType === "Student") {
                header("Location: ../../student/view/dashboard_student.php");
            } elseif ($userType === "Instructor") {
                header("Location: ../../instructor/view/instructor_dashboard.php");
            } else {
                header("Location: login_success_message.html");
            }
            exit;
        }
    }
}
?>
