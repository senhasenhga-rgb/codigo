<?php
session_start();
?>
<html>
<head>
</head>
<body>
<form method= "POST" action= "processa.php">
<label>Nome:</label>
<input type ="text name="campo_nome placeholder="digite seu nome">
<br>
<label> Email:</label>
<input type ="text name="campo_email placeholder="digite seu email">
<br>
<input type="submit" value="cadastrar">
</form>
</html>

