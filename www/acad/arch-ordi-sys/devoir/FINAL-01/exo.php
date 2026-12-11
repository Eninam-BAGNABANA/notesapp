<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Examen Final</h3>
NB: <BR>
■ Traiter les exercices et les questions des exercices dans l'ordre<BR>
■ Toujours mettre de l'espace entre 2 questions et entre les exercices <BR>
■ Ne pas laisser de grands espaces blancs ou des pages entières blanches entre les exercices<BR>
■ Toute partie entâchée par Le non respect de ces consignes ne sera pas notée<BR>


<?php
$i=0;

include ("devoir/data-01/exo.php");
include ("devoir/Data-Network-Com-01/exo.php");
include ("devoir/perfo-01/exo.php");
include ("devoir/netsec-01/exo.php");

?>

*******************************BON DEVOIR****************************


<hr><hr>
<a target="_blank" href ="index.php?dev=FINAL-01/exo&mode=on">+ </a>Correction<BR>