<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        // Check if username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into database
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - Learner Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Learner Hub</h1>
        <p>Your Gateway for knowledge and success</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#resources">Resources</a>
        <a href="index.php#contact">Contact</a>
    </nav>

    <!-- Main Content -->
    <main>

        <section>

            <h2>Create New Account</h2>

            <!-- Registration Form (Step 3) -->

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">

                <input type="text" name="username"
                    placeholder="Username">

                <input type="password" name="password"
                    placeholder="Password">

                <button type="submit">Register</button>

            </form>

            <p>Already have an account?
                <a href="login.php">Login Here</a>
            </p>

        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Learner Hub. All rights reserved.</p>
    </footer>

</body>
</html>
