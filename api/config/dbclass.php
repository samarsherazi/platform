<?php
class DBClass {

    private $host = "192.168.0.3";
    private $username = "pads_popeyeads_web";
    private $password = "p0p3y3ads";
    private $database = "popeyeads_web_db";

    public $connection;
    public $dbLink;

    // get the database connection
    public function getConnection(){

        $this->connection = null;
       
       
        // Create connection
        $this->connection = new mysqli($this->host, $this->username, $this->password, $this->database);
       
        // Check connection
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        } 
        return $this->connection;
    }



}
?>