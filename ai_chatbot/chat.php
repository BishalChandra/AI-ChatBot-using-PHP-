<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if (isset($_GET['new'])) {
    $conn->query("INSERT INTO conversations (user_id, title) VALUES ($user_id,'New Chat')");
    $_SESSION['current_convo'] = $conn->insert_id;
}

if (isset($_GET['convo'])) {
    $_SESSION['current_convo'] = intval($_GET['convo']);
}

if (!isset($_SESSION['current_convo'])) {
    $conn->query("INSERT INTO conversations (user_id, title) VALUES ($user_id,'New Chat')");
    $_SESSION['current_convo'] = $conn->insert_id;
}

$current_convo = $_SESSION['current_convo'];

$messages = $conn->query("
    SELECT * FROM chat_history 
    WHERE user_id=$user_id AND convo_id=$current_convo 
    ORDER BY id ASC
");


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $data = json_decode(file_get_contents("php://input"), true);
    $msg = $conn->real_escape_string($data['message']);

    $conn->query("
        INSERT INTO chat_history (user_id, sender, message, convo_id)
        VALUES ($user_id, 'user', '$msg', $current_convo)
    ");

    $conn->query("
        UPDATE conversations 
        SET title = LEFT('$msg', 40)
        WHERE id=$current_convo AND title='New Chat'
    ");

    /* AI API CALL (OpenRouter Example) */
    $api_key = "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";

    $ch = curl_init("https://openrouter.ai/api/v1/chat/completions");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $api_key",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode([
            "model" => "gpt-4o-mini",
            "messages" => [
                ["role" => "system", "content" => "You are a helpful AI assistant."],
                ["role" => "user", "content" => $msg]
            ]
        ])
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $res = json_decode($response, true);
    $bot_reply = $conn->real_escape_string($res["choices"][0]["message"]["content"]);

    /* SAVE BOT MESSAGE */
    $conn->query("
        INSERT INTO chat_history (user_id, sender, message, convo_id)
        VALUES ($user_id, 'bot', '$bot_reply', $current_convo)
    ");

    echo json_encode(["response" => $bot_reply]);
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Chatbot</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>

*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins;}

body{
    height:100vh;
    display:flex;
    background:linear-gradient(135deg,#8EC5FC,#E0C3FC);
    transition:.4s;
    overflow:hidden;
}
body.dark{
    background:linear-gradient(135deg,#181818,#202020);
    color:white;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:260px;
    height:100vh;
    padding:25px 20px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
    border-right:2px solid rgba(255,255,255,0.2);
    display:flex;
    flex-direction:column;
    overflow-y:auto;
}
.sidebar::-webkit-scrollbar {width:6px;}
.sidebar::-webkit-scrollbar-thumb {background:#555;border-radius:10px;}

.sidebar h2{
    color:white;
    margin-bottom:18px;
    font-size:22px;
}

.sidebar a,
.sidebar button{
    background:rgba(255,255,255,0.18);
    padding:12px 16px;
    border-radius:12px;
    color:white;
    text-decoration:none;
    margin-bottom:10px;
    border:none;
    cursor:pointer;
    transition:.3s;
    font-size:14px;
}
.sidebar a:hover,
.sidebar button:hover{
    background:#7f7fff;
}

/* logout */
.logout-btn{
    background:#ff4d4d !important;
}
.logout-btn:hover{
    background:#cc0000 !important;
}

/* ===== CHAT AREA ===== */
.chat-area{
    flex:1;
    padding:25px 35px;
    display:flex;
    flex-direction:column;
    height:100vh;
}

/* Header */
.chat-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.header-left{
    display:flex;
    align-items:center;
    gap:14px;
}
.header-left img{
    width:52px;
    height:52px;
    border-radius:50%;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}

/* Dark mode */
.theme-toggle{
    padding:10px 14px;
    background:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:18px;
    transition:.3s;
}
.theme-toggle:hover{transform:scale(1.05);}

/* Chat box */
#chat-box{
    flex:1;
    overflow-y:auto;
    padding:18px;
    background:rgba(255,255,255,0.75);
    border-radius:18px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
    scroll-behavior:smooth;
}
body.dark #chat-box{
    background:rgba(40,40,40,0.7);
}

#chat-box::-webkit-scrollbar{width:7px;}
#chat-box::-webkit-scrollbar-thumb{
    background:#999;
    border-radius:10px;
}

.user-msg,.bot-msg{
    max-width:75%;
    padding:14px 18px;
    margin:12px 0;
    border-radius:16px;
    animation:slideIn .35s ease;
    line-height:1.5;
}
.user-msg{
    background:#007bff;
    color:white;
    margin-left:auto;
    border-bottom-right-radius:4px;
}
.bot-msg{
    background:white;
    color:black;
    border-bottom-left-radius:4px;
}
body.dark .bot-msg{
    background:#333;
    color:white;
}

@keyframes slideIn{
    from{opacity:0;transform:translateY(8px);}
    to{opacity:1;transform:translateY(0);}
}

/* Input area */
.input-bar{
    margin-top:12px;
    display:flex;
    gap:12px;
    padding:12px;
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
body.dark .input-bar{
    background:rgba(40,40,40,0.8);
}

.input-bar input{
    flex:1;
    padding:14px;
    border-radius:10px;
    font-size:15px;
    border:1px solid #ccc;
}
.input-bar button{
    padding:14px 22px;
    border-radius:10px;
    background:#6a5af9;
    color:white;
    border:none;
    cursor:pointer;
    transition:.3s;
}
.input-bar button:hover{background:#5848d6;transform:scale(1.05);}

/* Quick Prompts */
.quick-prompts{
    margin-bottom:10px;
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}
.quick-prompts button{
    padding:8px 12px;
    background:#ffca28;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition:.3s;
}
.quick-prompts button:hover{
    background:#ffc107;
    transform:scale(1.06);
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <button class="new-chat-btn" onclick="location.href='chat.php?new=1'">+ New Chat</button>

    <?php
    $convos = $conn->query("SELECT * FROM conversations WHERE user_id=$user_id ORDER BY id DESC");
    while($c = $convos->fetch_assoc()):
        $active = ($c['id']==$current_convo) ? "background:#2193b0;" : "";
    ?>
        <a href="chat.php?convo=<?= $c['id'] ?>" style="<?= $active ?>">💬 <?= $c['title'] ?></a>
    <?php endwhile; ?>

    <a href="history.php" class="sidebar-btn">📚 Chat History</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- CHAT AREA -->
<div class="chat-area">

    <div class="chat-header">
        <div style="display:flex;align-items:center;gap:12px;">
            <img src="">
            <h3>Hello, <?= $username ?> 👋</h3>
        </div>
        <button class="theme-toggle" id="themeToggle">🌙</button>
    </div>

<div id="chat-box">
    <?php while($m = $messages->fetch_assoc()): ?>
        <div class="<?= $m['sender']=='user'?'user-msg':'bot-msg' ?>">
            <?= nl2br($m['message']) ?>
        </div>
    <?php endwhile; ?>
</div>


    <div class="input-bar">
        <input type="text" id="user-input" placeholder="Type message...">
        <button onclick="sendMessage()">Send</button>
    </div>

</div>

<script>
const box=document.getElementById("chat-box");
const inp=document.getElementById("user-input");

document.getElementById("themeToggle").onclick=()=>{
    document.body.classList.toggle("dark");
};

function sendMessage(){
    let msg = inp.value.trim();
    if(!msg) return;

    box.innerHTML += `<div class='user-msg'>${msg}</div>`;
    inp.value = "";
    box.scrollTop = box.scrollHeight;

    let typing=document.createElement("div");
    typing.className="bot-msg";
    typing.innerHTML="AI is typing...";
    box.appendChild(typing);

    fetch("chat.php",{
        method:"POST",
        body:JSON.stringify({message:msg})
    })
    .then(r=>r.json())
    .then(res=>{
        typing.remove();
        box.innerHTML += `<div class='bot-msg'>${res.response}</div>`;
        box.scrollTop = box.scrollHeight;
    });
}
</script>

</body>
</html>
