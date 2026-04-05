<?php
require_once "../../Models/order.php";
require_once "../../Controllers/DBController.php";

class OrderController{
    protected $db;

    public function getAllOrders(){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from orders";
            return $this->db->select($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function changeStatus($orderId){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            
            $query = "update orders set status = 'completed' where id = $orderId";
            return $this->db->update($query);
        }
        else{
            $_SESSION['errMsg'] = "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function getOrdersByMechanicId($mechanicId){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from orders where mechanicId = '$mechanicId' order by id desc";
            return $this->db->select($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function getOrdersByClientId($clientId, $feedbackGiven = null){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            if($feedbackGiven === null){
                $query = "select * from orders where clientId = '$clientId' order by id desc";
            }
            else{
                $query = "select * from orders where clientId = '$clientId' and status = 'completed' and feedbackGiven = '$feedbackGiven' order by id desc";
            }
            return $this->db->select($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }
    public function submitOrder($order){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "insert into orders (clientId, mechanicId, description, feedbackGiven) values ('$order->clientId', '$order->mechanicId', '$order->description', 0)";
            return $this->db->insert($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }
    public function updateOrderFeedback($orderId) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {
            $query = "UPDATE orders SET feedbackGiven = 1 WHERE id = '$orderId'";
            return $this->db->update($query);
        }
        return false;
    }
    public function getOrderById($orderId){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "select * from orders where id = '$orderId'";
            return $this->db->select($query)[0];
        } 
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }

    public function submitSolution($orderId, $solution){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            $query = "UPDATE orders SET solution = '$solution', status = 'completed' WHERE id = '$orderId'";
            return $this->db->update($query);
        }
        else{
            echo "ERROR IN DB CONNECTION";
            return false;
        }
    }   
    public function deleteOrders($orderIds){
        $this->db = new DBController;
        if ($this->db->getConnection()){
            foreach($orderIds as $orderId){
                if($this->getOrderById($orderId)['feedbackGiven'] == 1){
                    $query = "DELETE FROM feedback WHERE orderId = '$orderId'";
                    $this->db->delete($query);
                }
                $query = "DELETE FROM orders WHERE id = '$orderId'";
                $this->db->delete($query);
            }
            return true;
        }
        else{
            $_SESSION['errMsg'] = "ERROR IN DB CONNECTION";
            return false;
        }
    }
}

?>