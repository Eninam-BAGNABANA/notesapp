<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 02 - Etude Comparative entre CLI et GUI sous Linux</h3>


<ol>
<li>Sur une VM, Installer un OS (Ubuntu, CentOS ou Redhat)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Montrer avec des captures d'écrans la gestion des processus, services, disques en CLI
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Montrer avec des captures d'écrans la gestion des processus, services, disques en GUI
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Elucider la différence entre le GUI et le CLI en précisant les Avantages et Intérêts de l'un et de l'autre
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=TP/02&mode=on"><button id="sectionbutton2">Correction</button></a><BR>