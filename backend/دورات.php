<?php

require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the user role
$userRole = $_SESSION['user_role'];

// Handle GET request
if ($method === 'GET') {
    // Get the course ID from the URL query string
    $courseId = $_GET['id'] ?? null;

    // Check if the user is an admin to allow editing/deleting
    if ($courseId && $userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get all courses or a single course by ID
    if ($courseId) {
        $stmt = $pdo->prepare('SELECT * FROM دورات WHERE id = :id');
        $stmt->bindParam(':id', $courseId);
        $stmt->execute();
        $course = $stmt->fetch();
        if (!$course) {
            http_response_code(404);
            echo json_encode(['error' => 'Not Found']);
            exit;
        }
        echo json_encode($course);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM دورات');
        $stmt->execute();
        $courses = $stmt->fetchAll();
        echo json_encode($courses);
    }
}

// Handle POST request
if ($method === 'POST') {
    // Get the course data from the request body
    $courseData = json_decode(file_get_contents('php://input'), true);

    // Validate the course data
    if (!isset($courseData['name']) || !isset($courseData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the course data
    $courseData['name'] = htmlspecialchars($courseData['name']);
    $courseData['description'] = htmlspecialchars($courseData['description']);

    // Insert the course into the database
    $stmt = $pdo->prepare('INSERT INTO دورات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $courseData['name']);
    $stmt->bindParam(':description', $courseData['description']);
    $stmt->execute();

    // Return the newly created course
    $courseId = $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT * FROM دورات WHERE id = :id');
    $stmt->bindParam(':id', $courseId);
    $stmt->execute();
    $course = $stmt->fetch();
    echo json_encode($course);
}

// Handle PUT request
if ($method === 'PUT') {
    // Get the course ID and data from the URL query string and request body
    $courseId = $_GET['id'];
    $courseData = json_decode(file_get_contents('php://input'), true);

    // Check if the user is an admin to allow editing
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate the course data
    if (!isset($courseData['name']) || !isset($courseData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the course data
    $courseData['name'] = htmlspecialchars($courseData['name']);
    $courseData['description'] = htmlspecialchars($courseData['description']);

    // Update the course in the database
    $stmt = $pdo->prepare('UPDATE دورات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $courseId);
    $stmt->bindParam(':name', $courseData['name']);
    $stmt->bindParam(':description', $courseData['description']);
    $stmt->execute();

    // Return the updated course
    $stmt = $pdo->prepare('SELECT * FROM دورات WHERE id = :id');
    $stmt->bindParam(':id', $courseId);
    $stmt->execute();
    $course = $stmt->fetch();
    echo json_encode($course);
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Get the course ID from the URL query string
    $courseId = $_GET['id'];

    // Check if the user is an admin to allow deleting
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete the course from the database
    $stmt = $pdo->prepare('DELETE FROM دورات WHERE id = :id');
    $stmt->bindParam(':id', $courseId);
    $stmt->execute();

    // Return a success message
    echo json_encode(['message' => 'Course deleted successfully']);
}