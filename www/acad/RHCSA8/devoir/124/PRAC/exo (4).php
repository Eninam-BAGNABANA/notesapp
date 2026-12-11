<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Examen Final Pratique 03</h3>

<h4>Instructions</h4>

■ Télecharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaque question les commandes exécutées dans le fichier word (En couleur Bleu)<br>
■ Faire et insérer les captures d'écran lorsque la question le demande<br>
■ Convertir le fichier en PDF et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>



<?php
$i=0;

include ("devoir/124/EFP-03/exo1.php");
include ("devoir/124/EFP-03/exo2.php");
include ("devoir/124/EFP-03/exo3.php");
include ("devoir/124/EFP-03/exo4.php");

?>

<center>*******************************BON DEVOIR****************************</center>


<hr><hr>
<a target="_blank" href ="index.php?dev=124/EFP-03/exo&mode=on">+ </a>Correction<BR>