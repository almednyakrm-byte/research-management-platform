<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Prepare the SQL query to select the user
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the user exists
        if ($result->num_rows > 0) {
            // Fetch the user data
            $user = $result->fetch_assoc();

            // Verify the password using password_verify()
            if (password_verify($password, $user['password'])) {
                // If the password is correct, log the user in and return a JSON response
                $_SESSION['user_id'] = $user['id'];
                echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
                exit;
            } else {
                // If the password is incorrect, return a JSON response indicating an error
                echo json_encode(array('status' => 'error', 'message' => 'Invalid password'));
                exit;
            }
        } else {
            // If the user does not exist, return a JSON response indicating an error
            echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
            exit;
        }
    } else {
        // If the username or password is not set, return a JSON response indicating an error
        echo json_encode(array('status' => 'error', 'message' => 'Missing username or password'));
        exit;
    }
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Check if the username and email are valid
        if (preg_match('/^[a-zA-Z0-9]+$/', $username) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Prepare the SQL query to insert the user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, password_hash($password, PASSWORD_DEFAULT));
            $stmt->execute();

            // Check if the user was inserted successfully
            if ($stmt->affected_rows > 0) {
                // If the user was inserted, return a JSON response indicating success
                echo json_encode(array('status' => 'success', 'message' => 'User registered successfully'));
                exit;
            } else {
                // If the user was not inserted, return a JSON response indicating an error
                echo json_encode(array('status' => 'error', 'message' => 'Failed to register user'));
                exit;
            }
        } else {
            // If the username or email is invalid, return a JSON response indicating an error
            echo json_encode(array('status' => 'error', 'message' => 'Invalid username or email'));
            exit;
        }
    } else {
        // If the username, email, or password is not set, return a JSON response indicating an error
        echo json_encode(array('status' => 'error', 'message' => 'Missing username, email, or password'));
        exit;
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(array('status' => 'logged_out'));
    exit;
}

// If no action is specified, return a JSON response indicating an error
echo json_encode(array('status' => 'error', 'message' => 'Invalid action'));
exit;