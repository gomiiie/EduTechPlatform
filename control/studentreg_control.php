<?php

$nameErr = $pwErr = $emailErr = $phoneErr = $dobErr = "";
$errors = array();

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["age"] ?? "");
    $pw = trim($_POST["passowrd"] ?? "");
    $cpw = trim($_POST["cpassowrd"] ?? "");
    $email = trim($_POST["email"] ?? "");
    


    $int = [];
    if (isset($_POST["intP"])) $int[] = "Programming";
    if (isset($_POST["intD"])) $int[] = "Design";
    if (isset($_POST["intB"])) $int[] = "Business";
    if (isset($_POST["intS"])) $int[] = "Science";




    if (empty($name)) {
        $errors[] = "Name must not be empty or contain only spaces.";    
    }    
    elseif (!ctype_alpha($name)) {
        $errors[] = "Name must contain only English characters.";
    }

    if (!ctype_digit($phone)) {
        $errors[] = "Phone must only contain numbers";
    }
    elseif (!preg_match("/^01/", $phone)) {
        $errors[] = "Phone number must start with 01";
    }

    if (empty($dob)) {
        $errors[] = "Date of birth cannot be empty.";
    } else {
        $year  = substr($dob, 0, 4);   
        $month = substr($dob, 5, 2);  
        $day   = substr($dob, 8, 2); 

        if (!checkdate($month, $day, $year)) {
            $errors["dob"] = "Invalid date";
        } elseif (date("Y") - $year < 13) {
            $errors[] = "You must be at least 13 years old";
        }
    }
    
    if (empty($email)) {
        $errors[] = "Email cannot be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be valid";
    }

    if (empty($pw)) {
        $errors[] = "Password cannot be empty";
    }
    elseif (str_contains($pw, " ")) {
        $errors[] = "Password cannot contain spaces";
    }
    
    if (empty($cpw)) {
        $errors[] = "Confirm password cannot be empty";
    }
    elseif ($pw !== $cpw) {
        $errors[] = "Confirm password doesn't match";
    }

    if (empty($int)) {
        $errors[] = "Please select at least one interest";
    }

    

    if (empty($errors)) {
        header("Location: ../../commonui/view/login_success_message.html");
    }
}
?>