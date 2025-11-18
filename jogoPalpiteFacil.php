<?php 
include("html/head.php");
if ($_POST['resposta'] === $_POST['alternativa']){
    echo "<p>Parabens você <strong>ACERTOU</strong></p>";
} else {
    echo"<p>Você <strong>ERROU</strong></p>";
    echo"<p> a resposta é " . $_POST['resposta'] . "</p>";

}
?>

<button onclick="window.location.href='jogoFacil.php'">Jogar Novamente</button>
<br>
<br>
<button onclick="window.location.href='index.php'">Menu Inicial</button>


<?php

include("html/footer.php");

?>