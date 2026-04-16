<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, maximum-scale=1.0, user-scalable=no">
  <title>IBAHAGI Sign Up</title>
  <link rel="stylesheet" href="assests/css/style.css">
</head>
<body>

  <div class="app-container">
    <div class="brand-header">
      <h1>IBAHAGI</h1>
    </div>

    <div class="page-title">
      <h2>Let's create an account</h2>
    </div>

    <form id="signupForm">
      <div class="input-group">
        <input type="email" placeholder="Email" required>
      </div>

      <div class="input-group">
        <input type="text" placeholder="Full Name" required>
      </div>

      <div class="input-group">
        <input type="text" placeholder="Username" required>
      </div>

      <div class="input-group">
        <select id="userRole" required style="width: 100%; padding: 12px 0; font-size: 15px; color: #31323b; border: none; border-bottom: 2px solid #cfcfd4; background: transparent; outline: none; margin-bottom: 10px;">
          <option value="" disabled selected>I am joining as a...</option>
          <option value="professional">Professional (Sharing Skills)</option>
          <option value="learner">Learner (Seeking Skills)</option>
        </select>
      </div>

      <div class="input-group">
        <input type="password" placeholder="Password" required>
        <span class="eye-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </span>
        <p class="helper-text">Must contain a number and least of 6 characters</p>
      </div>

      <div class="input-group">
        <input type="password" placeholder="Confirm Password" required>
        <span class="eye-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </span>
        <p class="helper-text">Must contain a number and least of 6 characters</p>
      </div>

      <button type="submit" class="primary-btn">Sign Up</button>
    </form>

    <div class="footer-link">
      Have an account ? <a href="index.php">Log In</a>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      
      // --- 1. SHOW / HIDE PASSWORD LOGIC ---
      const togglePasswordIcons = document.querySelectorAll('.eye-icon');
      togglePasswordIcons.forEach(function(icon) {
        icon.addEventListener('click', function() {
          const input = this.previousElementSibling;
          if (input.type === 'password') {
            input.type = 'text';
            this.style.color = '#31323b';
          } else {
            input.type = 'password';
            this.style.color = '#b0b0b5';
          }
        });
      });

      // --- 2. SEND DATA TO PHP BACKEND ---
      const form = document.getElementById('signupForm');
      
      form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const inputs = form.querySelectorAll('input');
        const email = inputs[0].value;
        const fullname = inputs[1].value;
        const username = inputs[2].value;
        const password = inputs[3].value;
        const confirmPassword = inputs[4].value;
        const role = document.getElementById('userRole').value;

        if(password !== confirmPassword) {
            alert("Passwords do not match!");
            return;
        }
        if(role === "") {
            alert("Please select if you are a Professional or a Learner.");
            return;
        }

        try {
            // Updated path to point to the modules folder
            const response = await fetch('modules/register_process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, fullname, username, password, role })
            });

            const data = await response.json();

            if (response.ok) {
                alert(data.message); 
                window.location.href = "index.php"; 
            } else {
                alert("Error: " + data.error);
            }
        } catch (error) {
            console.error("Failed to connect to server", error);
            alert("Could not connect to the server. Is XAMPP running?");
        }
      });
    });
  </script>

</body>
</html>