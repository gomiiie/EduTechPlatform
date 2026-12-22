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
    )
    {
        $sql = "INSERT INTO $table (role, full_name,  email, password, dob, phone)
        VALUES ('student', '$name', '$email', '$pw', '$dob', '$phone')";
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

    function updateStudent($conn, $table, $name, $email, $dob, $phone, $id)
    {
        $sql = "UPDATE $table SET full_name='$name', email='$email', dob='$dob',
        phone='$phone' WHERE id='$id' AND role='student'";
        return $conn->query($sql);
    }

    function getUserByEmail($conn, $table, $email)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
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

    function deleteStudent($conn, $table, $id)
    {
        $sql = "DELETE FROM $table WHERE id='$id' AND role='student'";
        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }

}


?>