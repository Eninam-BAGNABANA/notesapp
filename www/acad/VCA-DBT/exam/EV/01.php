<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Licence Jour Promo 2019 - Devoir Partiel</h3>
NB: <BR>
■ Traiter les exercices et les questions des exercices dans l'ordre<BR>
■ Toujours mettre de l'espace entre 2 questions et entre les exercices <BR>
■ Toute partie entâchée par Le non respect de ces consignes ne sera pas notée<BR>


<?php
$i=0;

include ("exam/EXOS/exo1.php");
include ("exam/EXOS/exo2.php");
//include ("devoir/PART-I/FINAL-01/exo2.php");
//include ("devoir/PART-I/FINAL-01/exo3.php");
//include ("devoir/PART-I/FINAL-01/exo4.php");

?>

<center>*******************************BON DEVOIR****************************</center>


<hr><hr>
<a target="_blank" href ="index.php?exam=EV/01&mode=on">+ </a>Correction<BR>