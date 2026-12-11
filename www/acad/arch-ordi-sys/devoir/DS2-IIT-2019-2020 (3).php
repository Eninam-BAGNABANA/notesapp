<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Devoir  Surveillé 2 IIT L1 2019-2020</h3>

NB:  <br>
■ Présentation de la copie (1 Point), <br>
■ Interdiction de l'Usage de la calculatrice <br>


<?php
$i=0;

 include ($site."/courses/arch-ordi-sys/devoir/cpu-01/exo.php");
 include ($site."/courses/arch-ordi-sys/devoir/netsec-01/exo.php");
 include ($site."/courses/arch-ordi-sys/devoir/perfo-01/exo.php");
 include ($site."/courses/arch-ordi-sys/devoir/data-01/exo.php");

?>

*******************************BON DEVOIR****************************


<hr><hr>
<a target="_blank" href ="index.php?dev=DS2-IIT-2019-2020&mode=on">+ </a>Correction<BR>