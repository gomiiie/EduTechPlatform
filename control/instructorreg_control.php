<?php
include __DIR__ . "/../model/instructor_db.php";
session_start();

$errors = array();
$takenUsernames = array("admin", "instructor", "teacher", "customer_support");

if (isset($_POST["submit"])) {

    $email = trim($_POST["email"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $pw = $_POST["password"] ?? "";
    $cpw = $_POST["confirm_password"] ?? "";
    $name = trim($_POST["name"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $present = trim($_POST["present_address"] ?? "");
    $permanent = trim($_POST["permanent_address"] ?? "");
    $portfolio = trim($_POST["portfolio"] ?? "");
    $cv = $_FILES["cv"]["name"] ?? "";
    $certificate = $_FILES["certificate"]["name"] ?? "";


    // Email
    if (empty($email)) {
        $errors[] = "Email cannot be empty";
    }
    elseif (preg_match("/[A-Z]/", $email)) {
        $errors[] = "Email must be in lowercase letters";
    }
    elseif (!preg_match("/^[a-z0-9._-]+@[a-z0-9-]+\.[a-z]{3,}$/", $email)) {
        $errors[] = "Enter a valid email address (e.g. lipu@email.com)";
    }

    // Username
    if (empty($username)) {
        $errors[] = "Username cannot be empty";
    }
    elseif (strlen($username) < 4 || strlen($username) > 20) {
        $errors[] = "Username must be 4 to 20 characters";
    }
    elseif (!preg_match("/^[A-Za-z][A-Za-z0-9_]*$/", $username)) {
        $errors[] = "Username must start with a letter and use only letters, numbers and _";
    }
    else {
        foreach ($takenUsernames as $taken) {
            if (preg_match("/^" . $taken . "$/i", $username)) {
                $errors[] = "This username is already taken";
            }
        }
    }

    // Password
    if (empty($pw)) {
        $errors[] = "Password cannot be empty";
    }
    elseif (strlen($pw) < 8) {
        $errors[] = "Password is too weak: use at least 8 characters";
    }
    elseif (!preg_match("/[a-z]/", $pw) || !preg_match("/[A-Z]/", $pw) || !preg_match("/[0-9]/", $pw) || !preg_match("/[^A-Za-z0-9]/", $pw)) {
        $errors[] = "Password is too weak: use 1 lowercase, 1 uppercase, 1 number and 1 special character";
    }
   
    elseif (preg_match("/^[A-Za-z][A-Za-z0-9_]*$/", $username) && preg_match("/" . $username . "/i", $pw)) {
        $errors[] = "Password can not be your username";
    }

    // Confirm password
    if (empty($cpw)) {
        $errors[] = "Please confirm your password";
    }
    elseif (strcmp($pw, $cpw) !== 0) {
        $errors[] = "Passwords do not match";
    }

    // Full name
    if (empty($name)) {
        $errors[] = "Full name cannot be empty";
    }
    elseif (!preg_match("/^[A-Za-z. ]+$/", $name)) {
        $errors[] = "Name should contain only letters";
    }

    //dob
    if ($dob !== "") {
        if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/", $dob) || strcmp($dob, "1940-01-01") < 0) {
            $errors[] = "Enter a valid date of birth";
        }
        elseif (strcmp($dob, "2009-01-01") >= 0) {
            $errors[] = "Instructor must be at least 18 years old";
        }
    }

    // Phone (optional)
    if ($phone !== "") {
        if (!preg_match("/^\+880 1[0-9]+$/", $phone)) {
            $errors[] = "Phone must be like +880 1XXXXXXXXX (digits only after +880 1)";
        }
        elseif (strlen($phone) < 15 || strlen($phone) > 17) {
            $errors[] = "Phone must have 13 to 15 digits in total";
        }
    }

    //Present address (optional)
    if ($present !== "" && strlen($present) < 10) {
        $errors[] = "Present address must be at least 10 characters";
    }
    elseif (strlen($present) > 200) {
        $errors[] = "Present address must not be more than 200 characters";
    }

    //Permanent address (optional)
    if ($permanent !== "" && strlen($permanent) < 10) {
        $errors[] = "Permanent address must be at least 10 characters";
    }
    elseif (strlen($permanent) > 200) {
        $errors[] = "Permanent address must not be more than 200 characters";
    }

    //Portfolio/LinkedIn link (optional)
    if ($portfolio !== "" && !preg_match("/^https?:\/\/[A-Za-z0-9.-]+\.[A-Za-z]{2,}(\/.*)?$/", $portfolio)) {
        $errors[] = "Enter a valid link starting with http:// or https://";
    }

    // the model puts text straight into SQL, so these characters are not allowed
    foreach ([$present, $permanent] as $text) {
        if (str_contains($text, "'") || str_contains($text, "\\")) {
            $errors[] = "Address cannot contain ' or \\";
            break;
        }
    }

    //CV
    if (empty($cv)) {
        $errors[] = "CV is required";
    }
    elseif (!preg_match("/\.(pdf|doc|docx)$/i", $cv)) {
        $errors[] = "CV must be a PDF or Word file";
    }

    //Certificate
    if (empty($certificate)) {
        $errors[] = "Certificate is required";
    }
    elseif (!preg_match("/\.(doc|docx|pdf|jpg|jpeg|png|HEIC)$/i", $certificate)) {
        $errors[] = "Certificate must be a PDF, DOCX, DOC, JPG, PNG or HEIC file";
    }

    //Term 
    if (!isset($_POST["terms"])) {
        $errors[] = "You must agree to the Terms and Conditions";
    }

    if (empty($errors)) {
        // ---- save in the database (model) ----
        $mydb = new mydb();
        $conobj = $mydb->openConn();

        if ($mydb->exists($conobj, "user", $email)) {
            $errors[] = "This email is already registered";
        }
        else {
            // save the uploaded files in the uploads folder
            move_uploaded_file($_FILES["cv"]["tmp_name"], "../../uploads/cv_" . time() . basename($cv));
            move_uploaded_file($_FILES["certificate"]["tmp_name"], "../../uploads/cert_" . time() . basename($certificate));

            $gender = strtolower(trim($_POST["gender"] ?? ""));
            $saved = $mydb->register($conobj, "user", $name, $email, password_hash($pw, PASSWORD_DEFAULT), $dob, $phone, $gender, $present, $permanent, $portfolio);

            if ($saved) {
                $mydb->closeConn($conobj);
                header("Location: ../../commonui/view/login.php");
                exit;
            }
            else {
                $errors[] = "Registration failed. Please try again";
            }
        }
        $mydb->closeConn($conobj);
    }
}
?>
