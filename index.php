<?php
echo "ola mundo <br>";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $teste = $_POST["teste"];
    echo $teste;
    $teste = $_POST["teste"] ?? "";
   echo $_POST["teste"] ?? "";
   echo $_POST["fruta"] ?? "";
   echo $_POST["nome"] ?? "";
   echo $_POST["idade"] ?? "";
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="teste">
        <input type="text" name="fruta">
        <input type="text" name="nome">
        <input type="text" name="idade">
            <button> 
                Enviar
            </button>

    </form>      
</body>
</html>