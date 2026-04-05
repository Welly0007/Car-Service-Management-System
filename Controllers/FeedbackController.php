<?php
require_once "../../Models/feedback.php";
require_once "../../Controllers/DBController.php";

class FeedbackController {
    protected $db;

    public function submitFeedback($feedback) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {
            $query = "INSERT INTO feedback (orderId, clientId, mechanicId, rating) VALUES ('$feedback->orderId', '$feedback->clientId', '$feedback->mechanicId', '$feedback->rating')";
            $result = $this->db->insert($query);
            
            if ($result) {
                $orderController = new OrderController;
                $orderController->updateOrderFeedback($feedback->orderId);
                
                $this->updateMechanicRating($feedback->mechanicId);
            }
            return $result;
        }
        return false;
    }

    private function updateMechanicRating($mechanicId) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {
            $query = "SELECT AVG(rating) as avgRating FROM feedback WHERE mechanicId = '$mechanicId'";
            $result = $this->db->select($query);
            if ($result) {
                $avgRating = $result[0]['avgRating'];
                $updateQuery = "UPDATE mechanics SET rating = '$avgRating' WHERE id = '$mechanicId'";
                return $this->db->update($updateQuery);
            }
        }
        return false;
    }   
    
    public function getFeedbackByOrderId($orderId) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {
            $query = "SELECT * FROM feedback WHERE orderId = '$orderId'";
            return $this->db->select($query);
        }
        return false;
    }

    public function getOrdersWithFeedback($mechanicId) {
        $this->db = new DBController;
        if ($this->db->getConnection()) {
            $query = "SELECT * FROM orders INNER JOIN feedback ON orders.id = feedback.orderId WHERE feedback.mechanicId = '$mechanicId'";
            return $this->db->select($query);
        }
        return false;
    }
}
?>
