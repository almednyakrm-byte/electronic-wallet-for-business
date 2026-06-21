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
    <title>تطبيق محفظة إلكترونية للأعمال</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">تطبيق محفظة إلكترونية للأعمال</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً</h2>
            <p class="text-lg">أهلاً بك في تطبيق محفظة إلكترونية للأعمال</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">مستخدمون</h3>
                    <p class="text-lg" id="users-count"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">أعمال</h3>
                    <p class="text-lg" id="businesses-count"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">عمليات الدفع</h3>
                    <p class="text-lg" id="transactions-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-none mb-0">
                <li class="mb-2">
                    <a href="users.php" class="text-lg font-bold hover:text-indigo-500">مستخدمون</a>
                </li>
                <li class="mb-2">
                    <a href="businesses.php" class="text-lg font-bold hover:text-indigo-500">أعمال</a>
                </li>
                <li class="mb-2">
                    <a href="transactions.php" class="text-lg font-bold hover:text-indigo-500">عمليات الدفع</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('users-count').textContent = data.usersCount;
                document.getElementById('businesses-count').textContent = data.businessesCount;
                document.getElementById('transactions-count').textContent = data.transactionsCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API endpoint at `/api/stats` that returns a JSON response with the following structure:
json
{
    "usersCount": 10,
    "businessesCount": 5,
    "transactionsCount": 20
}

You'll need to replace this with your actual API endpoint and response structure.

Note that this code uses the `fetch` API to make a GET request to the API endpoint. If you're using a different backend framework or API library, you may need to modify the code accordingly.

Also, this code assumes that you have a `logout.php` file that handles user logout logic. You'll need to create this file and implement the necessary logic.

Finally, this code uses Tailwind CSS classes to style the dashboard layout. You'll need to install Tailwind CSS and configure it in your project for this code to work.