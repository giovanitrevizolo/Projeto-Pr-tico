<?php 
include("html/head.php");

include("function/sortear5.php");

$numero = rand(0, 4);

?>

<h1>Adivinhe</h1>
<p>Qual desses países tem como capital : <?=$capitais[$numero]?>  ? </p>

<form action="jogoPalpiteFacil.php" method="POST">
  
    <label for="alternativa">
        <input type="radio" id="0" name="alternativa" value="<?=$paises[0]?>">
    <?=$paises[0]?></label><br>
    
    <label for="alternativa">
        <input type="radio" id="1" name="alternativa" value="<?=$paises[1]?>">
    <?=$paises[1]?></label><br>

    <label for="alternativa">
        <input type="radio" id="2" name="alternativa" value="<?=$paises[2]?>">
    <?=$paises[2]?></label><br>

    <label for="alternativa">   
        <input type="radio" id="3" name="alternativa" value="<?=$paises[3]?>">
    <?=$paises[3]?></label><br>

    <label for="alternativa">   
        <input type="radio" id="4" required name="alternativa" value="<?=$paises[4]?>">
    <?=$paises[4]?></label><br>

    <label for="resposta">
        <input type="hidden" value="<?=$paises[$numero]?>" name="resposta">
    </label><br>

    <input type="submit" value="Adivinhar">

</form>

<?php
include("html/footer.php");
?>