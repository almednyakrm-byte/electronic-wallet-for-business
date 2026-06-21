<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if ($input === null) {
    $input = $_POST;
}

// Define table name
$tableName = 'عمليات_الدفع';

// Define validation rules
$validationRules = array(
    'id' => 'integer',
    'name' => 'string',
    'amount' => 'numeric',
    'date' => 'date'
);

// Validate input data
foreach ($validationRules as $field => $rule) {
    if (isset($input[$field])) {
        switch ($rule) {
            case 'integer':
                if (!is_int($input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid input: ' . $field));
                    exit;
                }
                break;
            case 'string':
                if (!is_string($input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid input: ' . $field));
                    exit;
                }
                break;
            case 'numeric':
                if (!is_numeric($input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid input: ' . $field));
                    exit;
                }
                break;
            case 'date':
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $input[$field])) {
                    http_response_code(400);
                    echo json_encode(array('error' => 'Invalid input: ' . $field));
                    exit;
                }
                break;
        }
    }
}

// Handle CRUD operations
if (isset($input['action'])) {
    switch ($input['action']) {
        case 'get':
            // GET all records
            $stmt = $pdo->prepare("SELECT * FROM $tableName");
            $stmt->execute();
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($records);
            break;
        case 'getById':
            // GET record by ID
            $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE id = :id");
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            $record = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($record) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode($record);
            } else {
                http_response_code(404);
                echo json_encode(array('error' => 'Record not found'));
            }
            break;
        case 'create':
            // CREATE new record
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden access'));
                exit;
            }
            $stmt = $pdo->prepare("INSERT INTO $tableName (name, amount, date) VALUES (:name, :amount, :date)");
            $stmt->bindParam(':name', $input['name']);
            $stmt->bindParam(':amount', $input['amount']);
            $stmt->bindParam(':date', $input['date']);
            $stmt->execute();
            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Record created successfully'));
            break;
        case 'update':
            // UPDATE existing record
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden access'));
                exit;
            }
            $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, amount = :amount, date = :date WHERE id = :id");
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':name', $input['name']);
            $stmt->bindParam(':amount', $input['amount']);
            $stmt->bindParam(':date', $input['date']);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Record updated successfully'));
            break;
        case 'delete':
            // DELETE existing record
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden access'));
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Record deleted successfully'));
            break;
        default:
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid action'));
            break;
    }
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Missing action parameter'));
}