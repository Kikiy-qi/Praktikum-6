<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $email;
    public $password;
    public $full_name;
    public $profile_picture;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table_name . " (full_name, email, password, profile_picture) VALUES (:full_name, :email, :password, 'default.png')";
        $stmt = $this->conn->prepare($query);

        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);

        try {
            if($stmt->execute()) {
                return true;
            }
        } catch(PDOException $e) {
            if($e->getCode() == 23000) {
                return false;
            }
        }
        return false;
    }

    public function login() {
        $query = "SELECT id, full_name, password, profile_picture FROM " . $this->table_name . " WHERE email = :email LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->full_name = $row['full_name'];
                $this->profile_picture = $row['profile_picture'];
                return true;
            }
        }
        return false;
    }

    public function updateProfile($file) {
        $query = "UPDATE " . $this->table_name . " SET full_name = :full_name";
        
        if(!empty($file["name"])) {
            $target_dir = "uploads/";
            $file_extension = pathinfo($file["name"], PATHINFO_EXTENSION);
            $new_file_name = "user_" . $this->id . "_" . time() . "." . $file_extension;
            $target_file = $target_dir . $new_file_name;
            
            if(move_uploaded_file($file["tmp_name"], $target_file)) {
                $this->profile_picture = $new_file_name;
                $query .= ", profile_picture = :profile_picture";
            }
        }

        $query .= " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $stmt->bindParam(':full_name', $this->full_name);
        $stmt->bindParam(':id', $this->id);
        
        if(!empty($this->profile_picture)) {
            $stmt->bindParam(':profile_picture', $this->profile_picture);
        }

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function resetPassword($new_password) {
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE email = :email";
        $stmt = $this->conn->prepare($query);

        $this->email = htmlspecialchars(strip_tags($this->email));
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $hashed_password);

        if($stmt->execute() && $stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }
}
?>