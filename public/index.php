<?php
require_once("class/database.class.php");
$con = new Database();
$link = $con->getConexao();

echo "Olá";