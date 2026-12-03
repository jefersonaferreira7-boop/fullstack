<?php
    if(isset($_GET["id"])){
      $pagina=$_GET["id"];
$stmt = $pdo->prepare('delete from usuarios where id_usu='. $id);
if($stmt->execute()){
    echo "registro apagado com sucesso!";
    header("Refresh: 5; url=../dashboard.php?pagina=1");
}else{
    echo "Houve um erro!";
}

    }
?>