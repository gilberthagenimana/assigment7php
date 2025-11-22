<?php
// Simulated Google sign-in for development/testing without real OAuth
// This script will find or create a local user with a Google-like identity
// and set the same session variables the application expects.
require_once __DIR__ . '/config.php';

// Use a fixed test identity (change if you want a different test user)
$email = 'google_user@example.com';
$username = 'google_user';
$full_name = 'Google User';

// Try to find existing user by email
$stmt = $conn->prepare("SELECT id, username, email, full_name, role FROM users WHERE email = ?");
if ($stmt) {
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['role'] = $row['role'] ?? 'nurse';
        regenerateSessionId();
        header('Location: Pharmacy.PHP');
        exit;
    }
    $stmt->close();
}

// If not found, create a new local user for the simulated Google account
$baseUsername = preg_replace('/[^a-z0-9_]/i', '', strstr($email, '@', true));
$usernameToUse = $baseUsername ?: $username;
$counter = 0;
while (true) {
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    if (!$check) break;
    $check->bind_param('ss', $usernameToUse, $email);
    $check->execute();
    $r = $check->get_result();
    if ($r && $r->num_rows === 0) { $check->close(); break; }
    $check->close();
    $counter++;
    $usernameToUse = $baseUsername . $counter;
}

$randomPass = bin2hex(random_bytes(8));
$hashed = password_hash($randomPass, PASSWORD_BCRYPT);
$role = 'nurse';
$insert = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
if ($insert) {
    $insert->bind_param('sssss', $usernameToUse, $email, $hashed, $full_name, $role);
    if ($insert->execute()) {
        $newId = $insert->insert_id;
        $_SESSION['user_id'] = $newId;
        $_SESSION['username'] = $usernameToUse;
        $_SESSION['email'] = $email;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['role'] = $role;
        regenerateSessionId();
        header('Location: Pharmacy.PHP');
        exit;
    }
    $insert->close();
}

// If creation failed, fall back to a simple session (still useful for testing)
$_SESSION['user'] = 'google_user';
header('Location: Pharmacy.PHP');
exit;
?>