<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = $_POST["data"];
    $hora = $_POST["hora"];
    $descricao = trim($_POST["descricao"]);

    if ($data && $hora && $descricao) {
        $linha = "$data $hora - $descricao";
        file_put_contents("eventos.txt", $linha . PHP_EOL, FILE_APPEND);
	}
    }
    header("location: index.php");
    exit();	


