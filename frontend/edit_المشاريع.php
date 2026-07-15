**edit_المشاريع.php**

<?php
// Session validation
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/المشاريع.php?id=' . $id;
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);

// Check if data is available
if ($data) {
    $project_name = $data['project_name'];
    $project_description = $data['project_description'];
    $project_status = $data['project_status'];
} else {
    echo 'Error fetching project data';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Project</h2>
        <form id="edit-project-form">
            <div class="mb-4">
                <label for="project_name" class="block text-sm font-medium text-slate-900">Project Name</label>
                <input type="text" id="project_name" name="project_name" class="block w-full p-2 pl-10 text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="<?= $project_name ?>">
            </div>
            <div class="mb-4">
                <label for="project_description" class="block text-sm font-medium text-slate-900">Project Description</label>
                <textarea id="project_description" name="project_description" class="block w-full p-2 pl-10 text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" rows="4"><?= $project_description ?></textarea>
            </div>
            <div class="mb-4">
                <label for="project_status" class="block text-sm font-medium text-slate-900">Project Status</label>
                <select id="project_status" name="project_status" class="block w-full p-2 pl-10 text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="active" <?= $project_status == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $project_status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Save Changes</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-project-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المشاريع.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert('Error updating project');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**Note:** Make sure to replace `<?= $_SESSION['mod_slug'] ?>` with the actual value of the `mod_slug` session variable. Also, ensure that the `backend/المشاريع.php` file is properly configured to handle PUT requests and update the project data accordingly.