<?php
require_once 'config.php';

$message = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Fetch item
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header("Location: index.php");
    exit();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    
    if (!empty($name) && $price > 0 && !empty($category)) {
        try {
            $stmt = $pdo->prepare("UPDATE items SET name = ?, price = ?, category = ? WHERE id = ?");
            if ($stmt->execute([$name, $price, $category, $id])) {
                header("Location: index.php");
                exit();
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Please fill all fields correctly!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 600px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-warning mb-4"><i class="fas fa-edit"></i> Edit Item</h2>
        
        <?php echo $message; ?>
        
        <form method="POST" action="edit.php?id=<?= $id ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Item Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?= htmlspecialchars($item['name']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" 
                       value="<?= htmlspecialchars($item['price']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category" required>
                    <option value="">Choose...</option>
                    <option value="Electronics" <?= $item['category'] == 'Electronics' ? 'selected' : '' ?>>Electronics</option>
                    <option value="Furniture" <?= $item['category'] == 'Furniture' ? 'selected' : '' ?>>Furniture</option>
                    <option value="Appliances" <?= $item['category'] == 'Appliances' ? 'selected' : '' ?>>Appliances</option>
                    <option value="Clothing" <?= $item['category'] == 'Clothing' ? 'selected' : '' ?>>Clothing</option>
                    <option value="Books" <?= $item['category'] == 'Books' ? 'selected' : '' ?>>Books</option>
                    <option value="Other" <?= $item['category'] == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update Item
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>