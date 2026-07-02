<?php

// Include database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['id'])) {
    // Get student by ID
    $stmt = $pdo->prepare('SELECT * FROM طلاب WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $student = $stmt->fetch();
    if ($student) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($student);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif (isset($_GET['all'])) {
    // Get all students
    $stmt = $pdo->prepare('SELECT * FROM طلاب');
    $stmt->execute();
    $students = $stmt->fetchAll();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($students);
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad request'));
}

// Handle POST request
if (isset($input['name']) && isset($input['email']) && isset($input['phone'])) {
    // Validate input
    if (!preg_match('/^[a-zA-Z ]+$/', $input['name'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid name'));
        exit;
    }
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid email'));
        exit;
    }
    if (!preg_match('/^\d{10}$/', $input['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid phone'));
        exit;
    }

    // Sanitize input
    $name = $pdo->quote($input['name']);
    $email = $pdo->quote($input['email']);
    $phone = $pdo->quote($input['phone']);

    // Insert student
    $stmt = $pdo->prepare('INSERT INTO طلاب (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(array('message' => 'Student created successfully'));
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad request'));
}

// Handle PUT request
if (isset($input['id']) && isset($input['name']) && isset($input['email']) && isset($input['phone'])) {
    // Validate input
    if (!preg_match('/^[a-zA-Z ]+$/', $input['name'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid name'));
        exit;
    }
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid email'));
        exit;
    }
    if (!preg_match('/^\d{10}$/', $input['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid phone'));
        exit;
    }

    // Sanitize input
    $name = $pdo->quote($input['name']);
    $email = $pdo->quote($input['email']);
    $phone = $pdo->quote($input['phone']);

    // Update student
    $stmt = $pdo->prepare('UPDATE طلاب SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Student updated successfully'));
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad request'));
}

// Handle DELETE request
if (isset($input['id'])) {
    // Delete student
    $stmt = $pdo->prepare('DELETE FROM طلاب WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Student deleted successfully'));
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad request'));
}