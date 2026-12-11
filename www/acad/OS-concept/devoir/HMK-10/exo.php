<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Installation et Configuration d'un SIEM</h3>

<ol>
<li>Installation et Configuration d'un SIEM
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Expérimenter une gestion d'évènements liés à la sécurité par le SIEM
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=HMK-10/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>