<?php

// Start Session
session_start();

// Include Database Connection
include("db.php");

// Check Request Method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate Empty Fields
    if (empty($fullname) || empty($email) || empty($password)) {

        echo "<script>
                alert('Please fill all fields.');
                window.history.back();
              </script>";
        exit();

    }

    // Check if Email Already Exists
    $checkQuery = "SELECT id FROM users WHERE email = ?";

    $stmt = $conn->prepare($checkQuery);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        echo "<script>
                alert('Email already registered!');
                window.location='../frontend/register.html';
              </script>";

        exit();

    }

    // Encrypt Password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert User
    $insertQuery = "INSERT INTO users(fullname,email,password)
                    VALUES(?,?,?)";

    $stmt = $conn->prepare($insertQuery);

    $stmt->bind_param(
        "sss",
        $fullname,
        $email,
        $hashedPassword
    );

    if ($stmt->execute()) {

        echo "<script>

                alert('Registration Successful!');

                window.location='../frontend/index.html';

              </script>";

    } else {

        echo "<script>

                alert('Registration Failed!');

                window.history.back();

              </script>";

    }

    $stmt->close();

}

$conn->close();

?>