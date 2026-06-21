**edit_أعمال.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/أعمال.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit أعمال';
$mod_slug = 'أعمال';

// Include header and navigation
include 'header.php';
?>

<!-- Edit أعمال form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-slate-900 mb-4"><?= $page_title ?></h2>
    <form id="edit-form" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['name'] ?>">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
            <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" rows="4"><?= $data['description'] ?></textarea>
        </div>
        <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-500 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Save Changes</button>
    </form>
</div>

<!-- JavaScript to populate form fields and handle submit -->
<script>
    const form = document.getElementById('edit-form');
    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');

    // Populate form fields
    fetch('../backend/أعمال.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            nameInput.value = data.name;
            descriptionInput.value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submit
    form.addEventListener('submit', event => {
        event.preventDefault();
        const formData = new FormData(form);
        fetch('../backend/أعمال.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.message);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/أعمال.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID not set']);
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if ID exists in database
// Replace with your database query
if (!isset($id)) {
    echo json_encode(['error' => 'Record not found']);
    exit;
}

// Get existing record details
// Replace with your database query
$data = [
    'name' => 'Existing Name',
    'description' => 'Existing Description'
];

// Output data as JSON
echo json_encode($data);
?>


Note: This code assumes you have a `header.php` and `footer.php` file that includes the HTML header and footer respectively. You'll need to replace the database queries in the `backend/أعمال.php` file with your actual database logic.