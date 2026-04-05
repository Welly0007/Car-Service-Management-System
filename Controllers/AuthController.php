<?php
require_once "../../Models/user.php";
require_once "../../Controllers/DBController.php";

class AuthConroller{
    protected $db;

    public function login(User $user){
        $this->db = new DBController;
        if($this->db->getConnection()){
            $query =  "select * from users where email = '$user->email' and password = '$user->password'";
            $result = $this->db->select($query);
            if(!isset($_SESSION)) 
            { 
                session_start(); 
            }
            if ($result !== false){
                if(count($result) == 0){
                    $_SESSION["errMsg"] = "Wrong Email or Password";
                    return false;
                }
                else{
                    $_SESSION['userRole']= $result[0]['roleId'];
                    $_SESSION['email'] = $result[0]['email'];
                    if ($_SESSION['userRole'] == 1){
                        $_SESSION['userRole'] = "admin";
                        $query =  "select * from admins where email = '$user->email' and password = '$user->password'";
                    }
                    else if ($_SESSION['userRole'] == 2){
                        $_SESSION['userRole'] = "client";
                        $query =  "select * from clients where email = '$user->email' and password = '$user->password'";
                    }
                    else{
                        $_SESSION['userRole'] = "mechanic";
                        $query =  "select * from mechanics where email = '$user->email' and password = '$user->password'";
                    }
                    $result = $this->db->select($query);
                    $_SESSION['userName']= $result[0]['name'];
                    $_SESSION['userId']= $result[0]['id'];
                    return true;
                }
            }
            else $_SESSION["errMsg"] = "Wrong Query";
        }
        else $_SESSION["errMsg"] = "Connection Failed";
    }

    public function register(User $user){
        $this->db = new DBController;
        if($this->db->getConnection()){
            $query =  "insert into users values('$user->email', '$user->roleId', '$user->password')";
            $result = $this->db->insert($query);

            if ($user->roleId == 2)
                $query =  "insert into clients values('','$user->name', '$user->email', '$user->password', '$user->area')";
            else 
                $query =  "insert into mechanics values('','$user->name', '$user->email', '$user->password', '$user->area','','active')";
            
            $result = $this->db->insert($query);

                
            if ($result){
                return true;
            }
            else {
                session_start();
                $_SESSION["errMsg"] = "Wrong Query";
                return false;
            }
        }
        else {
            session_start();
            $_SESSION["errMsg"] = "Connection Failed";
            return false;
        }
    }
}

?>