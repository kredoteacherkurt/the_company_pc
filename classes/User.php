<?php

require_once "Database.php";


class User extends Database
{

    public function register($request)
    {
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        $password = $request['password'];

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, username, password) VALUES ('$first_name', '$last_name', '$username', '$password')";

        if ($this->conn->query($sql) === TRUE) {
            header('location:../views/login.php');
        } else {
            die('Error: ' . $this->conn->error);
        }
    }

    public function login($request)
    {
        // data from the form
        $username = $request['username'];
        $password = $request['password'];

        // instructions on what to do inside phpmyadmin
        $sql = "SELECT * FROM users WHERE username = '$username'";

        // working or making the instruction work //execute the query
        $result = $this->conn->query($sql);

        // return $result;

        // check if the query was successful // if theres a match for the username
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            // decoder // reads the hash password from the database and compare it to the password you typed inside your login form
            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['full_name'] = $row['first_name'] . " " . $row['last_name'];
                header('location:../views/dashboard.php');
            } else {
                die('Password is incorrect');
            }
        } else {
            die('Username is incorrect');
        }
    }

    public function displayAllUsers()
    {
        $sql = "SELECT * FROM users";

        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die('Error: ' . $this->conn->error);
        }
    }
    public function delete()
    {
        $id = $_SESSION['id'];
        $sql = "DELETE FROM users WHERE id = $id";

        if ($this->conn->query($sql) === TRUE) {
            session_destroy();
            header('location:../views/login.php');
        } else {
            die('Error: ' . $this->conn->error);
        }
    }

    public function getUser()
    {
        $id = $_SESSION['id'];
        $sql = "SELECT * FROM users WHERE id = $id";
        if ($result  = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die('Error: ' . $this->conn->error);
        }
    }
    public function edit($request)
    {
        $id = $_SESSION['id'];
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];

        $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' WHERE id = $id";

        if ($this->conn->query($sql)) {
            header('location:../views/dashboard.php');
        } else {
            die('Error: ' . $this->conn->error);
        }
    }

    public function logout()
    {
        session_destroy();
        header('location:../views/login.php');
    }
}
