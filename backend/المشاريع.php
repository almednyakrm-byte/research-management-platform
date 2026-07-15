<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['role'];
$userID = $_SESSION['id'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Check if user is logged in
if (!isset($userID)) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $projectId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if project ID is provided
    if (!$projectId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid project ID']);
        exit;
    }

    // Prepare SQL query to select project by ID
    $sql = 'SELECT * FROM المشاريع WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $projectId);
    $stmt->execute();

    // Fetch project data
    $projectData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if project exists
    if (!$projectData) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }

    // Return project data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($projectData);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input parameters
    $projectName = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $projectDescription = filter_var($inputData['description'] ?? null, FILTER_SANITIZE_STRING);
    $projectStatus = filter_var($inputData['status'] ?? null, FILTER_SANITIZE_STRING);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to insert new project
    $sql = 'INSERT INTO المشاريع (name, description, status, created_by) VALUES (:name, :description, :status, :created_by)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $projectName);
    $stmt->bindParam(':description', $projectDescription);
    $stmt->bindParam(':status', $projectStatus);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Return new project ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input parameters
    $projectId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    $projectName = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $projectDescription = filter_var($inputData['description'] ?? null, FILTER_SANITIZE_STRING);
    $projectStatus = filter_var($inputData['status'] ?? null, FILTER_SANITIZE_STRING);

    // Check if project ID is provided
    if (!$projectId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid project ID']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to update project by ID
    $sql = 'UPDATE المشاريع SET name = :name, description = :description, status = :status WHERE id = :id AND created_by = :created_by';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $projectId);
    $stmt->bindParam(':name', $projectName);
    $stmt->bindParam(':description', $projectDescription);
    $stmt->bindParam(':status', $projectStatus);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Check if project was updated
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input parameters
    $projectId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if project ID is provided
    if (!$projectId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid project ID']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to delete project by ID
    $sql = 'DELETE FROM المشاريع WHERE id = :id AND created_by = :created_by';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $projectId);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Check if project was deleted
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project deleted successfully']);
    exit;
}

// Return error message for unsupported HTTP method
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;