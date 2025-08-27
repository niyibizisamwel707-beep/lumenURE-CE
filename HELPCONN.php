<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Help Options</title>
  <style>
    body {
      background-color: #02023a;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .help-box {
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      text-align: center;
      width: 350px;
      box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
    }
    h2 { margin-bottom: 25px; color: #0b0443; }
    .help-option {
      display: block;
      width: 100%;
      padding: 12px;
      margin: 12px 0;
      border: none;
      border-radius: 10px;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .help-option:hover { opacity: 0.8; }
    .send-message { background: #4caf50; color: white; }
    .send-gmail { background: #d93025; color: white; }
    .send-whatsapp { background: #25d366; color: white; }
  </style>
</head>
<body>
  <div class="help-box">
    <h2>Need Help?</h2>
    
    <!-- Option 1: Go to help.php -->
    <button class="help-option send-message" onclick="window.location.href='help.php'">
      📩 Send a Message
    </button>
    
    <!-- Option 2: Open Gmail Web -->
    <button class="help-option send-gmail" onclick="sendGmail()">
      📧 Send via Gmail
    </button>
    
    <!-- Option 3: Open WhatsApp -->
    <button class="help-option send-whatsapp" onclick="sendWhatsApp()">
      💬 Send via WhatsApp
    </button>
  </div>

  <script>
    function sendGmail() {
      const to = "sumgernste@gmail.com";
      const subject = "Help Request";
      const body = "Hello, I need help.";
      const url = `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(to)}&su=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      window.open(url, "_blank"); // Opens Gmail in a new tab
    }

    function sendWhatsApp() {
      const number = "250788123456"; // replace with your number
      const text = "Hello, I need help!";
      const url = `https://wa.me/${number}?text=${encodeURIComponent(text)}`;
      window.open(url, "_blank");
    }
  </script>
</body>
</html>
