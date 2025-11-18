<?php
    include("html/head.php");
    include("function/conectarBD.php");
?>
<h1>Lista de todos os países e suas capitais</h1>
<?php



$sql = "SELECT pais, capital FROM jogo ;";

if($resultado = $conexao->query($sql)) { 
    ?>
    <table id="tabela">
        <thead>

            <tr>
                <th>Pais</th>
                <th>Capital</th>
            </tr>
        </thead>
        
        <?php
    while ($obj = $resultado -> fetch_object()) {
            echo "<tr><td>$obj->pais</td>";
            echo "<td>$obj->capital</td></tr>";
    }
    ?></table><?php      
}   
    
$conexao->close();
?>
<?php include("html/footer.php")?>