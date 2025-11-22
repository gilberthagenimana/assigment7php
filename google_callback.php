<?php
require_once __DIR__ . '/config.php';

// Basic validation
if (!isset($_GET['code']) || !isset($_GET['state'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['oauth2state']) || $_GET['state'] !== $_SESSION['oauth2state']) {
    unset($_SESSION['oauth2state']);
    die('Invalid OAuth state.');
}

$code = $_GET['code'];

// Exchange authorization code for tokens
$tokenUrl = 'https://oauth2.googleapis.com/token';
$postFields = [
    'code' => $code,
    'client_id' => $google_client_id,
    'client_secret' => $google_client_secret,
    'redirect_uri' => $google_redirect_uri,
    'grant_type' => 'authorization_code'
];

$ch = curl_init($tokenUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    die('Token request failed: ' . htmlspecialchars($err));
}

$tokenData = json_decode($response, true);
if (!$tokenData || isset($tokenData['error'])) {
    $errMsg = $tokenData['error_description'] ?? ($tokenData['error'] ?? 'Unknown token error');
    die('Token error: ' . htmlspecialchars($errMsg));
}

$accessToken = $tokenData['access_token'] ?? null;
if (!$accessToken) {
    die('No access token received from Google.');
}

// Get user info
$ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
$userInfoResp = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    die('Userinfo request failed: ' . htmlspecialchars($err));
}

$user = json_decode($userInfoResp, true);
if (!$user || !isset($user['email'])) {
    die('Unable to retrieve user email from Google.');
}

$email = $user['email'];
$full_name = $user['name'] ?? ($user['given_name'] ?? '');

// Check if a local user with this email exists
$stmt = $conn->prepare("SELECT id, username, email, full_name, role FROM users WHERE email = ?");
if (!$stmt) { die('Database error: failed to prepare statement.'); }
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

// Create a new local user using the Google email
$baseUsername = preg_replace('/[^a-z0-9_]/i', '', strstr($email, '@', true));
$username = $baseUsername ?: 'guser';
$counter = 0;
while (true) {
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param('ss', $username, $email);
    $check->execute();
    $r = $check->get_result();
    if ($r && $r->num_rows === 0) break;
    $counter++;
    $username = $baseUsername . $counter;
}

$randomPass = bin2hex(random_bytes(8));
$hashed = password_hash($randomPass, PASSWORD_BCRYPT);
$role = 'nurse';
$insert = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
if (!$insert) { die('Failed to prepare insert statement.'); }
$insert->bind_param('sssss', $username, $email, $hashed, $full_name, $role);
if ($insert->execute()) {
    $newId = $insert->insert_id;
    $_SESSION['user_id'] = $newId;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['role'] = $role;
    regenerateSessionId();
    header('Location: Pharmacy.PHP');
    exit;
} else {
    die('Failed to create user account for Google user.');
}

?>