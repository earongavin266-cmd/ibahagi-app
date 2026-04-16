<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="assests/css/style.css"> 
    <title>IBAHAGI - Login</title>
</head>
<body>

  <div class="login-container">
    <div class="header">
      <h1>Hi ! Welcome to<br>IBAHAGI</h1>
      <p>A Community-Based Digital Platform for Intergenerational Skill-Sharing and Livelihood Support</p>
    </div>

    <form action="modules/auth_process.php" method="POST">
      <div class="input-group">
        <input type="email" name="email" placeholder="Email@gmail.com" required>
      </div>

      <div class="input-group">
        <input type="password" name="password" id="passwordInput" placeholder="Password" required>
        <span class="eye-icon" id="togglePassword">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </span>
      </div>

      <div class="options">
        <label class="remember-me">
          <input type="checkbox" name="remember"> Remember Me
        </label>
        <a href="#" class="forgot-password">Forgot Password ?</a>
      </div>

      <button type="submit" name="login_submit" class="login-btn">Log In</button>
    </form>

    <div class="signup-link">
      Don't have an account ? <a href="signup.php">Sign Up</a>
    </div>
  </div>

  <script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#passwordInput');

    togglePassword.addEventListener('click', function (e) {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      this.style.color = type === 'password' ? '#b0b0b5' : '#31323b';
    });
  </script>

</body>
</html>