<?php
include __DIR__ . "/../model/instructor_db.php";
session_start();

// do not let the browser keep a copy of logged-in pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$mydb = new mydb();
$conobj = $mydb->openConn();

$user = null;
if (isset($_SESSION["email"])) {
    $user = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"])->fetch_assoc();
}
if (!$user || $user["role"] != "instructor") {
    header("Location: ../../commonui/view/login.php");
    exit;
}

$id = $full_name = $email = $gender = $dob = $phone = $address = $permanent_address = $portfolio_link = "";
$errors = array();

// UPDATE my profile
if (isset($_POST["update_profile"])) {
    $current = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
    $currentUser = $current->fetch_assoc();

    $full_name = trim($_POST["full_name"] ?? "");
    $gender = strtolower(trim($_POST["gender"] ?? ""));
    $dob = trim($_POST["dob"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $permanent_address = trim($_POST["permanent_address"] ?? "");
    $portfolio_link = trim($_POST["portfolio_link"] ?? "");

    if (empty($full_name)) {
        $errors[] = "Full name cannot be empty";
    } elseif (!preg_match("/^[A-Za-z. ]+$/", $full_name)) {
        $errors[] = "Name should contain only letters";
    }

    if ($gender !== "" && $gender !== "male" && $gender !== "female") {
        $errors[] = "Invalid gender";
    }

    if ($dob !== "") {
        if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/", $dob) || strcmp($dob, "1940-01-01") < 0) {
            $errors[] = "Enter a valid date of birth";
        } elseif (strcmp($dob, "2009-01-01") >= 0) {
            $errors[] = "Instructor must be at least 18 years old";
        }
    }

    if ($phone !== "") {
        if (!preg_match("/^\+880 1[0-9]+$/", $phone)) {
            $errors[] = "Phone must be like +880 1XXXXXXXXX";
        } elseif (strlen($phone) < 15 || strlen($phone) > 17) {
            $errors[] = "Phone must have 13 to 15 digits in total";
        }
    }

    if ($address !== "" && (strlen($address) < 10 || strlen($address) > 200)) {
        $errors[] = "Present address must be 10 to 200 characters";
    }
    if ($permanent_address !== "" && (strlen($permanent_address) < 10 || strlen($permanent_address) > 200)) {
        $errors[] = "Permanent address must be 10 to 200 characters";
    }

    if ($portfolio_link !== "" && !preg_match("/^https?:\/\/[A-Za-z0-9.-]+\.[A-Za-z]{2,}(\/.*)?$/", $portfolio_link)) {
        $errors[] = "Enter a valid link starting with http:// or https://";
    }

    // the model puts text straight into SQL, so these characters are not allowed
    foreach ([$address, $permanent_address] as $text) {
        if (str_contains($text, "'") || str_contains($text, "\\")) {
            $errors[] = "Address cannot contain ' or \\";
            break;
        }
    }

    if (empty($errors)) {
        $result = $mydb->updateInstructor($conobj, "user", $full_name, $dob, $phone, $gender, $address, $permanent_address, $portfolio_link, $currentUser["id"]);
        if ($result) {
            $profileMessage = "Profile updated.";
        } else {
            $errors[] = "Profile could not be updated";
        }
    }
}
if (isset($_POST["change_password"])) {
    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $current = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
    $currentUser = $current->fetch_assoc();

    if (!password_verify($currentPassword, $currentUser["password"])) {
        $errors[] = "Current password is incorrect.";
    } elseif (strlen($newPassword) < 8 || !preg_match("/[a-z]/", $newPassword) || !preg_match("/[A-Z]/", $newPassword) || !preg_match("/[0-9]/", $newPassword) || !preg_match("/[^A-Za-z0-9]/", $newPassword)) {
        $errors[] = "New password needs 8+ characters with 1 lowercase, 1 uppercase, 1 number and 1 special character.";
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = "New passwords do not match.";
    } elseif ($mydb->updatePassword($conobj, "user", password_hash($newPassword, PASSWORD_DEFAULT), $currentUser["id"])) {
        $profileMessage = "Password changed.";
    } else {
        $errors[] = "Password could not be changed.";
    }
}

if (isset($_POST["update_email"])) {
    $newEmail = trim($_POST["new_email"] ?? "");

    if (!preg_match("/^[a-z0-9._-]+@[a-z0-9-]+\.[a-z]{3,}$/", $newEmail)) {
        $errors[] = "Enter a valid lowercase email address.";
    } elseif ($mydb->emailTakenByOther($conobj, "user", $newEmail, $user["id"])) {
        $errors[] = "That email is already in use.";
    } elseif ($mydb->updateEmail($conobj, "user", $newEmail, $user["id"])) {
        $_SESSION["email"] = $newEmail;
        $profileMessage = "Email updated.";
    } else {
        $errors[] = "Email could not be updated.";
    }
}

if (isset($_POST["delete_account"])) {
    $current = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
    $currentUser = $current->fetch_assoc();

    if (!password_verify($_POST["delete_password"] ?? "", $currentUser["password"])) {
        $errors[] = "Password is incorrect. Account was not deleted.";
    } elseif ($mydb->deleteInstructor($conobj, "user", $currentUser["id"])) {
        $mydb->closeConn($conobj);
        session_destroy();
        header("Location: ../../commonui/view/login.php");
        exit;
    } else {
        $errors[] = "Account could not be deleted.";
    }
}

// READ my profile (saved values)
$result = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["id"];
        $full_name = $row["full_name"];
        $email = $row["email"];
        $gender = $row["gender"];
        $dob = $row["dob"];
        $phone = $row["phone"];
        $address = $row["address"];
        $permanent_address = $row["permanent_address"];
        $portfolio_link = $row["portfolio_link"];
    }
} else {
    echo "No user found";
}
$mydb->closeConn($conobj);
?>
