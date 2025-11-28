<?php
require_once 'config.php';

class Item {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    // Add new item
    public function add($user_id, $title, $description, $category, $status, $location, $date_lost_found, $contact_info, $image_path = null) {
        try {
            $query = "INSERT INTO items (user_id, title, description, category, status, location, date_lost_found, contact_info, image_path) 
                     VALUES (:user_id, :title, :description, :category, :status, :location, :date_lost_found, :contact_info, :image_path)";
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':location', $location);
            $stmt->bindParam(':date_lost_found', $date_lost_found);
            $stmt->bindParam(':contact_info', $contact_info);
            $stmt->bindParam(':image_path', $image_path);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Item reported successfully', 'item_id' => $this->db->lastInsertId()];
            } else {
                return ['success' => false, 'message' => 'Failed to report item'];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Update item
    public function update($id, $user_id, $title, $description, $category, $status, $location, $date_lost_found, $contact_info, $image_path = null) {
        try {
            // Get current item to check ownership and existing image
            $current_item = $this->getById($id);
            if (!$current_item || $current_item['user_id'] != $user_id) {
                return ['success' => false, 'message' => 'Item not found or access denied'];
            }
            
            // If no new image provided, keep the existing one
            if ($image_path === null) {
                $image_path = $current_item['image_path'];
            }
            
            $query = "UPDATE items 
                     SET title = :title, description = :description, category = :category, 
                         status = :status, location = :location, date_lost_found = :date_lost_found, 
                         contact_info = :contact_info, image_path = :image_path 
                     WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':location', $location);
            $stmt->bindParam(':date_lost_found', $date_lost_found);
            $stmt->bindParam(':contact_info', $contact_info);
            $stmt->bindParam(':image_path', $image_path);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Item updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to update item'];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Delete item
    public function delete($id, $user_id) {
        try {
            // Get item to check ownership and delete image
            $item = $this->getById($id);
            if (!$item || $item['user_id'] != $user_id) {
                return ['success' => false, 'message' => 'Item not found or access denied'];
            }
            
            // Delete image file if exists
            if (!empty($item['image_path'])) {
                delete_image($item['image_path']);
            }
            
            $query = "DELETE FROM items WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $user_id);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Item deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete item'];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Get item by ID
    public function getById($id) {
        try {
            $query = "SELECT i.*, u.username, u.first_name, u.last_name, u.email, u.phone 
                     FROM items i 
                     JOIN users u ON i.user_id = u.id 
                     WHERE i.id = :id";
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            return false;
        }
    }
    
    // Get all items with filters
    public function getAll($limit = null, $offset = 0, $status = null, $category = null, $location = null, $search = null, $user_id = null) {
        try {
            $query = "SELECT i.*, u.username, u.first_name, u.last_name 
                     FROM items i 
                     JOIN users u ON i.user_id = u.id 
                     WHERE i.is_resolved = FALSE";
            
            $params = [];
            
            if ($status) {
                $query .= " AND i.status = :status";
                $params[':status'] = $status;
            }
            
            if ($category) {
                $query .= " AND i.category = :category";
                $params[':category'] = $category;
            }
            
            if ($location) {
                $query .= " AND i.location LIKE :location";
                $params[':location'] = '%' . $location . '%';
            }
            
            if ($search) {
                $query .= " AND (i.title LIKE :search OR i.description LIKE :search)";
                $params[':search'] = '%' . $search . '%';
            }
            
            if ($user_id) {
                $query .= " AND i.user_id = :user_id";
                $params[':user_id'] = $user_id;
            }
            
            $query .= " ORDER BY i.created_at DESC";
            
            if ($limit) {
                $query .= " LIMIT :limit OFFSET :offset";
            }
            
            $stmt = $this->db->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            if ($limit) {
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
                $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            return [];
        }
    }
    
    // Get categories
    public function getCategories() {
        try {
            $query = "SELECT * FROM categories ORDER BY name";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            return [];
        }
    }
    
    // Get statistics
    public function getStats() {
        try {
            $query = "SELECT 
                        COUNT(*) as total_items,
                        SUM(CASE WHEN status = 'lost' THEN 1 ELSE 0 END) as lost_items,
                        SUM(CASE WHEN status = 'found' THEN 1 ELSE 0 END) as found_items,
                        SUM(CASE WHEN is_resolved = TRUE THEN 1 ELSE 0 END) as resolved_items
                      FROM items";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            return [
                'total_items' => 0,
                'lost_items' => 0,
                'found_items' => 0,
                'resolved_items' => 0
            ];
        }
    }
    
    // Mark item as resolved
    public function markResolved($id, $user_id) {
        try {
            $query = "UPDATE items SET is_resolved = TRUE WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':user_id', $user_id);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Item marked as resolved'];
            } else {
                return ['success' => false, 'message' => 'Failed to mark item as resolved'];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    // Validate item data
    public function validate($data) {
        $errors = [];
        
        // Title validation
        if (empty($data['title'])) {
            $errors[] = 'Title is required';
        } elseif (strlen($data['title']) < 3) {
            $errors[] = 'Title must be at least 3 characters long';
        }
        
        // Description validation
        if (empty($data['description'])) {
            $errors[] = 'Description is required';
        } elseif (strlen($data['description']) < 10) {
            $errors[] = 'Description must be at least 10 characters long';
        }
        
        // Category validation
        if (empty($data['category'])) {
            $errors[] = 'Category is required';
        }
        
        // Status validation
        if (empty($data['status'])) {
            $errors[] = 'Status is required';
        } elseif (!in_array($data['status'], ['lost', 'found'])) {
            $errors[] = 'Invalid status selected';
        }
        
        // Location validation
        if (empty($data['location'])) {
            $errors[] = 'Location is required';
        }
        
        // Date validation
        if (empty($data['date_lost_found'])) {
            $errors[] = 'Date is required';
        } elseif (!strtotime($data['date_lost_found'])) {
            $errors[] = 'Invalid date format';
        } elseif (strtotime($data['date_lost_found']) > time()) {
            $errors[] = 'Date cannot be in the future';
        }
        
        return $errors;
    }
}
?>

