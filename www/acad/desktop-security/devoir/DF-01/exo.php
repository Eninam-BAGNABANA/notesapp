<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Examen Final</h3>

<?php
$i=0;

include ("devoir/DF-01/exo1.php");
include ("devoir/DF-01/exo2.php");
include ("devoir/DF-01/exo3.php");
include ("devoir/DF-01/exo4.php");

?>

<center>*******************************BON DEVOIR****************************</center>


<hr><hr>
<a target="_blank" href ="index.php?dev=DF-01/exo&mode=on">+ </a>Correction<BR>