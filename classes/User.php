
<?php
require_once 'Database.php';

class User {
    private $conn;
    private $table_name = "users";

    // Encapsulated class properties
    private $name;
    private $email;
    private $password;
    private $mobile;
    private $address;
    private $role;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Setter methods (Encapsulation)
    public function setName($name) { $this->name = $name; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = $password; }
    public function setMobile($mobile) { $this->mobile = $mobile; }
    public function setAddress($address) { $this->address = $address; }
    public function setRole($role) { $this->role = $role; }

    public function register() {
       
        $status = 1;
        $sql = "INSERT INTO " . $this->table_name . " (name, email, password, mobile, address, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ssssssi", $this->name, $this->email, $this->password, $this->mobile, $this->address, $this->role, $status);
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE email = ? AND password = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            return $user;
        }
        return false;
    }
    
    public function getUserDetails($id) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getAllUsers() {
        $sql = "SELECT * FROM " . $this->table_name;
        return $this->conn->query($sql);
    }
    
    public function toggleUserStatus($id, $status) {
        $sql = "UPDATE " . $this->table_name . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $status, $id);
        return $stmt->execute();
    }
}
?>