<?php

class Database
{
    private $servername;
    private $username;
    private $password;
    private $dbname;
    private $conn;

    public function __construct($servername, $username, $password, $dbname)
    {
        $this->servername = $servername;
        $this->username = $username;
        $this->password = $password;
        $this->dbname = $dbname;
    }

    private function connect()
    {
        try {
            $this->conn = new PDO("mysql:host=$this->servername;dbname=$this->dbname", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return false;
        }
    }

    private function closeConnection()
    {
        $this->conn = null;
    }

    public function create($table, $data)
{
    $this->connect();

    $columns = implode(',', array_keys($data));
    $placeholders = ":" . implode(", :", array_keys($data));

    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders);";

    try {
        $stmt = $this->conn->prepare($sql);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    } finally {
        $this->closeConnection();
    }
}


    public function read($table, $conditions = [])
    {
        $this->connect();

        $where = '';
        if (!empty($conditions)) {
            $where = ' WHERE ';
            foreach ($conditions as $key => $value) {
                $where .= "$key = :$key AND ";
            }
            $where = rtrim($where, 'AND ');
        }

        $sql = "SELECT * FROM $table $where";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($conditions);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        } finally {
            $this->closeConnection();
        }
    }

    public function orders()
    {
        $this->connect();

        $sql = "SELECT
            o.id AS order_id,
            o.status AS order_status,
            o.size AS order_size,
            o.quality AS order_quality,
            o.cost AS order_cost,
            o.quantity AS order_quantity,
            o.order_date AS order_order_date,
            o.dispatch_time AS order_dispatch_time,
            o.delivery_date AS order_delivery_date,
            o.manager_id AS order_manager_id,
            oil.name AS oil_name,
            p.name AS party_name,
            p.address AS party_address,
            u_manager.fullname AS manager_name,
            IFNULL(d.name, 'Not Assigned') AS driver_name,
            u_added_by.fullname AS added_by_name
        FROM orders o
        INNER JOIN oils oil ON o.oil_id = oil.id
        INNER JOIN party p ON o.party_id = p.id
        INNER JOIN users u_manager ON o.manager_id = u_manager.id
        LEFT JOIN drivers d ON o.driver_id = d.id
        INNER JOIN users u_added_by ON o.added_by = u_added_by.id
        ORDER BY o.id DESC";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        } finally {
            $this->closeConnection();
        }
    }

    public function update($table, $data, $conditions = [])
    {
        $this->connect();

        $set = '';
        foreach ($data as $key => $value) {
            $set .= "$key = :$key, ";
        }
        $set = rtrim($set, ', ');

        $where = '';
        if (!empty($conditions)) {
            $where = ' WHERE ';
            foreach ($conditions as $key => $value) {
                $where .= "$key = :$key AND ";
            }
            $where = rtrim($where, 'AND ');
        }

        $sql = "UPDATE $table SET $set $where";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(array_merge($data, $conditions));
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        } finally {
            $this->closeConnection();
        }
    }

    public function delete($table, $conditions = [])
{
    $this->connect();

    $where = '';
    $values = [];
    if (!empty($conditions)) {
        $where = ' WHERE ';
        foreach ($conditions as $key => $value) {
            $where .= "$key = :$key AND ";
            $values[":$key"] = $value;
        }
        $where = rtrim($where, 'AND ');
    }

    $sql = "DELETE FROM $table $where";


    try {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);
        return true;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    } finally {
        $this->closeConnection();
    }
}

}



$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mgl";

// $servername = "localhost";
// $username = "mglfacto_admin";
// $password = "Developer@1997";
// $dbname = "mglfacto_db";

// $servername = "localhost";
// $username = "boltxpe1_admin";
// $password = "Developer@1997";
// $dbname = "boltxpe1_gifs";
$db = new Database($servername, $username, $password, $dbname);

