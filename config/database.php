<?php
/**
 * إعدادات قاعدة البيانات
 * Database Configuration
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'project_management';
    private $username = 'root';
    private $password = '';
    private $conn;
    
    // للاستخدام مع SQLite
    private $sqlite_path;
    
    public function __construct() {
        $this->sqlite_path = __DIR__ . '/../database/project_management.db';
    }
    
    /**
     * الاتصال بقاعدة البيانات SQLite
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            // إنشاء مجلد قاعدة البيانات إذا لم يكن موجوداً
            $db_dir = dirname($this->sqlite_path);
            if (!is_dir($db_dir)) {
                mkdir($db_dir, 0755, true);
            }
            
            $this->conn = new PDO("sqlite:" . $this->sqlite_path);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // تفعيل Foreign Keys في SQLite
            $this->conn->exec("PRAGMA foreign_keys = ON");
            
        } catch(PDOException $exception) {
            echo "خطأ في الاتصال: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
    
    /**
     * إنشاء الجداول من ملف schema.sql
     */
    public function createTables() {
        try {
            $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
            $this->conn->exec($sql);
            return true;
        } catch(PDOException $exception) {
            echo "خطأ في إنشاء الجداول: " . $exception->getMessage();
            return false;
        }
    }
    
    /**
     * التحقق من وجود قاعدة البيانات وإنشاؤها إذا لم تكن موجودة
     */
    public function initializeDatabase() {
        if (!file_exists($this->sqlite_path)) {
            $this->getConnection();
            $this->createTables();
            echo "تم إنشاء قاعدة البيانات بنجاح\n";
        }
    }
}
?>

