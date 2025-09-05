<?php
$nota1 = $_POSTS [' nota1 '];
$nota2 = $_POSTS [' nota2 '];
$nota3 = $_POSTS [' nota3 '];

$media + ($nota1 + $nota2 + $nota3) / 3;

echo "<h2> Média final: " . number_format ($media, 2) . "</h2>";

if ($media >= 7) {
   echo " <p style=' color:green; ' >SITUAÇÃO: Aprovado</P>";
} elseif ($media >= 5) {
   echo " <p stele='color:orange;'>SITUAÇÃO: Recuperação</P>";
} else {

   echo "<p style= ' color: red; ' >Situação: Reprovado/p>";
}
?>
