<?php

class mydb
{
    function openConn()
    {
        return new mysqli("localhost","root","","edutech");
    }

    public function checkLogin($conn, $table, $email, $password)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                return $row["role"];
            }
        }
        return false;
    }

}

?>