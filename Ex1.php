<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exercicío de PHP </h1>

    <p> 
        Digite o nome do cliente <br>
        <input type="text" name="nome">
    </p>

    <p>
        Escolha o sexo do cliente<br>
        <input type="radio" name="sexo" value="F">Feminino <br>
        <input type="radio" name="sexo" value="M">Masculino <br>
    </p>

    <p>
        Digite o valor da compra <br>
        <input type="text" name="valorcompra">
    </p>

    <p>
        <input type="submit" value="calcular">

    </p>

    <?php

     if(isset($_REQUEST["calcular"])){
            $nome = $_REQUEST["nome"];
            $sexo = $_REQUEST["sexo"];
            $valorcompra = $_REQUEST["valorcompra"];
           
     }
     if($sexo = "F" ){
        $total = $calcular - (20/100);
     }

     if($sexo = "M" ){
        $total = $calcular  (20/100);
     }
           

            echo "Nome: $nome";
            echo "Sexo: $sexo";
            echo "Valor da compra $valorcompra";
            echo "Valor da conta com desconto: $total"
    ?>
    </body>
</html>