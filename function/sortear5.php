<?php 

include("conectarBD.php");
$opcoes = [];
$n = 0;
for ($n=0; $n < 5 ; $n++) { 
    $idSorteado = mt_rand(1 , 201);
    $sql = "select pais , capital_sem_acento from joguinho where id = '$idSorteado' ; ";
    if($resultado = $conexao->query($sql)) {
        if($resultado->num_rows > 0){
            while ($row = $resultado -> fetch_assoc()) {
                $paises[] = $row['pais'];
                $capitais[] = $row['capital_sem_acento'];                    
            } 
        }
    }
}

?>

