<?php 
$pais = $_POST['pais'];
$sql = "SELECT capital_sem_acento FROM jogo where pais = '$pais';";

if($resultado = $conexao->query($sql)) {
    if($resultado->num_rows > 0){
        while ($row = $resultado -> fetch_assoc()) {
            echo "Capital " . $row['capital_sem_acento'];
        } 
    }
}
?>