<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login</title>

<style>
  html {
    color: white;
  }
  body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: url('yttut.jpg') no-repeat center center fixed;
    background-size: cover;
    background-color: #f8f9fa;
  }

  .container {
    background: #1e1e1e;
    padding: 35px 40px;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.7);
    width: 320px;
  }

  h2 {
    margin-bottom: 24px;
    font-weight: 600;
    text-align: center;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  label {
    font-size: 14px;
    margin-bottom: 6px;
    color: #eee;
  }

  input[type="text"],
  input[type="password"] {
    padding: 10px 14px;
    border-radius: 6px;
    border: none;
    font-size: 14px;
    outline: none;
    background-color: #2c2c2c;
    color: #eee;
    transition: background-color 0.3s ease;
    width: 100%;
    box-sizing: border-box;
  }

  input[type="text"]:focus,
  input[type="password"]:focus {
    background-color: #3a3a3a;
  }

  .password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
  }

  .toggle-password {
    position: absolute;
    right: 12px;
    background: none;
    border: none;
    color: #ccc;
    cursor: pointer;
    font-size: 14px;
    user-select: none;
    padding: 0;
  }

  button {
    padding: 12px 0;
    border: none;
    border-radius: 8px;
    background: #4caf50;
    color: white;
    font-size: 16px;
    cursor: pointer;
    font-weight: 600;
    transition: background-color 0.3s ease;
  }

  button:hover {
    background: #43a047;
  }

  .error-msg {
    color: #ff5555;
    font-weight: 600;
    text-align: center;
  }

  @media(max-width: 400px) {
    .container {
      width: 90%;
      padding: 20px;
    }
  }
</style>
</head>
<body>

<div class="container">
  <h2>Login</h2>

  <?php if (isset($_GET['error'])): ?>
    <p class="error-msg">Invalid username or password.</p>
  <?php endif; ?>

  <form method="post" action="login.php">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autocomplete="username" />

    <label for="password">Password</label>
    <div class="password-wrapper">
      <input type="password" id="password" name="password" required autocomplete="current-password" />
      <button type="button" class="toggle-password" aria-label="Toggle password visibility">Show</button>
    </div>

    <button type="submit">Login</button>
  </form>
</div>

<script>
  const togglePasswordBtn = document.querySelector('.toggle-password');
  const passwordInput = document.getElementById('password');

  togglePasswordBtn.addEventListener('click', () => {
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      togglePasswordBtn.textContent = 'Hide';
    } else {
      passwordInput.type = 'password';
      togglePasswordBtn.textContent = 'Show';
    }
  });
</script>

</body>
</html>
