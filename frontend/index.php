<?php
session_start();

// Check if user is authenticated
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
    <title>منصة إدارة الأبحاث</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">منصة إدارة الأبحاث</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً بكم</h2>
            <p>منصة إدارة الأبحاث</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">عدد الأبحاث</h3>
                    <p id="research-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">عدد المؤلفين</h3>
                    <p id="author-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">عدد المشاريع</h3>
                    <p id="project-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إدارة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">أبحاث</h3>
                    <a href="research.php" class="text-white hover:text-indigo-500">إدارة الأبحاث</a>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">المؤلفين</h3>
                    <a href="authors.php" class="text-white hover:text-indigo-500">إدارة المؤلفين</a>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">المشاريع</h3>
                    <a href="projects.php" class="text-white hover:text-indigo-500">إدارة المشاريع</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats from backend API
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('research-count').innerText = data.researchCount;
                document.getElementById('author-count').innerText = data.authorCount;
                document.getElementById('project-count').innerText = data.projectCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.

Note: You'll need to replace `/api/stats` with the actual URL of your backend API endpoint that returns the stats data.