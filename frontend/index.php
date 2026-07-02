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
    <title>نظام إدارة الجامعات الإلكترونية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 h-screen">
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphism w-1/2 md:w-1/3 lg:w-1/4 p-10 bg-slate-900 text-white rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold mb-5">نظام إدارة الجامعات الإلكترونية</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
            <div class="mt-10">
                <h2 class="text-2xl font-bold mb-5">إحصائيات</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-slate-800 rounded-lg p-4 text-white">
                        <h3 class="text-lg font-bold mb-2">طلاب</h3>
                        <p id="students-count"></p>
                    </div>
                    <div class="bg-slate-800 rounded-lg p-4 text-white">
                        <h3 class="text-lg font-bold mb-2">أساتذة</h3>
                        <p id="teachers-count"></p>
                    </div>
                    <div class="bg-slate-800 rounded-lg p-4 text-white">
                        <h3 class="text-lg font-bold mb-2">دورات</h3>
                        <p id="courses-count"></p>
                    </div>
                </div>
            </div>
            <div class="mt-10">
                <h2 class="text-2xl font-bold mb-5">روابط سريعة</h2>
                <ul class="list-none">
                    <li class="mb-4">
                        <a href="#" class="text-white hover:text-indigo-500">طلاب</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="text-white hover:text-indigo-500">أساتذة</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="text-white hover:text-indigo-500">دورات</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="text-white hover:text-indigo-500">مقررات</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('students-count').innerText = data.students_count;
                document.getElementById('teachers-count').innerText = data.teachers_count;
                document.getElementById('courses-count').innerText = data.courses_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a glassmorphism design for the dashboard layout. It also includes a session check to redirect to the login page if the user is not authenticated. The stats are fetched dynamically via a Javascript API call to the backend files.

Note: You need to create a backend file `api/stats.php` to handle the API request and return the stats data in JSON format.