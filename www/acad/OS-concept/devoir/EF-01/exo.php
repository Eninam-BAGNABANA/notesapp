<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Examen Final</h3>
NB: <BR>
■ Traiter les exercices et les questions des exercices dans l'ordre<BR>
■ Toujours mettre de l'espace entre 2 questions et entre les exercices <BR>
■ Toute partie entâchée par Le non respect de ces consignes ne sera pas notée<BR>


<?php
$i=0;

include ("devoir/MEM-01/exo.php");
include ("devoir/EF-01/exo1.php");
include ("devoir/EF-01/exo2.php");
include ("devoir/EF-01/exo3.php");
//include ("devoir/Schedule-01/exo.php");



?>

<center>*******************************BON DEVOIR****************************</center>


<hr><hr>
<a target="_blank" href ="index.php?dev=EF-01/exo&mode=on">+ </a>Correction<BR>