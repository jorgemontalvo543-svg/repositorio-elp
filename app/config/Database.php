<?php

class Database {
    private $serverName = 'localhost';
    private $dbName = 'repositorio_elp';
    private $username = 'sa'; // Usuario SQL Server (generalmente 'sa')
    private $password = 'Nueva123'; // Cambiar según tu configuración
    private $conn;

    public function connect() {
        // Configurar opciones de conexión
        $connectionOptions = array(
            "Database" => $this->dbName,
            "Uid" => $this->username,
            "PWD" => $this->password,
            "CharacterSet" => "UTF-8"
        );

        // Crear conexión
        $this->conn = sqlsrv_connect($this->serverName, $connectionOptions);

        if ($this->conn === false) {
            die('Error de conexión: ' . print_r(sqlsrv_errors(), true));
        }

        return $this->conn;
    }

    // Método para ejecutar consultas
    public function query($sql) {
        return sqlsrv_query($this->conn, $sql);
    }

    // Método para prepared statements (seguro contra SQL Injection)
    public function prepare($sql) {
        return sqlsrv_prepare($this->conn, $sql);
    }

    // Cerrar conexión
    public function close() {
        if ($this->conn) {
            sqlsrv_close($this->conn);
        }
    }
}
?>