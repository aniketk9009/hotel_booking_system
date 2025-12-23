<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login DreamStay</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      width: 300px;
    }

    input {
      display: block;
      width: 100%;
      margin: 10px 0;
      padding: 8px;
    }

    button {
      background: #007bff;
      color: #fff;
      border: none;
      padding: 10px;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background: #0056b3;
    }

    .error {
      color: red;
    }
  </style>
</head>
<body>

<div class="login-box">
  <h2>Login DreamStay 🏨</h2>
  <?php
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $password = $_POST["password"];

        $correctUsername = "Aniket";
        $correctPassword = "1111";

        if ($username === $correctUsername && $password === $correctPassword) {
            // Redirect on success
            header("Location: home.html");
            exit();
        } else {
            $error = "❌ Invalid username or password";
        }
    }
  ?>

  <?php if ($error != "") echo "<p class='error'>$error</p>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</div>

</body>
</html>
