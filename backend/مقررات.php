<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON or POST request
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

// Define CRUD operations
function getMqrats() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM mqrats');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function createMqrat() {
    global $pdo;
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $data = array(
        'name' => trim($input['name']),
        'description' => trim($input['description']),
        'created_by' => $_SESSION['user_id']
    );
    $stmt = $pdo->prepare('INSERT INTO mqrats (name, description, created_by) VALUES (:name, :description, :created_by)');
    $stmt->execute($data);
    http_response_code(201);
    echo json_encode(array('message' => 'Mqrat created successfully'));
}

function updateMqrat() {
    global $pdo;
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $id = $input['id'];
    $data = array(
        'name' => trim($input['name']),
        'description' => trim($input['description']),
        'updated_by' => $_SESSION['user_id']
    );
    $stmt = $pdo->prepare('UPDATE mqrats SET name = :name, description = :description, updated_by = :updated_by WHERE id = :id');
    $stmt->execute($data);
    http_response_code(200);
    echo json_encode(array('message' => 'Mqrat updated successfully'));
}

function deleteMqrat() {
    global $pdo;
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $id = $input['id'];
    $stmt = $pdo->prepare('DELETE FROM mqrats WHERE id = :id');
    $stmt->execute(array('id' => $id));
    http_response_code(200);
    echo json_encode(array('message' => 'Mqrat deleted successfully'));
}

// Handle HTTP requests
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $mqrats = getMqrats();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($mqrats);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($input['id'])) {
        updateMqrat();
    } else {
        createMqrat();
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $input['id'];
    $stmt = $pdo->prepare('SELECT * FROM mqrats WHERE id = :id');
    $stmt->execute(array('id' => $id));
    $mqrat = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($mqrat) {
        updateMqrat();
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Mqrat not found'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    deleteMqrat();
}

?>