**list_أعمال.php**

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
    <title>أعمال</title>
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
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffffff;
        }
        .header .nav-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header .nav-links a {
            color: #ffffff;
            text-decoration: none;
            margin: 0 1rem;
        }
        .header .nav-links a:hover {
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
            background-color: #1f2937;
            color: #ffffff;
        }
        .table td {
            background-color: #f7f7f7;
        }
        .table td a {
            text-decoration: none;
            color: #1f2937;
        }
        .table td a:hover {
            text-decoration: underline;
        }
        .search-bar {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar button {
            background-color: #1f2937;
            color: #ffffff;
            border: none;
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }
        .search-bar button:hover {
            background-color: #1f2937;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="logo">أعمال</h1>
        <div class="nav-links">
            <a href="index.php">الرئيسية</a>
            <a href="profile.php"><?= $_SESSION['username']; ?></a>
            <a href="logout.php">تسجيل الخروج</a>
        </div>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">قائمة الأعمال</h1>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="بحث...">
            <button id="search-button">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم العمل</th>
                    <th>وصف العمل</th>
                    <th>تاريخ الإضافة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <?php
                // Fetch list records from backend
                $url = '../backend/أعمال.php';
                $response = file_get_contents($url);
                $data = json_decode($response, true);
                foreach ($data as $record) {
                    ?>
                    <tr>
                        <td><?= $record['name']; ?></td>
                        <td><?= $record['description']; ?></td>
                        <td><?= $record['added_at']; ?></td>
                        <td>
                            <a href="edit_أعمال.php?id=<?= $record['id']; ?>">تعديل</a>
                            <button class="delete-button" data-id="<?= $record['id']; ?>">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
        <button class="add-button" onclick="location.href='create_أعمال.php'">إضافة جديد</button>
    </div>

    <script>
        // Search bar functionality
        const searchInput = document.getElementById('search-input');
        const searchButton = document.getElementById('search-button');
        const tableBody = document.getElementById('table-body');

        searchButton.addEventListener('click', () => {
            const searchQuery = searchInput.value;
            fetch('../backend/أعمال.php?search=' + searchQuery)
                .then(response => response.json())
                .then(data => {
                    tableBody.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.name}</td>
                            <td>${record.description}</td>
                            <td>${record.added_at}</td>
                            <td>
                                <a href="edit_أعمال.php?id=${record.id}">تعديل</a>
                                <button class="delete-button" data-id="${record.id}">حذف</button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                });
        });

        // Delete record functionality
        const deleteButtons = document.querySelectorAll('.delete-button');
        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                const id = button.dataset.id;
                fetch('../backend/أعمال.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        button.parentNode.parentNode.remove();
                    } else {
                        alert('Error deleting record');
                    }
                });
            });
        });
    </script>
</body>
</html>

Note: This code assumes that the backend API is already implemented and returns a JSON response with the list of records. The `fetch` API is used to make requests to the backend API.