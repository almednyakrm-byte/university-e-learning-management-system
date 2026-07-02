<?php

// Include database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// Define routes for CRUD operations
$routes = array(
    'GET' => array(
        '/all' => 'get_all',
        '/:id' => 'get_by_id'
    ),
    'POST' => array(
        '/create' => 'create'
    ),
    'PUT' => array(
        '/update/:id' => 'update'
    ),
    'DELETE' => array(
        '/delete/:id' => 'delete'
    )
);

// Check if route exists
if (!isset($routes[$_SERVER['REQUEST_METHOD']][$route = $_SERVER['REQUEST_URI']])) {
    http_response_code(404);
    echo json_encode(array('error' => 'Route not found'));
    exit;
}

// Define function to get all records
function get_all() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM أساتذة');
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
}

// Define function to get record by ID
function get_by_id() {
    global $pdo;
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM أساتذة WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($record) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($record);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Record not found'));
    }
}

// Define function to create new record
function create() {
    global $pdo;
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['email']) || !isset($inputData['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }
    
    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($inputData['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($inputData['phone'], FILTER_SANITIZE_NUMBER_INT);
    
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Insert new record
    $stmt = $pdo->prepare('INSERT INTO أساتذة (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record created successfully'));
}

// Define function to update existing record
function update() {
    global $pdo;
    $id = $_GET['id'];
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['email']) || !isset($inputData['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }
    
    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($inputData['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($inputData['phone'], FILTER_SANITIZE_NUMBER_INT);
    
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Update existing record
    $stmt = $pdo->prepare('UPDATE أساتذة SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record updated successfully'));
}

// Define function to delete existing record
function delete() {
    global $pdo;
    $id = $_GET['id'];
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Delete existing record
    $stmt = $pdo->prepare('DELETE FROM أساتذة WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record deleted successfully'));
}

// Call the corresponding function based on the route
$routes[$_SERVER['REQUEST_METHOD']][$route]();

?>