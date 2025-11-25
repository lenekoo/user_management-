<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $email;
    public $password;
    public $profile_picture;

    public function __construct($db) {
        $this->conn = $db;
    }


    public function register() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET username=:username, email=:email, password=:password";
        
        $stmt = $this->conn->prepare($query);

       
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));

   
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

      
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

  
    public function login() {
        $query = "SELECT id, username, password, profile_picture 
                 FROM " . $this->table_name . " 
                 WHERE username = :username LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $this->username);
        $stmt->execute();

        if($stmt->rowCount() == 1) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
           
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                $this->profile_picture = $row['profile_picture'];
                return true;
            }
        }
        return false;
    }

    
    public function usernameExists() {
        $query = "SELECT id FROM " . $this->table_name . " 
                 WHERE username = :username";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $this->username);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " 
                 WHERE email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

   
    public function updateProfilePicture() {
        $query = "UPDATE " . $this->table_name . " 
                 SET profile_picture = :profile_picture 
                 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
       
        $profile_pic = $this->profile_picture;
        $user_id = $this->id;
        
        $stmt->bindParam(":profile_picture", $profile_pic);
        $stmt->bindParam(":id", $user_id);

        if($stmt->execute()) {
         
            $rowCount = $stmt->rowCount();
            return $rowCount > 0;
        }
        return false;
    }

 
    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
}
?>