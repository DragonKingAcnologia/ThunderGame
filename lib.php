<?php
require_once('utils.php');
require_once('settings.php');
class Content
{
    private $db_connection;
    private $stmt;
    public $error;

    function __construct()
    {
        global $host;
        global $user;
        global $pwd;
        global $sql_db;
        $this->db_connection =  new mysqli($host, $user, $pwd, $sql_db);
        if ($this->db_connection->connect_errno != 0) {
            $error = $this->db_connection->connect_error;
            exit();
        }
    }

    //CREATE DESTRUCTOR
    function __destruct()
    {
        $this->db_connection = null;
        $this->stmt = null;
    }

    //Run a query
    function query($query, $data = array()): void
    {
        $this->stmt = $this->db_connection->prepare($query);
        $dataCount = count($data);
        $dataTypes = str_repeat('s', $dataCount); // Assuming all parameters are strings
        if ($dataCount > 0) {
            // Dynamically bind parameters based on the count of provided parameters
            $bindData = array();
            $bindData[] = &$dataTypes;
            foreach ($data as $key => $value) {
                $bindData[] = &$data[$key];
            }
            call_user_func_array(array($this->stmt, 'bind_param'), $bindData);
        }
        if (!$this->stmt) {
            echo "Statement preparation error: " . $this->db_connection->error;
            exit();
        } else {
            $this->stmt->execute();
        }
    }

    //INSERT QUERY LIKE ADD OR UPDATE:
    function update($table, $data)
    {
    }
}
