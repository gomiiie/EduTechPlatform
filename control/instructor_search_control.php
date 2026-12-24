<?php
// AJAX: returns the sample courses that match the search word, as JSON
include __DIR__ . "/../model/instructor_db.php";
session_start();

$mydb = new mydb();
$conobj = $mydb->openConn();

$user = null;
if (isset($_SESSION["email"])) {
    $user = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"])->fetch_assoc();
}
$mydb->closeConn($conobj);

if (!$user || $user["role"] != "instructor") {
    echo "[]";
    exit;
}

// sample courses (same as the dashboard table)
$samples = [
    ["title" => "Web Development Basic", "category" => "Web Development", "price" => 2500, "lessons" => 24, "students" => 120],
    ["title" => "C# Basic", "category" => "Programming", "price" => 3000, "lessons" => 30, "students" => 95],
    ["title" => "Java Basic", "category" => "Programming", "price" => 4000, "lessons" => 18, "students" => 60],
    ["title" => "Introduction to Networking", "category" => "Networking", "price" => 3500, "lessons" => 20, "students" => 42]
];

$searchkey = trim($_GET["searchkey"] ?? "");
$courses = array();
foreach ($samples as $c) {
    if ($searchkey === "" || stripos($c["title"], $searchkey) !== false || stripos($c["category"], $searchkey) !== false) {
        $courses[] = $c;
    }
}
echo json_encode($courses);
?>
