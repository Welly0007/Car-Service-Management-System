<?php
require_once "../../Controllers/DBController.php";

class AdminController{
    protected $db;

    public function getAdminById($id){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from admins where id = $id";
            return $this->db->select($query)[0];
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }
    public function updateAdmin($id, $name, $email, $newPassword = null) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {

            $query = "SELECT email FROM admins WHERE id = $id";
            $result = $this->db->select($query);
            if($email == $result[0]['email']){
                $query = "UPDATE admins SET name = '$name', email = '$email'";
            }
            else{
                $query = "UPDATE admins SET name = '$name', email = '$email'";
                $oldEmail = $result[0]['email'];
                $this->db->update("UPDATE users SET email = '$email' WHERE email = '$oldEmail'");
            }
            

            if (!empty($newPassword)) {
                $query .= ", password = '$newPassword'";
                $this->db->update("UPDATE users SET password = '$newPassword' WHERE email = '$email'");
            }
            $query .= " WHERE id = $id";
            
            $result = $this->db->update($query);
            if ($result) {
                $_SESSION["successMsg"] = "Profile updated successfully!";
                return true;
            } else {
                $_SESSION["errMsg"] = "Failed to update profile.";
                return false;
            }
        }
        $_SESSION["errMsg"] = "Database connection error.";
        return false;
    }
}

?>