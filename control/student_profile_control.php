<?php
include __DIR__ . "/../model/student_db.php";
    session_start();

// do not let the browser keep a copy of logged-in pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$id = $name = $phone = $dob = $email = "";
$mydb = new mydb();
$conobj = $mydb->openConn();

// only a logged-in student can open these pages
$user = null;
if (isset($_SESSION["email"])) {
    $user = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"])->fetch_assoc();
}
if (!$user || $user["role"] != "student") {
    header("Location: ../../commonui/view/login.php");
    exit;
}

if (isset($_POST["update_profile"])) {
    $newName = trim($_POST["full_name"] ?? "");
    $newEmail = trim($_POST["email"] ?? "");
    $newDob = trim($_POST["dob"] ?? "");
    $newPhone = trim($_POST["phone"] ?? "");

    $current = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
    $currentUser = $current->fetch_assoc();

    if ($newName === "" || $newEmail === "") {
        $profileError = "Name and email are required.";
    } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $profileError = "Enter a valid email address.";
    } elseif ($mydb->emailTakenByOther($conobj, "user", $newEmail, $currentUser["id"])) {
        $profileError = "That email is already in use.";
    } elseif ($mydb->updateStudent($conobj, "user", $newName, $newEmail, $newDob, $newPhone, $currentUser["id"])) {
        $_SESSION["email"] = $newEmail;
        $profileMessage = "Profile updated.";
    } else {
        $profileError = "Profile could not be updated.";
    }
}

if (isset($_POST["change_password"])) {
    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $current = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
    $currentUser = $current->fetch_assoc();

    if (!password_verify($currentPassword, $currentUser["password"])) {
        $profileError = "Current password is incorrect.";
    } elseif (strlen($newPassword) < 8) {
        $profileError = "New password must be at least 8 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $profileError = "New passwords do not match.";
    } elseif ($mydb->updatePassword($conobj, "user", password_hash($newPassword, PASSWORD_DEFAULT), $currentUser["id"])) {
        $profileMessage = "Password changed.";
    } else {
        $profileError = "Password could not be changed.";
    }
}

$result = $mydb->getUserByEmail($conobj,"user",$_SESSION["email"]);
if ($result->num_rows > 0)
{
    while ($row = $result->fetch_assoc()) {
        $id = $row["id"];
        $name = $row["full_name"];
        $email = $row["email"];
        $phone = $row["phone"];
        $dob = $row["dob"];

    }
}
else 
{
    echo "No user found";
}
?>