<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {

    header("Location: index.html");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Three Tier Enterprise Application</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

</head>

<body>

    <div class="background"></div>

    <div class="dashboard">

        <h1>🎉 Login Successful</h1>

        <p>

            Welcome,

            <strong>

                <?php echo htmlspecialchars($_SESSION["fullname"]); ?>

            </strong>

            👋

        </p>

        <div class="dashboard-card">

            <h2>Enterprise Three Tier Application</h2>

            <p>

                You have successfully logged into the application.

            </p>

            <br>

            <table
                style="width:100%;border-collapse:collapse;text-align:left;">

                <tr>
                    <td><strong>Name</strong></td>
                    <td><?php echo htmlspecialchars($_SESSION["fullname"]); ?></td>
                </tr>

                <tr>
                    <td><strong>Email</strong></td>
                    <td><?php echo htmlspecialchars($_SESSION["email"]); ?></td>
                </tr>

                <tr>
                    <td><strong>Backend</strong></td>
                    <td>PHP</td>
                </tr>

                <tr>
                    <td><strong>Database</strong></td>
                    <td>Amazon RDS MySQL</td>
                </tr>

                <tr>
                    <td><strong>Web Server</strong></td>
                    <td>Apache HTTP Server</td>
                </tr>

                <tr>
                    <td><strong>Hosting</strong></td>
                    <td>Amazon EC2</td>
                </tr>

            </table>

            <br><br>

            <form action="../backend/logout.php" method="POST">

                <button
                    class="login-btn"
                    type="submit">

                    Logout

                </button>

            </form>

        </div>

    </div>

</body>

</html>