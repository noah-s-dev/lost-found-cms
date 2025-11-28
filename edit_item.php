<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/item.php';

// Check if user is logged in
require_login();

$item = new Item();
$errors = [];
$success_message = '';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('my_items.php');
}

$item_id = sanitize_input($_GET['id']);

// Get the item
$item_data = $item->getById($item_id);

if (!$item_data || $item_data['user_id'] != $_SESSION['user_id']) {
    redirect('my_items.php');
}

// Get categories for dropdown
$categories = $item->getCategories();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $data = [
        'title' => sanitize_input($_POST['title']),
        'description' => sanitize_input($_POST['description']),
        'category' => sanitize_input($_POST['category']),
        'status' => sanitize_input($_POST['status']),
        'location' => sanitize_input($_POST['location']),
        'date_lost_found' => sanitize_input($_POST['date_lost_found']),
        'contact_info' => sanitize_input($_POST['contact_info'])
    ];
    
    // Validate input
    $errors = $item->validate($data);
    
    if (empty($errors)) {
        $image_path = null;
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_result = upload_image($_FILES['image']);
            if ($upload_result['success']) {
                // Delete old image if exists
                if (!empty($item_data['image_path'])) {
                    delete_image($item_data['image_path']);
                }
                $image_path = $upload_result['filename'];
            } else {
                $errors[] = $upload_result['message'];
            }
        }
        
        if (empty($errors)) {
            $result = $item->update(
                $item_id,
                $_SESSION['user_id'],
                $data['title'],
                $data['description'],
                $data['category'],
                $data['status'],
                $data['location'],
                $data['date_lost_found'],
                $data['contact_info'],
                $image_path
            );
            
            if ($result['success']) {
                $success_message = $result['message'];
                // Refresh item data
                $item_data = $item->getById($item_id);
            } else {
                $errors[] = $result['message'];
                // Delete uploaded image if update failed
                if ($image_path) {
                    delete_image($image_path);
                }
            }
        }
    }
} else {
    // Pre-populate form with existing data
    $data = [
        'title' => $item_data['title'],
        'description' => $item_data['description'],
        'category' => $item_data['category'],
        'status' => $item_data['status'],
        'location' => $item_data['location'],
        'date_lost_found' => $item_data['date_lost_found'],
        'contact_info' => $item_data['contact_info']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo APP_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="browse.php">Browse Items</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_item.php">Report Item</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_items.php">My Items</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit Item</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success_message); ?>
                                <br><a href="my_items.php" class="alert-link">Back to my items</a>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Current Image Display -->
                        <?php if (!empty($item_data['image_path'])): ?>
                            <div class="mb-3">
                                <label class="form-label">Current Image</label>
                                <div>
                                    <img src="<?php echo UPLOAD_DIR . htmlspecialchars($item_data['image_path']); ?>" 
                                         class="img-thumbnail" style="max-width: 200px; max-height: 200px;" alt="Current item image">
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="lost" <?php echo $data['status'] == 'lost' ? 'selected' : ''; ?>>Lost</option>
                                    <option value="found" <?php echo $data['status'] == 'found' ? 'selected' : ''; ?>>Found</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Item Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($data['title']); ?>" 
                                       placeholder="e.g., Black iPhone 13, Blue backpack, etc." required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo htmlspecialchars($category['name']); ?>" 
                                                <?php echo $data['category'] == $category['name'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Provide detailed description including color, brand, size, distinctive features, etc." required><?php echo htmlspecialchars($data['description']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo htmlspecialchars($data['location']); ?>" 
                                       placeholder="Where was it lost/found? (e.g., Central Park, Main Library, etc.)" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="date_lost_found" class="form-label">Date Lost/Found</label>
                                <input type="date" class="form-control" id="date_lost_found" name="date_lost_found" 
                                       value="<?php echo htmlspecialchars($data['date_lost_found']); ?>" 
                                       max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="contact_info" class="form-label">Contact Information</label>
                                <textarea class="form-control" id="contact_info" name="contact_info" rows="2" 
                                          placeholder="How should people contact you? (email, phone, etc.)"><?php echo htmlspecialchars($data['contact_info']); ?></textarea>
                                <div class="form-text">This will be displayed publicly. Your registered email is private.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Update Image (Optional)</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">Upload a new photo to replace the current one (max 5MB). Leave empty to keep current image.</div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="my_items.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Item</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

