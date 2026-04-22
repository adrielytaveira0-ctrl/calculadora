<?php

$nume1 = $_POST['num1'];
$operacao = $_POST['operation'];
$nume2 = $_POST['num2'];

$resul = 0;

switch ($operacao) {
    case '+':
        $resul = ($nume1 + $nume2);

        break;
    case '-':
        $resul = ($nume1 - $nume2);

        break;
    case '*':
        $resul = ($nume1 * $nume2);

        break;
    case '/':
   if ($nume1==0 || $nume2==0){ $resul =( "Não tem como calcular ");}
 elseif ($resul= $nume1/$nume2)
 break;}
 


   
           
            

        



?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">

    <title>resultado</title>
    <style>
        body {
        background-image: url("praia.jpeg");
    background-repeat: no-repeat; 
    padding: 10px;

        }

        h1 {
            color: #000000;
            display: flex;
            align-items:center;
            justify-content:center;
            height: 150svh;
            padding: 100px;
            
            position: relative;
            top: -400px
        }
    </style>


</head>

<body>
    <div>
        <h1 class="ali"> resultado : <?php echo ($resul);
                                        ?></h1>
    </div>

</body>

</html>