<?php
// db.php - Configuração da conexão com o banco de dados
class Database{
    private $driver;
    private $host;
    private $dbname;
    private $username;


    private $con;

    function __construct(){
        $this->driver = "msql";
        $this->host ="localhost";
        $this->dbname ="projeto_integrador1";
        $this->username ="root"
    }
    function getConexao(){
        try{
            $this->con = new PDO(
                "$this->driver: host=$this->host; dbname=$this->dbname",
                $this->username
            );

            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);

            return $this->con;

        }catch(Exception $e){

        }
    }    
}   
?>
