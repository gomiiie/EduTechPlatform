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

$full_name = $user["full_name"];
$email = $user["email"];
$courseList = ["Web Development Basic", "C# Basic", "Java Basic", "Introduction to Networking"];
$errors = array();
$edit_id = $announce_course = $announce_message = "";

// DELETE
if (isset($_POST["delete_announcement"])) {
    $id = (int)($_POST["announce_id"] ?? 0);
    $mydb->deleteAnnouncement($conobj, "instructor_announcement", $id, $user["id"]);
    $_SESSION["message"] = "Announcement deleted.";
    header("Location: instructor_dashboard.php#announcements");
    exit;
}

// CREATE and UPDATE
if (isset($_POST["add_announcement"]) || isset($_POST["update_announcement"])) {
    $announce_course = trim($_POST["announce_course"] ?? "");
    $announce_message = trim($_POST["announce_message"] ?? "");
    if (isset($_POST["update_announcement"])) {
        $edit_id = (int)($_POST["announce_id"] ?? 0);
    }

    if (!in_array($announce_course, $courseList)) {
        $errors[] = "Please select a course";
    }
    if ($announce_message === "") {
        $errors[] = "Message cannot be empty";
    } elseif (strlen($announce_message) > 300) {
        $errors[] = "Message must not be more than 300 characters";
    } elseif (str_contains($announce_message, "'") || str_contains($announce_message, "\\")) {
        $errors[] = "Message cannot contain ' or \\";
    }

    if (empty($errors)) {
        if ($edit_id === "") {
            $saved = $mydb->addAnnouncement($conobj, "instructor_announcement", $user["id"], $announce_course, $announce_message);
            $done = "Announcement posted.";
        } else {
            $saved = $mydb->updateAnnouncement($conobj, "instructor_announcement", $announce_course, $announce_message, $edit_id, $user["id"]);
            $done = "Announcement updated.";
        }
        if ($saved) {
            $_SESSION["message"] = $done;
            header("Location: instructor_dashboard.php#announcements");
            exit;
        }
        $errors[] = "Announcement could not be saved";
    }
}

// load one announcement into the form for editing
if (isset($_GET["edit"])) {
    $row = $mydb->getAnnouncementById($conobj, "instructor_announcement", (int)$_GET["edit"], $user["id"])->fetch_assoc();
    if ($row) {
        $edit_id = $row["id"];
        $announce_course = $row["course"];
        $announce_message = $row["message"];
    }
}

$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

// READ
$announcements = $mydb->getAnnouncements($conobj, "instructor_announcement", $user["id"]);
$mydb->closeConn($conobj);
?>
