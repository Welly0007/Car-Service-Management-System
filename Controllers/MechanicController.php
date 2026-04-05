<?php
require_once "../../Models/mechanic.php";
require_once "../../Controllers/DBController.php";

class MechanicController{
    protected $db;

    public function getAllMechanics(){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from mechanics";
            return $this->db->select($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function changeStatus($id){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            
            $query = "select status from mechanics where id = $id";
            $result = $this->db->select($query);
            if (!$result){
                $_SESSION['errMsg'] = "No user with this id.";
                return false;
            }else{
                $status = $result[0]['status'];
                
                $query = $status == 'active' ? "update mechanics set status = 'blocked' where id = $id" : "update mechanics set status = 'active' where id = $id";
                $result = $this->db->update($query);
                return $result;
            }
        }
        else{
            $_SESSION['errMsg'] = "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function getMechanicsWithLocation($location){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from mechanics where serviceArea = '$location'";
            return $this->db->select($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function getMechanicById($id){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from mechanics where id = $id";
            return $this->db->select($query)[0];
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function getOverallRating($mechanicId){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "SELECT rating FROM mechanics WHERE id = '$mechanicId'";
            return $this->db->select($query)[0]['rating'];
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function updateMechanic($id, $name, $email, $newPassword = null) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {

            $query = "SELECT email FROM mechanics WHERE id = $id";
            $result = $this->db->select($query);
            if($email == $result[0]['email']){
                $query = "UPDATE mechanics SET name = '$name', email = '$email'";
            }
            else{
                $query = "UPDATE mechanics SET name = '$name', email = '$email'";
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

    public function addMechanic($name, $email, $password, $serviceArea){
        if(empty($name) || empty($email) || empty($password) || empty($serviceArea)){
            $_SESSION["errMsg"] = "All fields are required.";
            return false;
        }
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "INSERT INTO users (email, roleId, password) VALUES ('$email', 3, '$password')";
            $result = $this->db->insert($query);
            $query = "INSERT INTO mechanics (name, email, password, serviceArea) VALUES ('$name', '$email', '$password', '$serviceArea')";
            $result = $this->db->insert($query);
            if ($result){
                $_SESSION["successMsg"] = "Mechanic added successfully!";
                return true;
            }
            else{
                $_SESSION["errMsg"] = "Failed to add mechanic.";
                return false;
            }
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function deleteMechanic($id) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {
            $query = "SELECT email FROM mechanics WHERE id = $id";
            $result = $this->db->select($query);
            
            if ($result) {
                $email = $result[0]['email'];
                
                $query = "DELETE FROM mechanics WHERE id = $id";
                $result = $this->db->delete($query);
                
                if ($result) {
                    $query = "DELETE FROM users WHERE email = '$email'";
                    $result = $this->db->delete($query);
                    
                    if ($result) {
                        $_SESSION["successMsg"] = "Mechanic deleted successfully!";
                        return true;
                    }
                }
            }
            $_SESSION["errMsg"] = "Failed to delete mechanic.";
            return false;
        }
        $_SESSION["errMsg"] = "Database connection error.";
        return false;
    }
}

?>