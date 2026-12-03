<?php
include 'conexao.php'
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="tudo">
      <header>
            <h1>Dashboard</h1>
      </header>
          <nav>
                 <h1>menu</h1>
                 <a href="dashboard.php">Home</a>
                 <a href="dashboard.php?pagina=1">Usuários</a>
                

         </nav>
          <main>
                <h1>Centro</h1>
                <?php
                if(isset($_GET["pagina"])){
                $pagina=$_GET["pagina"];
                if($pagina==1){
                      include "usuario/listar.php";
                }
                if($pagina==2){
                      include "usuario/cadastro.php";
                }
                if($pagina==3){
                      include "usuario/editar.php";
                }
                if($pagina==4){
                      include "usuario/deletar.php";
                }
                if($pagina==5){
                      include "funcionario/listar.php";
                }
                if($pagina==6){
                      include "funcionario/cadastro.php";
                }
                if($pagina==7){
                      include "funcionario/editar.php";
                }
                if($pagina==8){
                      include "funcionario/deletar.php";
                }

                }else{
                      include "inicio.php";
                }
                       
                ?>

         </main>
         <!-- Rodapé: dados de copyright, redes sociais e termos de uso -->
         <footer>
            <p>&copy; 
                  2026 Meu Portal Web - Todos os direitos reservados.
            </p>
        </footer>
    </div>
</body>
</html>
