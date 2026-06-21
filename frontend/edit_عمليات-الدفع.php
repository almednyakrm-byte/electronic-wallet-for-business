**edit_عمليات-الدفع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$data = json_decode(file_get_contents('../backend/عمليات-الدفع.php?id=' . $id), true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title
$page_title = 'تعديل عمليات الدفع';

// Include header
include 'header.php';

?>

<!-- Main content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 2xl:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900">اسم العملية</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">وصف العملية</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" rows="4"><?= $data['description'] ?></textarea>
            </div>
            <div>
                <label for="amount" class="block text-sm font-medium text-slate-900">مبلغ العملية</label>
                <input type="number" id="amount" name="amount" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['amount'] ?>">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-slate-900">حالة العملية</label>
                <select id="status" name="status" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="pending" <?= $data['status'] == 'pending' ? 'selected' : '' ?>>قيد الانتظار</option>
                    <option value="completed" <?= $data['status'] == 'completed' ? 'selected' : '' ?>>مكتملة</option>
                </select>
            </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">تعديل</button>
    </form>
</div>

<!-- JavaScript -->
<script>
    // Fetch existing record details
    fetch('../backend/عمليات-الدفع.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('amount').value = data.amount;
            document.getElementById('status').value = data.status;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Get form data
        const formData = new FormData(event.target);

        // Send PUT request
        fetch('../backend/عمليات-الدفع.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                // Redirect to list page
                window.location.href = 'list_عمليات-الدفع.php';
            })
            .catch(error => console.error(error));
    });
</script>

<!-- Include footer -->
<?php include 'footer.php'; ?>


**backend/عمليات-الدفع.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo 'Error: ID not set.';
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if ID is numeric
if (!is_numeric($id)) {
    echo 'Error: ID is not numeric.';
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    echo 'Error: Connection failed.';
    exit;
}

// Query to fetch existing record details
$query = "SELECT * FROM عمليات_الدفع WHERE id = '$id'";

// Execute query
$result = $conn->query($query);

// Check if record exists
if ($result->num_rows > 0) {
    // Fetch record details
    $row = $result->fetch_assoc();

    // Output record details as JSON
    echo json_encode($row);
} else {
    echo 'Error: Record not found.';
}

// Close connection
$conn->close();
?>