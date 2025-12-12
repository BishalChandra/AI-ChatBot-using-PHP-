<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Chatbot | Home</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #6dd5ed, #2193b0);
      color: #fff;
      margin: 0;
      padding: 0;
    }

    header {
      background: rgba(0, 0, 0, 0.3);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
    }

    header h1 {
      font-size: 28px;
      letter-spacing: 1px;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: #ffd700;
    }

    .hero {
      text-align: center;
      padding: 100px 20px;
    }

    .hero h2 {
      font-size: 48px;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 18px;
      max-width: 700px;
      margin: 0 auto 30px;
    }

    .hero .btn {
      display: inline-block;
      background: #fff;
      color: #2193b0;
      padding: 12px 30px;
      border-radius: 25px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .hero .btn:hover {
      background: #ffd700;
      color: #000;
    }

    .preview {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 40px;
      text-align: center;
      margin: 50px auto;
      width: 80%;
      max-width: 800px;
    }

    .preview h3 {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .preview p {
      font-size: 16px;
      line-height: 1.6;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: rgba(0, 0, 0, 0.4);
      font-size: 14px;
      margin-top: 50px;
    }

    .auth-links {
      margin-left: auto;
    }

    .auth-links a {
      background: #fff;
      color: #2193b0;
      padding: 8px 18px;
      border-radius: 20px;
      font-weight: 500;
      margin-left: 10px;
      transition: 0.3s;
    }

    .auth-links a:hover {
      background: #ffd700;
      color: #000;
    }
  </style>
</head>
<body>
<header>
  <div class="logo">
    <h1>🤖 AI Chatbot</h1>
  </div>
  <nav>
    <ul>
      <li><a href="login.php" class="auth-btn">Login</a></li>
      <li><a href="register.php" class="auth-btn">Register</a></li>
    </ul>
  </nav>
</header>


  <section class="hero">
    <h2>Welcome to Your AI Chat Assistant</h2>
    <p>Chat with an intelligent assistant powered by GPT-4o-mini via OpenRouter API.  
    Ask questions, get ideas, or simply have a friendly chat!</p>
    <a href="chat.php" class="btn">💬 Try Chatbot</a>
  </section>

  <section id="preview" class="preview">
    <h3>Chatbot Preview</h3>
    <p>Our AI chatbot uses advanced natural language understanding to respond instantly to your messages.  
    It's fast, smart, and always learning — whether you’re asking for tech help, daily advice, or general chat.</p>
    <img src="https://cdn-icons-png.flaticon.com/512/4712/4712108.png" alt="Chatbot Preview" width="150">
  </section>

  <section id="about" class="preview">
    <h3>About This Project</h3>
    <p>This chatbot is built using <strong>PHP, MySQL, and OpenRouter API</strong> to demonstrate how you can integrate AI directly into your web projects.  
    Designed for developers, students, and creators to explore conversational AI capabilities easily.</p>
  </section>

  <footer>
    &copy; <?php echo date("Y"); ?> AI Chatbot Project | Built with ❤️ in PHP
  </footer>
</body>
</html>
