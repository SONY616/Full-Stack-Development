<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        trim($_POST['username'] ?? '')
    ]);

    $user = $stmt->fetch();

    // Check password and login
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    }

    $error = 'Incorrect username or password.';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Learner Hub</title>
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

            <h2>Login to Your Account</h2>

            <!-- Login Form (Step 3) -->

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">

                <input type="text" name="username"
                    placeholder="Username">

                <input type="password" name="password"
                    placeholder="Password">

                <button type="submit">Login</button>

            </form>

            <p>Don't have an account?
                <a href="register.php">Register Here</a>
            </p>

        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Learner Hub. All rights reserved.</p>
    </footer>

</body>
</html>
