<?php
/**
 * نموذج المهام
 * Task Model
 */

class Task {
    private $conn;
    private $table_name = "tasks";
    
    public $id;
    public $project_id;
    public $name;
    public $description;
    public $assigned_to;
    public $due_date;
    public $status;
    public $priority;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * إنشاء مهمة جديدة
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET project_id=:project_id, name=:name, description=:description, 
                      assigned_to=:assigned_to, due_date=:due_date, status=:status, priority=:priority";
        
        $stmt = $this->conn->prepare($query);
        
        // تنظيف البيانات
        $this->project_id = htmlspecialchars(strip_tags($this->project_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->assigned_to = $this->assigned_to ? htmlspecialchars(strip_tags($this->assigned_to)) : null;
        $this->due_date = htmlspecialchars(strip_tags($this->due_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->priority = htmlspecialchars(strip_tags($this->priority));
        
        // ربط القيم
        $stmt->bindParam(":project_id", $this->project_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":assigned_to", $this->assigned_to);
        $stmt->bindParam(":due_date", $this->due_date);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":priority", $this->priority);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * قراءة جميع المهام
     */
    public function read() {
        $query = "SELECT t.*, p.name as project_name, u.username as assigned_user 
                  FROM " . $this->table_name . " t
                  LEFT JOIN projects p ON t.project_id = p.id
                  LEFT JOIN users u ON t.assigned_to = u.id
                  ORDER BY t.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * قراءة المهام الخاصة بمشروع معين
     */
    public function readByProject($project_id) {
        $query = "SELECT t.*, u.username as assigned_user 
                  FROM " . $this->table_name . " t
                  LEFT JOIN users u ON t.assigned_to = u.id
                  WHERE t.project_id = :project_id
                  ORDER BY t.priority DESC, t.due_date ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * قراءة المهام المعينة لمستخدم معين
     */
    public function readByUser($user_id) {
        $query = "SELECT t.*, p.name as project_name 
                  FROM " . $this->table_name . " t
                  LEFT JOIN projects p ON t.project_id = p.id
                  WHERE t.assigned_to = :user_id
                  ORDER BY t.due_date ASC, t.priority DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * قراءة مهمة واحدة
     */
    public function readOne() {
        $query = "SELECT t.*, p.name as project_name, u.username as assigned_user 
                  FROM " . $this->table_name . " t
                  LEFT JOIN projects p ON t.project_id = p.id
                  LEFT JOIN users u ON t.assigned_to = u.id
                  WHERE t.id = ? LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->project_id = $row['project_id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->assigned_to = $row['assigned_to'];
            $this->due_date = $row['due_date'];
            $this->status = $row['status'];
            $this->priority = $row['priority'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        
        return false;
    }
    
    /**
     * تحديث المهمة
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, assigned_to=:assigned_to,
                      due_date=:due_date, status=:status, priority=:priority, updated_at=CURRENT_TIMESTAMP
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->assigned_to = $this->assigned_to ? htmlspecialchars(strip_tags($this->assigned_to)) : null;
        $this->due_date = htmlspecialchars(strip_tags($this->due_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->priority = htmlspecialchars(strip_tags($this->priority));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':assigned_to', $this->assigned_to);
        $stmt->bindParam(':due_date', $this->due_date);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':priority', $this->priority);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * تحديث حالة المهمة فقط
     */
    public function updateStatus($task_id, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status=:status, updated_at=CURRENT_TIMESTAMP
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $task_id);
        
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * حذف المهمة
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * الحصول على المهام المتأخرة
     */
    public function getOverdueTasks($user_id = null) {
        $query = "SELECT t.*, p.name as project_name, u.username as assigned_user 
                  FROM " . $this->table_name . " t
                  LEFT JOIN projects p ON t.project_id = p.id
                  LEFT JOIN users u ON t.assigned_to = u.id
                  WHERE t.due_date < DATE('now') AND t.status != 'done'";
        
        if ($user_id) {
            $query .= " AND t.assigned_to = :user_id";
        }
        
        $query .= " ORDER BY t.due_date ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if ($user_id) {
            $stmt->bindParam(':user_id', $user_id);
        }
        
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * الحصول على المهام القادمة
     */
    public function getUpcomingTasks($user_id = null, $days = 7) {
        $query = "SELECT t.*, p.name as project_name, u.username as assigned_user 
                  FROM " . $this->table_name . " t
                  LEFT JOIN projects p ON t.project_id = p.id
                  LEFT JOIN users u ON t.assigned_to = u.id
                  WHERE t.due_date BETWEEN DATE('now') AND DATE('now', '+{$days} days') 
                  AND t.status != 'done'";
        
        if ($user_id) {
            $query .= " AND t.assigned_to = :user_id";
        }
        
        $query .= " ORDER BY t.due_date ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if ($user_id) {
            $stmt->bindParam(':user_id', $user_id);
        }
        
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * إحصائيات المهام
     */
    public function getTaskStats($user_id = null) {
        $query = "SELECT 
                    COUNT(*) as total_tasks,
                    SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as completed_tasks,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tasks,
                    SUM(CASE WHEN status = 'todo' THEN 1 ELSE 0 END) as pending_tasks,
                    SUM(CASE WHEN due_date < DATE('now') AND status != 'done' THEN 1 ELSE 0 END) as overdue_tasks
                  FROM " . $this->table_name;
        
        if ($user_id) {
            $query .= " WHERE assigned_to = :user_id";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($user_id) {
            $stmt->bindParam(':user_id', $user_id);
        }
        
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

