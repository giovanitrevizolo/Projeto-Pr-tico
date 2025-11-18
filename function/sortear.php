<?php 
function sortear1():array{

    include("conectarBD.php");
    
    $idSorteado = mt_rand(1 , 201);
    $sql = "select pais , capital from joguinho where id = '$idSorteado';";
    if($resultado = $conexao->query($sql)) {
        if($resultado->num_rows > 0){
            while ($row = $resultado -> fetch_assoc()) {
                $respostaPais = $row['pais'];
                $respostaCapital = $row['capital'];
            } 
        }
    }
    $resposta = ["$respostaPais" => "$respostaCapital"];
    $conexao->close();
    return $resposta;

}
    ?>