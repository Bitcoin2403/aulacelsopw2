<?php

$email = $_post{'email'}
$senha = $_post{"senha"}
$confirmacao = $_post{'confirmar'}

if ( $senha || $confirmacao ) { 
echo "bem vindo"; } 
else {echo "prencha os campos corretamente ";}

?>








<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="">
</head>
<body>
<br><br><br><br><br><br>
<form method="POST">
    <tr>
        <table align="center" border="1" f>
        <td><label for="email">E-mail</label></td>
        <td>  <input type="text"></td>
    </tr>
    <tr>
        <td><label for="Senha">Senha</label></td>
        <td><input type="text"></td>
    </tr>
    <tr>
        <td><label for="ConfirmarSenha">Confirmar Senha</label></td>
        <td><input type="text"></td>
    </tr>
</table>
<div align="center">
  <button >Salvar</button> <br>
  </div>








 </div>
 </form>    

</body>
</html>
