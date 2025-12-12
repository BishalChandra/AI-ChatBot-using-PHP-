<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm_password"]);

    // password match check
    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {

        // check if username exists
        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username already taken!";
        } else {

            // hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // insert user
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("s", $username, $hashed);

            if ($stmt->execute()) {

                // auto-login after register
                $_SESSION["user_id"] = $stmt->insert_id;
                $_SESSION["username"] = $username;

                header("Location: chat.php");
                exit();

            } else {
                $error = "Error creating account!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<div class="login-container">

    <h2>Create Account ✨</h2>
    <p class="login-subtitle">Join and start chatting with AI</p>

    <?php if (isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST" class="login-form">

        <div class="input-box">
            <input type="text" name="username" required>
            <label>Username</label>
        </div>

        <div class="input-box">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>

        <div class="input-box">
            <input type="password" name="confirm_password" required>
            <label>Confirm Password</label>
        </div>

        <button type="submit" class="login-btn">Create Account</button>

    </form>

    <p class="login-register">
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

</body>
</html>
