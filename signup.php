<?php
require_once 'config.php';

$error = '';
$errors = [];
$success = '';

// Check if already logged in
if (isLoggedIn()) {
    header("Location: Pharmacy.PHP");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = 'nurse'; // Default role for self-signup

    // Server-side validation accumulating all issues
    if ($username === '') { $errors[] = 'Username is required.'; }
    if ($email === '') { $errors[] = 'Email is required.'; }
    if ($full_name === '') { $errors[] = 'Full name is required.'; }
    if ($password === '') { $errors[] = 'Password is required.'; }
    if ($confirm_password === '') { $errors[] = 'Password confirmation is required.'; }

    if ($email !== '' && !validateEmail($email)) { $errors[] = 'Email must be a valid email address.'; }
    if ($password !== '' && !validatePassword($password)) { $errors[] = 'Password must be at least 6 characters.'; }
    if ($password !== '' && $confirm_password !== '' && $password !== $confirm_password) { $errors[] = 'Password and confirmation must match.'; }
    if ($username !== '' && strlen($username) < 3) { $errors[] = 'Username must be at least 3 characters.'; }

    if (empty($errors)) {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $errors[] = 'Username or email already exists.';
            }
            $stmt->close();
        }
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $role);
            if ($stmt->execute()) {
                $success = 'Account created successfully! You can now login.';
                // Clear form data
                $username = $email = $full_name = '';
            } else {
                $errors[] = 'Failed to create account. Please try again.';
            }
            $stmt->close();
        } else {
            $errors[] = 'Internal error preparing statement.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Pharmacy</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height:100%; }
        body {
            margin:0;
            padding:0;
            min-height:100vh;
            display:flex;
            flex-direction:column;
            background:#f0f2f5;
            font-family: Arial, sans-serif;
            color:#1c1e21;
        }
        .container {
            flex:1;
            width:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }
        .left {
            flex:1;
            padding-left:80px;
        }
        .left h1 {
            font-size:55px;
            color:#1877f2;
            margin:0 0 10px;
        }
        .left p {
            font-size:24px;
            max-width:480px;
            margin:0;
        }
        .right {
            width:420px;
            background:#fff;
            padding:24px 24px 30px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.2);
        }
        .right form { display:block; }
        .form-group { margin-bottom:14px; }
        label { display:block; font-size:12px; font-weight:600; color:#606770; margin-bottom:4px; }
        input[type="text"], input[type="email"], input[type="password"] {
            width:100%;
            padding:12px 14px;
            border:1px solid #dadde1;
            border-radius:6px;
            font-size:15px;
            background:#fff;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            outline:0;
            border-color:#1877f2;
            box-shadow:0 0 0 3px rgba(24,119,242,.15);
        }
        .signup-btn {
            width:100%;
            background:#42b72a;
            color:#fff;
            border:none;
            padding:14px;
            font-size:17px;
            font-weight:600;
            border-radius:6px;
            cursor:pointer;
            margin-top:6px;
        }
        .signup-btn:hover { background:#36a420; }
        .error, .success {
            padding:10px 12px;
            border-radius:6px;
            font-size:14px;
            margin-bottom:14px;
        }
        .error { background:#fdecea; color:#b71c1c; border:1px solid #f5c6cb; }
        .success { background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; }
        .login-link { text-align:center; font-size:13px; margin-top:16px; }
        .login-link a { color:#1877f2; font-weight:600; text-decoration:none; }
        .login-link a:hover { text-decoration:underline; }
        .note { margin-top:18px; font-size:12px; text-align:center; color:#606770; }
        @media (max-width:900px){
            .container { flex-direction:column; text-align:center; }
            .left { padding-left:0; margin-bottom:30px; }
            .left h1 { font-size:45px; }
            .left p { font-size:18px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <h1>pharmachy</h1>
            <p>Create your account to manage and access pharmacy services.</p>
        </div>
        <div class="right">
            <?php if(!empty($errors)): ?>
                <div class="error">
                    <ul style="margin:0;padding-left:18px;">
                        <?php foreach($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" value="<?= htmlspecialchars($full_name ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" value="<?= htmlspecialchars($username ?? '') ?>" required minlength="3">
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" placeholder="Minimum 6 characters" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required minlength="6">
                </div>
                <button type="submit" class="signup-btn">Create Account</button>
            </form>
            <div class="login-link">Already have an account? <a href="login.php">Log in</a></div>
            <p class="note">Self-signups become <strong>Nurse</strong> accounts. Other roles can be assigned later.</p>
        </div>
    </div>
</body>
</html>

