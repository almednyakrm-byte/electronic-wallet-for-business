**list_مستخدمون.php**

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
    <title>مستخدمون</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1f2937;
            color: #ffffff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #ffffff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>مستخدمون</h1>
        <a href="index.php">الصفحة الرئيسية</a>
        <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">تسجيل الخروج</a>
    </div>
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <h2>قائمة المستخدمين</h2>
            <a href="create_مستخدمون.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة مستخدم جديد</a>
        </div>
        <div class="search-bar">
            <input type="search" id="search" placeholder="بحث...">
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المستخدم</th>
                    <th>البريد الإلكتروني</th>
                    <th>حالة الحساب</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $url = '../backend/مستخدمون.php';
                $response = file_get_contents($url);
                $records = json_decode($response, true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?php echo $record['username']; ?></td>
                        <td><?php echo $record['email']; ?></td>
                        <td><?php echo $record['status']; ?></td>
                        <td>
                            <a href="edit_مستخدمون.php?id=<?php echo $record['id']; ?>" class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');
        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const records = recordsTable.getElementsByTagName('tr');
            for (let i = 0; i < records.length; i++) {
                const record = records[i];
                const username = record.cells[0].textContent.toLowerCase();
                const email = record.cells[1].textContent.toLowerCase();
                if (username.includes(searchQuery) || email.includes(searchQuery)) {
                    record.style.display = 'table-row';
                } else {
                    record.style.display = 'none';
                }
            }
        });

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/مستخدمون.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حذف المستخدم بنجاح!');
                    window.location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف المستخدم!');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>

This code includes:

1. Session validation to ensure the user is logged in.
2. A premium Tailwind UI layout with a header navigation, current user info, and logout link.
3. A table showing the list of records with actions: Edit (link to edit_مستخدمون.php) and Delete (AJAX call to backend).
4. An 'Add New Item' button linking to create_مستخدمون.php.
5. A search bar filtering elements in real-time.
6. AJAX JavaScript (Fetch API) fetching list records from '../backend/مستخدمون.php' (GET) and DELETE requests.

Note: This code assumes that the backend API is implemented to handle GET and DELETE requests for the 'مستخدمون' module.