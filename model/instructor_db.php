<?php

class mydb
{
    function openConn()
    {
        return new mysqli("localhost","root","","edutech");
    }

    function register(
        $conn,
        $table,
        $name,
        $email,
        $pw,
        $dob,
        $phone,
        $gender,
        $address,
        $permanent_address,
        $portfolio_link
    )
    {
        $portfolio_link = $conn->real_escape_string($portfolio_link);
        $sql = "INSERT INTO $table (role, full_name,  email, password, dob, phone, gender, address, permanent_address, portfolio_link)
        VALUES ('instructor', '$name', '$email', '$pw', NULLIF('$dob',''), '$phone', NULLIF('$gender',''), '$address', '$permanent_address', '$portfolio_link')";
        return $conn->query($sql);
    }

    public function exists($conn, $table, $email)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows == 1) {
            return true;
        }
        return false;
    }

    function updateInstructor($conn, $table, $name, $dob, $phone, $gender, $address, $permanent_address, $portfolio_link, $id)
    {
        $portfolio_link = $conn->real_escape_string($portfolio_link);
        $sql = "UPDATE $table SET full_name='$name', dob=NULLIF('$dob',''), phone='$phone',
        gender=NULLIF('$gender',''), address='$address', permanent_address='$permanent_address',
        portfolio_link='$portfolio_link' WHERE id='$id' AND role='instructor'";
        return $conn->query($sql);
    }

    function getUserByEmail($conn, $table, $email)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
        return $conn->query($sql);
    }

    function updateEmail($conn, $table, $email, $id)
    {
        $sql = "UPDATE $table SET email='$email' WHERE id='$id' AND role='instructor'";
        return $conn->query($sql);
    }

    function updatePassword($conn, $table, $pw, $id)
    {
        $sql = "UPDATE $table SET password='$pw' WHERE id='$id'";
        return $conn->query($sql);
    }

    function emailTakenByOther($conn, $table, $email, $id)
    {
        $sql = "SELECT id FROM $table WHERE email='$email' AND id!='$id'";
        $result = $conn->query($sql);
        return $result && $result->num_rows > 0;
    }

    function deleteInstructor($conn, $table, $id)
    {
        $sql = "DELETE FROM $table WHERE id='$id' AND role='instructor'";
        return $conn->query($sql);
    }

    function addAnnouncement($conn, $table, $instructor_id, $course, $message)
    {
        $sql = "INSERT INTO $table (instructor_id, course, message)
        VALUES ('$instructor_id', '$course', '$message')";
        return $conn->query($sql);
    }

    function getAnnouncements($conn, $table, $instructor_id)
    {
        $sql = "SELECT * FROM $table WHERE instructor_id='$instructor_id' ORDER BY id DESC";
        return $conn->query($sql);
    }

    function getAnnouncementById($conn, $table, $id, $instructor_id)
    {
        $sql = "SELECT * FROM $table WHERE id='$id' AND instructor_id='$instructor_id'";
        return $conn->query($sql);
    }

    function updateAnnouncement($conn, $table, $course, $message, $id, $instructor_id)
    {
        $sql = "UPDATE $table SET course='$course', message='$message'
        WHERE id='$id' AND instructor_id='$instructor_id'";
        return $conn->query($sql);
    }

    function deleteAnnouncement($conn, $table, $id, $instructor_id)
    {
        $sql = "DELETE FROM $table WHERE id='$id' AND instructor_id='$instructor_id'";
        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }

}


?>
