<?php 
include("html/head.php");
include("function/sortear.php");

foreach (sortear1() as $respostaPais => $respostaCapital) {
    ?>
<p>Qual a capital do pais : <strong><?=$respostaPais?></strong>?</p>

<form action="jogoPalpite.php" method="post">
    <label for="pais"><input name="pais" type="text" id="pais" placeholder="Adivinhe a capital" required list="capitais"></label>
    <br>
    <br>
    <label for="resposta"><input type="hidden" name="resposta" id="resposta" value="<?=$respostaCapital?>"></label>
    <input type="submit" value="Adivinhar">
</form>

<?php 
}
include("capitais/capitais.php");
echo '<datalist id="capitais">';
foreach ($capitais as $key => $value) {
    echo "<option value='$value'>";
}
echo "</datalist>";

    

include("html/footer.php");
?>