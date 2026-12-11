<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercice : TRUNK</h3> 

<IMG SRC="/courses/ccna/exo/08/trunk-01/topo.jpg"><br><br>

Questions<br>
1	Réalisez la topologie décrite ci-dessus<br><br>
2	Testez les combinaisons du tableau et remplir la colonne Trunk par OUI ou NON <br><br>
<IMG SRC="/courses/ccna/exo/08/trunk-01/tab.jpg">

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<IMG SRC="/courses/ccna/exo/08/trunk-01/tab-resolved.jpg">
</font><br><br>';     }   ?>

<hr><hr>
<a target="_blank" href ="index.php?exo=08/TRUNK-01/exo&mode=on">+ </a>Correction<BR>