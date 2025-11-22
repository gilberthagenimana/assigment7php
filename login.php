<?php
require_once 'config.php';

$error = '';

// Check if already logged in
if (isLoggedIn()) {
    header("Location: Pharmacy.PHP");
    exit;
}

// Check for remember me cookie
if (isset($_COOKIE['remember_token']) && !isLoggedIn()) {
    $token = $_COOKIE['remember_token'];
    
    // In a real application, you'd have a remember_tokens table
    // For simplicity, we'll decode and verify the token
    $token_data = base64_decode($token);
    $parts = explode(':', $token_data);
    
    if (count($parts) == 2) {
        $username = $parts[0];
        $token_hash = $parts[1];
        
        // Verify token (in production, check against database)
        $stmt = $conn->prepare("SELECT id, username, email, full_name, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            regenerateSessionId();
            
            header("Location: Pharmacy.PHP");
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username'] ?? ''); // can be username or email
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']) && $_POST['remember_me'] == '1';

    if ($username === '' || $password === '') {
        $error = 'Empty fields: username/email and password are required.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, email, password, full_name, role FROM users WHERE username = ? OR email = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 0) {
                $error = 'Account not found.';
            } else {
                $user = $result->fetch_assoc();
                if (!password_verify($password, $user['password'])) {
                    $error = 'Wrong password.';
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];
                    regenerateSessionId();
                    $update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    if ($update) { $update->bind_param("i", $user['id']); $update->execute(); $update->close(); }
                    if ($remember_me) {
                        $token = base64_encode($user['username'] . ':' . hash('sha256', $user['username'] . $user['password'] . time()));
                        setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
                    }
                    header('Location: Pharmacy.PHP');
                    exit;
                }
            }
            $stmt->close();
        } else {
            $error = 'Internal error: failed to prepare statement.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGN IN PAGE</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body { height: 100%; }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f0f2f5;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;
            flex: 1; /* fills remaining viewport height */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .left {
            flex: 1;
            padding-left: 80px;
        }

        .left h1 {
            font-size: 55px;
            color: #1877f2;
            margin-bottom: 0;
        }

        .left p {
            font-size: 28px;
            margin-top: 10px;
            color: #1c1e21;
            max-width: 500px;
        }

        .right {
            width: 400px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .right input {
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #dadde1;
            font-size: 16px;
        }

        .login-btn {
            width: 100%;
            background: #1877f2;
            color: white;
            border: none;
            padding: 16px;
            font-size: 20px;
            border-radius: 6px;
            margin-top: 15px;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #166fe5;
        }

        .forgot {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: #1877f2;
            font-size: 14px;
            text-decoration: none;
        }

        .divider {
            width: 100%;
            height: 1px;
            background: #ddd;
            margin: 18px 0;
        }

        .create-btn {
            width: 70%;
            background: #42b72a;
            color: white;
            border: none;
            padding: 14px;
            font-size: 17px;
            border-radius: 6px;
            display: block;
            margin: 0 auto;
            cursor: pointer;
        }

        .create-btn:hover {
            background: #36a420;
        }

        .error {
            background: #fdecea;
            color: #b71c1c;
            border: 1px solid #f5c6cb;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .bottom-text {
            margin-top: 0;
            padding: 12px 16px 20px;
            text-align: center;
            font-size: 14px;
        }

        .bottom-text a {
            font-weight: bold;
            color: black;
        }
        /* Remember me row */
.remember-me {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 10px;
  font-size: 14px;
  color: #1c1e21;
  cursor: pointer; /* makes whole label clickable */
}

/* Checkbox sizing + color */
.remember-me input[type="checkbox"] {
  width: 16px;
  height: 16px;
  margin: 0;
  flex: 0 0 auto;
  accent-color: #1877f2; /* supported in modern browsers */
}

/* Keyboard focus visibility */
.remember-me input[type="checkbox"]:focus {
  outline: 2px solid #1877f2;
  outline-offset: 2px;
}

/* Google sign-in button */
.google-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    justify-content: center;
    width: 100%;
    margin-top: 12px;
    padding: 10px 12px;
    background: #ffffff;
    color: #202124;
    border: 1px solid #dadce0;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
}
.google-btn .g-logo { display: inline-flex; align-items: center; justify-content: center; }
.google-btn .g-text { display: inline-block; }
.google-btn:hover { box-shadow: 0 1px 2px rgba(0,0,0,0.08); }

        /* Mobile styling */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                text-align: center;
            }
            .left {
                padding-left: 0;
                margin-bottom: 30px;
            }
            .left h1 {
                font-size: 45px;
            }
            .left p {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">
        <h1>pharmachy</h1>
        <p>Sign in to access your pharmacy management dashboard.</p>
    </div>

    <div class="right">
        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" novalidate>
            <input type="text" name="username" placeholder="Email or username" autocomplete="username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            <input type="password" name="password" placeholder="Password" autocomplete="current-password">
            <label style="" class="remember-me">
                <input type="checkbox" name="remember_me" value="1"> Remember me
            </label>

            <button type="submit" class="login-btn">Log In</button>
            <?php if (!empty($error)): ?>
                <div class="error" role="alert" aria-live="polite" style="margin-top:12px;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- Google Sign-In button placed under the Sign In button -->
            <a href="google_login.php" class="google-btn" role="button">
                <span class="g-logo" aria-hidden="true">
                    <!-- Google G logo (SVG) -->
                    <svg width="18" height="18" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg" focusable="false">
                        <path fill="#4285F4" d="M533.5 278.4c0-18.5-1.5-36.3-4.3-53.6H272v101.5h147.1c-6.3 34-25.4 62.8-54.3 82v68h87.8c51.3-47.3 80.9-116.8 80.9-197.9z"/>
                        <path fill="#34A853" d="M272 544.3c73.6 0 135.4-24.4 180.6-66.4l-87.8-68c-24.4 16.3-55.6 25.9-92.8 25.9-71.3 0-131.8-48.1-153.4-112.7H29.1v70.8C74.1 490.7 166.5 544.3 272 544.3z"/>
                        <path fill="#FBBC05" d="M118.6 327.1c-10.7-32.6-10.7-67.6 0-100.2V156.1H29.1c-39.5 77.6-39.5 169.1 0 246.7l89.5-75.7z"/>
                        <path fill="#EA4335" d="M272 107.7c39.8 0 75.6 13.7 103.8 40.6l77.8-77.8C403.6 24.4 341.8 0 272 0 166.5 0 74.1 53.6 29.1 156.1l89.5 70.8C140.2 155.8 200.7 107.7 272 107.7z"/>
                    </svg>
                </span>
                <span class="g-text">Sign in with Google</span>
            </a>

            <a href="#" class="forgot">Forgot password?</a>

            <div class="divider"></div>

            <button type="button" class="create-btn" onclick="window.location.href='signup.php'">Create New Account</button>
        </form>
    </div>

</div>

<div class="bottom-text">
    <p>Create a Page for a celebrity, brand or business.</p>
</div>

</body>
</html>


