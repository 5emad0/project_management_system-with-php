<?php
/**
 * نموذج المشروع
 * Project Model
 */

class Project {
    private $conn;
    private $table_name = "projects";
    
    public $id;
    public $name;
    public $description;
    public $start_date;
    public $end_date;
    public $status;
    public $created_by;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * إنشاء مشروع جديد
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name=:name, description=:description, start_date=:start_date, 
                      end_date=:end_date, status=:status, created_by=:created_by";
        
        $stmt = $this->conn->prepare($query);
        
        // تنظيف البيانات
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->start_date = htmlspecialchars(strip_tags($this->start_date));
        $this->end_date = htmlspecialchars(strip_tags($this->end_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->created_by = htmlspecialchars(strip_tags($this->created_by));
        
        // ربط القيم
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":start_date", $this->start_date);
        $stmt->bindParam(":end_date", $this->end_date);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":created_by", $this->created_by);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * قراءة جميع المشاريع
     */
    public function read() {
        $query = "SELECT p.*, u.username as creator_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.created_by = u.id
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * قراءة المشاريع الخاصة بمستخدم معين
     */
    public function readByUser($user_id) {
        $query = "SELECT DISTINCT p.*, u.username as creator_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.created_by = u.id
                  LEFT JOIN project_assignments pa ON p.id = pa.project_id
                  WHERE p.created_by = :user_id OR pa.user_id = :user_id
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * قراءة مشروع واحد
     */
    public function readOne() {
        $query = "SELECT p.*, u.username as creator_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.created_by = u.id
                  WHERE p.id = ? LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->start_date = $row['start_date'];
            $this->end_date = $row['end_date'];
            $this->status = $row['status'];
            $this->created_by = $row['created_by'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        
        return false;
    }
    
    /**
     * تحديث المشروع
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, start_date=:start_date,
                      end_date=:end_date, status=:status, updated_at=CURRENT_TIMESTAMP
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->start_date = htmlspecialchars(strip_tags($this->start_date));
        $this->end_date = htmlspecialchars(strip_tags($this->end_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':start_date', $this->start_date);
        $stmt->bindParam(':end_date', $this->end_date);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * حذف المشروع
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
     * إضافة مستخدم للمشروع
     */
    public function assignUser($project_id, $user_id, $role = 'developer') {
        $query = "INSERT INTO project_assignments (project_id, user_id, role) 
                  VALUES (:project_id, :user_id, :role)
                  ON CONFLICT(project_id, user_id) DO UPDATE SET role = :role";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':role', $role);
        
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * إزالة مستخدم من المشروع
     */
    public function unassignUser($project_id, $user_id) {
        $query = "DELETE FROM project_assignments WHERE project_id = ? AND user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $project_id);
        $stmt->bindParam(2, $user_id);
        
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    /**
     * الحصول على أعضاء المشروع
     */
    public function getProjectMembers($project_id) {
        $query = "SELECT u.id, u.username, u.email, pa.role 
                  FROM users u
                  JOIN project_assignments pa ON u.id = pa.user_id
                  WHERE pa.project_id = ?
                  ORDER BY pa.role, u.username";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $project_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * إحصائيات المشروع
     */
    public function getProjectStats($project_id) {
        $query = "SELECT 
                    COUNT(*) as total_tasks,
                    SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as completed_tasks,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tasks,
                    SUM(CASE WHEN status = 'todo' THEN 1 ELSE 0 END) as pending_tasks
                  FROM tasks WHERE project_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $project_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

