<?php
echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InventoryPro – Sign in</title>
  <link rel="stylesheet" href="inventory_2.css">

  <!-- Google Login Library -->
  <script src="https://accounts.google.com/gsi/client " async defer></script>
</head>

<body>
  <div class="login-container">
    <div class="login-card">

      <!-- Logo -->
      <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png "
           alt="InventoryPro logo" class="logo">

      <h1 class="title">Welcome to <span class="brand">InventoryPro</span></h1>
      <p class="subtitle">Sign in to continue</p>

      <!-- REAL GOOGLE LOGIN BUTTON -->
      <div id="g_id_onload"
           data-client_id="YOUR_GOOGLE_CLIENT_ID"
           data-context="signin"
           data-ux_mode="redirect"
           data-login_uri="http://localhost/dashboard.html"
           data-auto_prompt="false">
      </div>

      <div class="google-btn" id="googleLogin">
        <img src="google.png" alt="">
        Continue with Google
      </div>

      <div class="divider"><span>OR</span></div>

      <!-- Email Login -->
      <input type="email" placeholder="you@example.com" class="input-box" id="email">
      <div class="input-group">
        <input type="password" id="password" placeholder="Password" class="input-box">
        <span class="toggle-password" onclick="togglePass()">👁️</span>
      </div>

      <button class="signin-btn" onclick="fakeLogin()">Sign in</button>

      <div class="footer-links">
        <a href="#">Forgot password?</a>
        <span>Need an account? <a href="#">Sign up</a></span>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    function togglePass() {
      const p = document.getElementById('password');
      p.type = p.type === "password" ? "text" : "password";
    }

    // Fake email login (optional)
    function fakeLogin() {
      const email = document.getElementById('email').value;
      const pass = document.getElementById('password').value;

      if (email && pass) {
        window.location.href = "dashboard.html";
      } else {
        alert("Please enter email and password");
      }
    }

    // Trigger Google login button
    document.getElementById("googleLogin").onclick = () => {
      google.accounts.id.prompt();
    };
  </script>

</body>
</html>
HTML;
?>