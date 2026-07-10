<?php

// Start Session
session_start();

// Include Database Connection
include("db.php");


// Check Request Method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate Empty Fields
    if (empty($email) || empty($password)) {

        echo "<script>
                alert('Please fill all fields.');
                window.history.back();
              </script>";
        exit();
    }

    // Find User
    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    // User Exists
    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify Password
        if (password_verify($password, $user['password'])) {

            // Store Session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["fullname"] = $user["fullname"];
            $_SESSION["email"] = $user["email"];

            // Redirect Dashboard
            header("Location: ../frontend/dashboard.php");
            exit();

        } else {

            echo "<script>
                    alert('Incorrect Password');
                    window.location='../frontend/index.html';
                  </script>";

        }

    } else {

        echo "<script>
                alert('User does not exist');
                window.location='../frontend/index.html';
              </script>";

    }

    $stmt->close();
}

$conn->close();

?>