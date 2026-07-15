<?php

require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'];
$isAuthenticated = $_SESSION['isAuthenticated'];

// Check if user is authenticated
if (!$isAuthenticated) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $params = array();
    if (isset($_GET['id'])) {
        $params['id'] = intval($_GET['id']);
    }

    // Prepare SQL query
    $sql = 'SELECT * FROM المؤلفين';
    if (!empty($params)) {
        $sql .= ' WHERE id = :id';
    }

    // Execute query using PDO Prepared Statements
    $stmt = $pdo->prepare($sql);
    if (!empty($params)) {
        $stmt->bindParam(':id', $params['id']);
    }
    $stmt->execute();

    // Fetch and return results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($results);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    if (empty($input['name']) || empty($input['email'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Prepare SQL query
    $sql = 'INSERT INTO المؤلفين (name, email) VALUES (:name, :email)';

    // Execute query using PDO Prepared Statements
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->execute();

    // Return success response
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Author created successfully'));
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    if (empty($input['id']) || empty($input['name']) || empty($input['email'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Prepare SQL query
    $sql = 'UPDATE المؤلفين SET name = :name, email = :email WHERE id = :id';

    // Execute query using PDO Prepared Statements
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->execute();

    // Return success response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Author updated successfully'));
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate and sanitize input parameters
    $params = array();
    if (isset($_GET['id'])) {
        $params['id'] = intval($_GET['id']);
    }

    // Prepare SQL query
    $sql = 'DELETE FROM المؤلفين WHERE id = :id';

    // Execute query using PDO Prepared Statements
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $params['id']);
    $stmt->execute();

    // Return success response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Author deleted successfully'));
}

// Return error response for unsupported methods
else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}