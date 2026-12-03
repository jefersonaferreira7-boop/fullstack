<?php
$DATABASE_HOST='localhost';
$DATABASE_USER='root';
$DATABASE_PASS='';
$DATABASE_NAME='loja';

try{
 $pdo = new PDO('mysql:host='.$DATABASE_HOST.
 ';dbname='.$DATABASE_NAME.';charset=utf8',
 $DATABASE_USER,
 $DATABASE_PASS);

}catch(PDOException $exception){
    exit('Houve uma falha ao conectar no banco de dados!'.$exception);
}

?>