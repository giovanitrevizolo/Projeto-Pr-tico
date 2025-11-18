<?php 
include("html/head.php");
include("function/conectarBD.php");

if(str_contains(strtolower($_POST['resposta']) ,strtolower($_POST['pais']))){
    echo "<p>Parabens você <strong>ACERTOU</strong></p>";
} else {
    echo"<p>Você <strong>ERROU</strong></p>";
    echo"<p> a resposta é " . $_POST['resposta'] . "</p>";
}

?>

<button onclick="window.location.href='jogoDificil.php'">Jogar Novamente</button>
<br>
<br>
<button onclick="window.location.href='index.php'">Menu Inicial</button>
<?php
$conexao->close();
include("html/footer.php");
?>