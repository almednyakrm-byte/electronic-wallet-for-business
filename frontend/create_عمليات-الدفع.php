**create_عمليات-الدفع.php**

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

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $amount = trim($_POST['amount']);
    $date = trim($_POST['date']);
    $description = trim($_POST['description']);

    // Check if fields are not empty
    if (!empty($name) && !empty($amount) && !empty($date) && !empty($description)) {
        // Insert data into database
        $sql = "INSERT INTO عمليات_الدفع (name, amount, date, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $amount, $date, $description);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_عمليات-الدفع.php');
        exit;
    } else {
        // Display error message
        $error = 'Please fill in all fields.';
    }
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Create New عمليات الدفع</h2>
    <form action="" method="post" class="space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter name">
        </div>
        <div>
            <label for="amount" class="block text-sm font-medium text-slate-900">Amount</label>
            <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter amount">
        </div>
        <div>
            <label for="date" class="block text-sm font-medium text-slate-900">Date</label>
            <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter date">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
            <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter description"></textarea>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Create</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500"><?= $error ?></p>
    <?php endif; ?>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_عمليات-الدفع.js**
javascript
$(document).ready(function() {
    // Submit form via AJAX
    $('form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/عمليات-الدفع.php',
            data: formData,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_عمليات-الدفع.php';
                } else {
                    alert('Error creating new record.');
                }
            }
        });
    });
});


**backend/عمليات-الدفع.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $amount = trim($_POST['amount']);
    $date = trim($_POST['date']);
    $description = trim($_POST['description']);

    // Check if fields are not empty
    if (!empty($name) && !empty($amount) && !empty($date) && !empty($description)) {
        // Insert data into database
        $sql = "INSERT INTO عمليات_الدفع (name, amount, date, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $amount, $date, $description);
        $stmt->execute();

        // Return success message
        echo 'success';
    } else {
        // Return error message
        echo 'Error creating new record.';
    }
}