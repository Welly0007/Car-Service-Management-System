<?php
require_once "../../Models/client.php";
require_once "../../Controllers/DBController.php";

class ClientController{
    protected $db;

    public function getAllClients(){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from clients";
            return $this->db->select($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function getClientById($id){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from clients where id = $id";
            return $this->db->select($query)[0];
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }
    public function updateClient($id, $name, $email, $newPassword = null) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {

            $query = "SELECT email FROM clients WHERE id = $id";
            $result = $this->db->select($query);
            if($email == $result[0]['email']){
                $query = "UPDATE clients SET name = '$name', email = '$email'";
            }
            else{
                $query = "UPDATE clients SET name = '$name', email = '$email'";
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