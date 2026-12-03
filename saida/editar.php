<?php
    if(isset($_GET["id"])){
        $pagina=$_GET["id"];

        $stmt = $pdo->prepare('select * from usuarios where id_usu = :id');
        $stmt->bindValue(':id', $pagina);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<form action="usuario/salvar_alteracao.php" method="post">
    <input type="hidden" name="id" value="<?php echo $resultado[0]["id_usu"] ?? '' ?>">

    <label>Nome</label>
    <input type="text" id="nome" name="nome" required placeholder="Digite seu nome" value="<?php echo $resultado[0]["nome"] ?? '' ?>">

    <label>Email</label>
    <input type="email" name="email" id="email" required placeholder="Digite seu Email" value="<?php echo $resultado[0]["email"] ?? '' ?>">

    <label>Senha</label>
    <input type="password" name="senha" id="senha" required  value="<?php echo $resultado[0]["email"] ?? '' ?>">

    <label>Contato</label>
    <input type="text" name="contato" required placeholder="Digite seu contato" value="<?php echo $resultado[0]["contato"] ?? '' ?>">
    <imput id="id" name="id" value=<?=$id?> />

    <input id="salvar" name="salvar" type="submit" value="Salvar">
</form>