<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['clear_all'])) {
    $conn->query("DELETE FROM chat_history WHERE user_id=$user_id");
    $conn->query("DELETE FROM conversations WHERE user_id=$user_id");
    header("Location: history.php");
    exit();
}

// Delete a single conversation
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM chat_history WHERE convo_id=$delete_id");
    $conn->query("DELETE FROM conversations WHERE id=$delete_id");
    header("Location: history.php");
    exit();
}

// Fetch conversations
$convos = $conn->query("SELECT * FROM conversations WHERE user_id=$user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Chat History</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="history-body">

<div class="history-container">
    <h2>📚 Your Chat Sessions</h2>

    <div class="history-actions">
        <a href="chat.php" class="back-btn">⬅ Back</a>
        <a href="history.php?clear_all=1" class="delete-all-btn">🗑 Clear All</a>
    </div>

    <?php if ($convos->num_rows > 0) { ?>
        <?php while ($c = $convos->fetch_assoc()) { ?>
            <div class="convo-box">
                <p class="convo-title">🗨 <?php echo $c['title']; ?></p>
                <small><?php echo $c['created_at']; ?></small>

                <div class="convo-buttons">
                    <a href="chat.php?convo=<?php echo $c['id']; ?>" class="open-btn">Open</a>
                    <a href="history.php?delete=<?php echo $c['id']; ?>" class="delete-btn">Delete</a>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No chat history found.</p>
    <?php } ?>

</div>

</body>
</html>
