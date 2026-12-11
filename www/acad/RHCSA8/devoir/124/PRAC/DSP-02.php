<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Devoir Partiel Pratique 02</h3>

<h4>Instructions</h4>
■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaque question les captures d'écran pour montrer les commandes exécutées et configurations faites<br>
■ Convertir le fichier en PDF , Ajouter votre nom au début du nom du fichier et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>


<?php
$i=0;

include ("devoir/124/EFP-03/exo1.php");
include ("devoir/124/EFP-03/exo2.php");
include ("devoir/124/EFP-01/exo2.php");

?>

<center>*******************************BON DEVOIR****************************</center>


<hr><hr>
<a target="_blank" href ="index.php?dev=124/DSP-02&mode=on">+ </a>Correction<BR>