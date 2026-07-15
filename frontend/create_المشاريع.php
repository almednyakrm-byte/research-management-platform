**create_المشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $start_date = trim($_POST['start_date']);
    $end_date = trim($_POST['end_date']);

    if (empty($name) || empty($description) || empty($start_date) || empty($end_date)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert new record
        $sql = "INSERT INTO المشاريع (name, description, start_date, end_date) VALUES ('$name', '$description', '$start_date', '$end_date')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list page
            header('Location: list_المشاريع.php');
            exit;
        } else {
            $error = 'Error inserting record';
        }
    }
}

// Include header
require_once '../includes/header.php';

?>

<!-- Create Project Form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Create New Project</h2>
    <form id="create-project-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-900">Project Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-slate-900">Project Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
        </div>
        <div class="mb-4">
            <label for="start_date" class="block text-sm font-medium text-slate-900">Start Date:</label>
            <input type="date" id="start_date" name="start_date" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="mb-4">
            <label for="end_date" class="block text-sm font-medium text-slate-900">End Date:</label>
            <input type="date" id="end_date" name="end_date" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Project</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500 mt-2"><?= $error ?></p>
    <?php endif; ?>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>

<script>
    $(document).ready(function() {
        $('#create-project-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/المشاريع.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_المشاريع.php';
                    } else {
                        alert('Error creating project');
                    }
                }
            });
        });
    });
</script>

**Note:** This code assumes you have a database connection established in `db.php` and a `list_المشاريع.php` page to redirect to after creating a new project. You'll need to modify the code to fit your specific database schema and requirements. Additionally, this code uses the `mysqli` extension for database interactions, but you may want to consider using a more modern extension like `PDO` or `mysqli` with prepared statements for better security.