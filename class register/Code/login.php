<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <h1> Login</h1>
            
            <?php
            session_start();
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $username = $_POST['username'] ?? '';
                $password = $_POST['password'] ?? '';
                
                if ($username === 'admin' && $password === 'admin') {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['username'] = $username;
                    header('Location: index.php');
                    exit();
                } else {
                    echo '<div class="message error">' . htmlspecialchars('Username o password non validi') . '</div>';
                }
            }
            
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus> <!-- obbligatorio e focus su username -->
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required> 
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Accedi</button>
            </form>
            
            <p class="login-hint">
                Demo: username <code>admin</code> | password <code>admin</code>
            </p>
        </div>
    </div>
</body>
</html>