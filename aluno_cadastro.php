<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include "menu.php" ?>
   
   <div class="conteudo">
    <h3>Cadastro de alunos</h3>

    <form action="#" method="post">

    <p>
        Digite o nome do aluno: <br>
        <input type="text" name="nome">
    </p>

    <p> 
        Digite a cidade: <br>
        <input type="text" name="cidade">
    </p>

    <p>
        Digite o nome do estado: <br>
        <input type="text" name="estado">
    </p>

    <p>
        <input type="submit" name="Enviar" value="Cadastrar">
    </p>
</form>
</body>
</html>
