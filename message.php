<?php
header('Content-Type: application/json');
session_start();

$conn = new mysqli("localhost", "root", "", "rusagraphy_db");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

$action = $_POST['action'] ?? '';

// ══════════════════════════════════════
//  REGISTER
// ══════════════════════════════════════
if ($action === 'register') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';

    if (empty($fullname) || empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    $check = $conn->prepare("SELECT id FROM message WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "This email is already registered"]);
        exit;
    }
    $check->close();

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt   = $conn->prepare("INSERT INTO message (fullname, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $email, $hashed);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Account created successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed. Please try again."]);
    }
    $stmt->close();

// ══════════════════════════════════════
//  LOGIN
// ══════════════════════════════════════
} elseif ($action === 'login') {
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Email and password are required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, fullname, password, is_admin FROM message WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "No account found with that email"]);
        exit;
    }

    // ✅ $fullname not $email
    $stmt->bind_result($id, $fullname, $hashed, $is_admin);
    $stmt->fetch();

    if (!password_verify($password, $hashed)) {
        echo json_encode(["status" => "error", "message" => "Incorrect password"]);
        exit;
    }

    $_SESSION['user_id']   = $id;
    $_SESSION['user_name'] = $fullname;
    $_SESSION['is_admin']  = $is_admin;
    echo json_encode(["status" => "success", "message" => "Welcome back, " . $fullname . "!"]);
    $stmt->close();

// ══════════════════════════════════════
//  CONTACT
// ══════════════════════════════════════
} elseif ($action === 'contact') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $message  = trim($_POST['message']  ?? '');

    if (empty($fullname) || empty($email) || empty($message)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO contacts (fullname, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $email, $message);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Message sent successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to send message. Try again."]);
    }
    $stmt->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid action"]);
}

$conn->close();
