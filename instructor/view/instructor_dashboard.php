<?php include "../../control/instructor_announcement_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> EduTech Platform - Instructor Dashboard </title>
<link rel="stylesheet" href="../../css/instructor_dashboard.css">
</head>
<body id="top">

<header id="top-bar">
 <h1 class="logo"> EduTech </h1>
 <nav class="main-nav">
  <a class="nav-link active" href="#overview"> Overview </a>
  <a class="nav-link" href="#my-courses"> My Courses </a>
  <a class="nav-link" href="#students"> Students </a>
  <a class="nav-link" href="#quiz-scores"> Quiz Scores </a>
  <a class="nav-link" href="#announcements"> Announcements </a>
 </nav>
 <a class="nav-link" href="../../control/logout_control.php"> Logout </a>
</header>

<div class="layout">

 <aside class="sidebar">

  <div class="card profile" align="center">
   <div class="avatar">
    <?php echo htmlspecialchars(strtoupper(substr($full_name, 0, 1))); ?>
    <span class="badge"> 4 </span>
   </div>
   <div class="profile-name"> <?php echo htmlspecialchars($full_name); ?> </div>
   <div class="profile-title"> Instructor </div>
   <p> <?php echo htmlspecialchars($email); ?> </p>
   <a class="btn btn-small" href="instructor_profile.php"> Edit Profile </a>
  </div>

  <div class="card" id="quick-actions">
   <h3> Quick Actions </h3>
   <button class="btn" type="button"> Add Lesson </button>
   <button class="btn" type="button"> Create Quiz </button>
   <a class="btn btn-secondary" href="../../commonui/view/homepage.php"> Go to Home Page </a>
  </div>

 </aside>

 <main class="content">

  <span class="anchor" id="overview"></span>
  <div class="card">
   <h2> Instructor Dashboard </h2>
   <p> Welcome back, <?php echo htmlspecialchars($full_name); ?>. Here is a summary of your courses, students and quizzes. </p>
  </div>

  <div class="stats">
   <div class="stat-card" align="center">
    <div class="stat-number"> 4 </div>
    <div class="stat-label"> Courses </div>
   </div>
   <div class="stat-card" align="center">
    <div class="stat-number"> 317 </div>
    <div class="stat-label"> Students </div>
   </div>
   <div class="stat-card" align="center">
    <div class="stat-number"> 9 </div>
    <div class="stat-label"> Quizzes </div>
   </div>
   <div class="stat-card" align="center">
    <div class="stat-number"> 78% </div>
    <div class="stat-label"> Average Score </div>
   </div>
  </div>

  <span class="anchor" id="my-courses"></span>
  <div class="card">
   <h3> My Courses </h3>
   <p> Search: <input class="field" type="text" id="searchkey" placeholder="Type a title or category" size="30"> </p>
   <div class="table-wrap">
    <table class="data-table" id="course_table">
     <tr>
      <th> Title </th>
      <th> Category </th>
      <th> Price (BDT) </th>
      <th> Lessons </th>
      <th> Students </th>
      <th> Actions </th>
     </tr>
     <tr>
      <td> Web Development Basic </td>
      <td> Web Development </td>
      <td> 2500 </td>
      <td> 24 </td>
      <td> 120 </td>
      <td> <button class="btn btn-small" type="button"> View </button> </td>
     </tr>
     <tr>
      <td> C# Basic </td>
      <td> Programming </td>
      <td> 3000 </td>
      <td> 30 </td>
      <td> 95 </td>
      <td> <button class="btn btn-small" type="button"> View </button> </td>
     </tr>
     <tr>
      <td> Java Basic </td>
      <td> Programming </td>
      <td> 4000 </td>
      <td> 18 </td>
      <td> 60 </td>
      <td> <button class="btn btn-small" type="button"> View </button> </td>
     </tr>
     <tr>
      <td> Introduction to Networking </td>
      <td> Networking </td>
      <td> 3500 </td>
      <td> 20 </td>
      <td> 42 </td>
      <td> <button class="btn btn-small" type="button"> View </button> </td>
     </tr>
    </table>
   </div>
  </div>

  <span class="anchor" id="students"></span>
  <div class="card">
   <h3> Enrolled Students </h3>
   <div class="table-wrap">
    <table class="data-table">
     <tr>
      <th> Student </th>
      <th> Email </th>
      <th> Course </th>
      <th> Enrolled On </th>
     </tr>
     <tr>
      <td> Tanvir Ahmed </td>
      <td> tanvir@example.com </td>
      <td> Web Development Basic </td>
      <td> 2026-09-12 </td>
     </tr>
     <tr>
      <td> Nusrat Jahan </td>
      <td> nusrat@example.com </td>
      <td> C# Basic </td>
      <td> 2026-09-15 </td>
     </tr>
     <tr>
      <td> Imran Hossain </td>
      <td> imran@example.com </td>
      <td> Java Basic </td>
      <td> 2026-09-20 </td>
     </tr>
     <tr>
      <td> Farzana Akter </td>
      <td> farzana@example.com </td>
      <td> Introduction to Networking </td>
      <td> 2026-10-02 </td>
     </tr>
    </table>
   </div>
   <center>
   <div class="button-row">
    <button class="btn btn-small" type="button"> View All </button>
   </div>
   </center>
  </div>

  <span class="anchor" id="quiz-scores"></span>
  <div class="card">
   <h3> Student Quiz Scores </h3>
   <div class="table-wrap">
    <table class="data-table">
     <tr>
      <th> Student </th>
      <th> Course </th>
      <th> Quiz </th>
      <th> Score </th>
     </tr>
     <tr>
      <td> Tanvir Ahmed </td>
      <td> Web Development Basic </td>
      <td> HTML Basics Quiz </td>
      <td> 18 / 20 </td>
     </tr>
     <tr>
      <td> Nusrat Jahan </td>
      <td> C# Basic </td>
      <td> C# Syntax Quiz </td>
      <td> 15 / 20 </td>
     </tr>
     <tr>
      <td> Imran Hossain </td>
      <td> Java Basic </td>
      <td> OOP Basics Quiz </td>
      <td> 14 / 20 </td>
     </tr>
     <tr>
      <td> Farzana Akter </td>
      <td> Introduction to Networking </td>
      <td> Network Models </td>
      <td> 17 / 20 </td>
     </tr>
    </table>
   </div>
   <center>
   <div class="button-row">
    <button class="btn btn-small" type="button"> View All </button>
   </div>
   </center>
  </div>

  <span class="anchor" id="announcements"></span>
  <div class="card">
   <h3> <?php echo $edit_id === "" ? "Post an Announcement" : "Edit Announcement"; ?> </h3>
   <?php if ($message != "") { echo "<p style='color: green;'>" . htmlspecialchars($message) . "</p>"; } ?>
   <?php foreach ($errors as $error) { echo "<p style='color: red;'>" . htmlspecialchars($error) . "</p>"; } ?>
   <form class="announce-form" action="instructor_dashboard.php#announcements" method="post">
    <input type="hidden" name="announce_id" value="<?php echo htmlspecialchars($edit_id); ?>">
    <table align="center">
     <tr>
      <td> <label for="announce_course"> Course *: </label> </td>
      <td>
       <select class="field" id="announce_course" name="announce_course" >
        <option value=""> -- Select Course -- </option>
        <?php foreach ($courseList as $c) { ?>
         <option value="<?php echo $c; ?>" <?php if ($announce_course == $c) { echo "selected"; } ?>> <?php echo $c; ?> </option>
        <?php } ?>
       </select>
      </td>
     </tr>
     <tr>
      <td> <label for="announce_message"> Message *: </label> </td>
      <td> <textarea class="field" id="announce_message" name="announce_message" rows="4" cols="50"><?php echo htmlspecialchars($announce_message); ?></textarea> </td>
      <textarea class="field" id="announce_message" name="announce_message" rows="4" cols="50"><?php echo htmlspecialchars($announce_message); ?></textarea>
     </tr>
    </table>
    <div class="button-row">
     <?php if ($edit_id === "") { ?>
      <input class="btn" type="submit" name="add_announcement" value="Post Announcement">
      <input class="btn btn-secondary" type="reset" value="Clear Form">
     <?php } else { ?>
      <input class="btn" type="submit" name="update_announcement" value="Update Announcement">
      <a class="btn btn-secondary" href="instructor_dashboard.php#announcements"> Cancel </a>
     <?php } ?>
    </div>
   </form>
  </div>

  <div class="card">
   <h3> Recent Announcements </h3>
   <ul class="notice-board">
    <?php if ($announcements->num_rows == 0) { echo "<li> No announcements yet. </li>"; } ?>
    <?php while ($a = $announcements->fetch_assoc()) { ?>
     <li>
      <?php echo htmlspecialchars($a["course"] . ": " . $a["message"]); ?>
      <a class="btn btn-small" href="instructor_dashboard.php?edit=<?php echo $a["id"]; ?>#announcements"> Edit </a>
      <form action="instructor_dashboard.php" method="post" style="display:inline" onsubmit="return confirm('Delete this announcement?');">
       <input type="hidden" name="announce_id" value="<?php echo $a["id"]; ?>">
       <input class="btn btn-small btn-danger" type="submit" name="delete_announcement" value="Delete">
      </form>
     </li>
    <?php } ?>
   </ul>
  </div>

 </main>

</div>

<footer id="page-footer">
 <p> &copy; EduTech Platform. All rights reserved. </p>
</footer>

<a class="btn back-to-top" href="#top"> Back to Top </a>

<script src="../js/instructor_dashboard.js"></script>
</body>
</html>
