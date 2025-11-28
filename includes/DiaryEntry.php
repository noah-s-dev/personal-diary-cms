<?php
/**
 * DiaryEntry Class
 * Handles diary entry management
 */

require_once __DIR__ . '/../config/config.php';

class DiaryEntry {
    private $db;
    private $table_name = "diary_entries";

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new diary entry
     */
    public function create($user_id, $title, $content, $entry_date) {
        try {
            // Validate input
            if (empty($title) || empty($content) || empty($entry_date)) {
                return ['success' => false, 'message' => 'Title, content, and date are required'];
            }

            // Validate date format
            if (!$this->validateDate($entry_date)) {
                return ['success' => false, 'message' => 'Invalid date format'];
            }

            // Insert diary entry
            $query = "INSERT INTO " . $this->table_name . " 
                     (user_id, title, content, entry_date) 
                     VALUES (:user_id, :title, :content, :entry_date)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':entry_date', $entry_date);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Diary entry created successfully', 'entry_id' => $this->db->lastInsertId()];
            } else {
                return ['success' => false, 'message' => 'Failed to create diary entry'];
            }

        } catch (Exception $e) {
            error_log("Diary entry creation error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create diary entry'];
        }
    }

    /**
     * Update an existing diary entry
     */
    public function update($entry_id, $user_id, $title, $content, $entry_date) {
        try {
            // Validate input
            if (empty($title) || empty($content) || empty($entry_date)) {
                return ['success' => false, 'message' => 'Title, content, and date are required'];
            }

            // Validate date format
            if (!$this->validateDate($entry_date)) {
                return ['success' => false, 'message' => 'Invalid date format'];
            }

            // Check if entry exists and belongs to user
            if (!$this->entryBelongsToUser($entry_id, $user_id)) {
                return ['success' => false, 'message' => 'Entry not found or access denied'];
            }

            // Update diary entry
            $query = "UPDATE " . $this->table_name . " 
                     SET title = :title, content = :content, entry_date = :entry_date 
                     WHERE id = :entry_id AND user_id = :user_id AND is_deleted = 0";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':entry_date', $entry_date);
            $stmt->bindParam(':entry_id', $entry_id);
            $stmt->bindParam(':user_id', $user_id);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Diary entry updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to update diary entry'];
            }

        } catch (Exception $e) {
            error_log("Diary entry update error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update diary entry'];
        }
    }

    /**
     * Delete a diary entry (soft delete)
     */
    public function delete($entry_id, $user_id) {
        try {
            // Check if entry exists and belongs to user
            if (!$this->entryBelongsToUser($entry_id, $user_id)) {
                return ['success' => false, 'message' => 'Entry not found or access denied'];
            }

            // Soft delete diary entry
            $query = "UPDATE " . $this->table_name . " 
                     SET is_deleted = 1 
                     WHERE id = :entry_id AND user_id = :user_id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':entry_id', $entry_id);
            $stmt->bindParam(':user_id', $user_id);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Diary entry deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete diary entry'];
            }

        } catch (Exception $e) {
            error_log("Diary entry deletion error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete diary entry'];
        }
    }

    /**
     * Get a single diary entry by ID
     */
    public function getById($entry_id, $user_id) {
        try {
            $query = "SELECT id, title, content, entry_date, created_at, updated_at 
                     FROM " . $this->table_name . " 
                     WHERE id = :entry_id AND user_id = :user_id AND is_deleted = 0";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':entry_id', $entry_id);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                return $stmt->fetch();
            }
            return false;

        } catch (Exception $e) {
            error_log("Get diary entry error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all diary entries for a user with pagination
     */
    public function getAllByUser($user_id, $page = 1, $limit = ENTRIES_PER_PAGE, $search = '', $date_from = '', $date_to = '') {
        try {
            $offset = ($page - 1) * $limit;
            
            // Build WHERE clause
            $where_conditions = ["user_id = :user_id", "is_deleted = 0"];
            $params = [':user_id' => $user_id];

            // Add search condition
            if (!empty($search)) {
                $where_conditions[] = "(title LIKE :search OR content LIKE :search)";
                $params[':search'] = '%' . $search . '%';
            }

            // Add date range conditions
            if (!empty($date_from)) {
                $where_conditions[] = "entry_date >= :date_from";
                $params[':date_from'] = $date_from;
            }

            if (!empty($date_to)) {
                $where_conditions[] = "entry_date <= :date_to";
                $params[':date_to'] = $date_to;
            }

            $where_clause = implode(' AND ', $where_conditions);

            // Get entries
            $query = "SELECT id, title, content, entry_date, created_at, updated_at 
                     FROM " . $this->table_name . " 
                     WHERE " . $where_clause . " 
                     ORDER BY entry_date DESC, created_at DESC 
                     LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($query);
            
            // Bind parameters
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            
            $stmt->execute();
            $entries = $stmt->fetchAll();

            // Get total count for pagination
            $count_query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE " . $where_clause;
            $count_stmt = $this->db->prepare($count_query);
            
            foreach ($params as $key => $value) {
                $count_stmt->bindValue($key, $value);
            }
            
            $count_stmt->execute();
            $total = $count_stmt->fetch()['total'];

            return [
                'entries' => $entries,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'total_pages' => ceil($total / $limit)
            ];

        } catch (Exception $e) {
            error_log("Get diary entries error: " . $e->getMessage());
            return [
                'entries' => [],
                'total' => 0,
                'page' => 1,
                'limit' => $limit,
                'total_pages' => 0
            ];
        }
    }

    /**
     * Get diary entry statistics for a user
     */
    public function getStats($user_id) {
        try {
            // Total entries
            $query = "SELECT COUNT(*) as total_entries FROM " . $this->table_name . " 
                     WHERE user_id = :user_id AND is_deleted = 0";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            $total_entries = $stmt->fetch()['total_entries'];

            // Entries this month
            $query = "SELECT COUNT(*) as month_entries FROM " . $this->table_name . " 
                     WHERE user_id = :user_id AND is_deleted = 0 
                     AND YEAR(entry_date) = YEAR(CURDATE()) 
                     AND MONTH(entry_date) = MONTH(CURDATE())";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            $month_entries = $stmt->fetch()['month_entries'];

            // Entries this week
            $query = "SELECT COUNT(*) as week_entries FROM " . $this->table_name . " 
                     WHERE user_id = :user_id AND is_deleted = 0 
                     AND YEARWEEK(entry_date, 1) = YEARWEEK(CURDATE(), 1)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            $week_entries = $stmt->fetch()['week_entries'];

            // First entry date
            $query = "SELECT MIN(entry_date) as first_entry FROM " . $this->table_name . " 
                     WHERE user_id = :user_id AND is_deleted = 0";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            $first_entry = $stmt->fetch()['first_entry'];

            return [
                'total_entries' => $total_entries,
                'month_entries' => $month_entries,
                'week_entries' => $week_entries,
                'first_entry' => $first_entry
            ];

        } catch (Exception $e) {
            error_log("Get diary stats error: " . $e->getMessage());
            return [
                'total_entries' => 0,
                'month_entries' => 0,
                'week_entries' => 0,
                'first_entry' => null
            ];
        }
    }

    /**
     * Check if entry belongs to user
     */
    private function entryBelongsToUser($entry_id, $user_id) {
        $query = "SELECT id FROM " . $this->table_name . " 
                 WHERE id = :entry_id AND user_id = :user_id AND is_deleted = 0";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':entry_id', $entry_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Validate date format
     */
    private function validateDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
?>

