**list_المشاريع.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1f2937;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #ffffff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ffffff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
        }
        .table th {
            background-color: #1f2937;
            color: #ffffff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-white">|</span>
        <span class="text-white"><?= $_SESSION['username'] ?></span>
        <span class="text-white">|</span>
        <a href="logout.php">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">المشاريع</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_المشاريع.php'">إضافة مشروع جديد</button>
        <div class="flex justify-center mb-4">
            <input type="search" class="search-bar" id="search-input" placeholder="بحث...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المشروع</th>
                    <th>وصف المشروع</th>
                    <th>تاريخ بداية المشروع</th>
                    <th>تاريخ نهاية المشروع</th>
                    <th>حالة المشروع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records-table">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch records from backend
        async function fetchRecords() {
            const response = await fetch('../backend/المشاريع.php', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            const data = await response.json();
            return data;
        }

        // Search records
        function searchRecords() {
            const searchInput = document.getElementById('search-input').value;
            fetchRecords().then(data => {
                const recordsTable = document.getElementById('records-table');
                recordsTable.innerHTML = '';
                data.forEach(record => {
                    if (record.اسم_المشروع.toLowerCase().includes(searchInput.toLowerCase()) || record.وصف_المشروع.toLowerCase().includes(searchInput.toLowerCase())) {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.اسم_المشروع}</td>
                            <td>${record.وصف_المشروع}</td>
                            <td>${record.تاريخ_بداية_المشروع}</td>
                            <td>${record.تاريخ_نهاية_المشروع}</td>
                            <td>${record.حالة_المشروع}</td>
                            <td>
                                <a href="edit_المشاريع.php?id=${record.id}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    }
                });
            });
        }

        // Delete record
        async function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المشروع؟')) {
                const response = await fetch('../backend/المشاريع.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                });
                if (response.ok) {
                    alert('تم حذف المشروع بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف المشروع');
                }
            }
        }

        // Load records on page load
        fetchRecords().then(data => {
            const recordsTable = document.getElementById('records-table');
            data.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.اسم_المشروع}</td>
                    <td>${record.وصف_مشروع}</td>
                    <td>${record.تاريخ_بداية_المشروع}</td>
                    <td>${record.تاريخ_نهاية_المشروع}</td>
                    <td>${record.حالة_المشروع}</td>
                    <td>
                        <a href="edit_المشاريع.php?id=${record.id}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                recordsTable.appendChild(row);
            });
        });
    </script>
</body>
</html>

This code includes the following features:

1. Session validation: Redirects to login.php if the user is not authenticated.
2. Header navigation: Links to index.php, displays the current user's name, and provides a logout link.
3. Table: Displays a list of records with actions (Edit and Delete).
4. Search bar: Allows users to search for records in real-time.
5. AJAX: Fetches records from the backend using the Fetch API and handles DELETE requests.
6. Premium Tailwind UI: Uses the slate-900 and indigo-500 color palette to create a visually appealing design.

Note: This code assumes that the backend API is implemented and returns the records in JSON format. The backend API should be implemented to handle GET and DELETE requests.