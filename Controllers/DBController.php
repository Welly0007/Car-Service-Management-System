<?php

class DBController{
    public $DBHost="localhost";
    public $DBUser="root";
    public $DBPassword="";
    public $DBName="sweng";
    
    public $connection;

    public function getConnection(){
        $this->connection=new mysqli($this->DBHost,$this->DBUser,$this->DBPassword,$this->DBName);
        if ($this->connection->connect_error){
            echo "ERROR IN CONNECTION" . $this->connection->connect_error;
            return false;
        }
        else return true;
    }

    public function closeConnection(){
        if ($this->connection){
            $this->connection->close();
        }
        else echo "No connection is openned";
    }
    
    public function select($qry){
        $result = $this->connection->query($qry);
        if(!$result){
            echo "Error" . mysqli_error($this->connection);
            return false;
        }
        else return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($qry){
        $result = $this->connection->query($qry);
        if(!$result){
            echo "Error" . mysqli_error($this->connection);
            return false;
        }
        return true;
    }

    public function update($qry){
        $result = $this->connection->query($qry);
        if(!$result){
            echo "Error" . mysqli_error($this->connection);
            return false;
        }
        return true;
    }

    public function delete($qry){
        $result = $this->connection->query($qry);
        if(!$result){
            echo "Error" . mysqli_error($this->connection);
            return false;
        }
        return true;
    }

}

?>