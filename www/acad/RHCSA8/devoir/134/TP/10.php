<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 10 - NTP Configuration</h3>


<ol>
<li>Sur un serveur redhat configurer le serveur NTP<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis votre hôte Windows synchronise l'horloge avec le serveur NTP configuré<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur le serveur afficher la liste des clients NTP<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

Instructions<br>
- A Chacune des questions insérer des captures d'écran montrant la configuration faite<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?dev=134/TP/10&mode=on"><button id="sectionbutton2">Correction</button></a><BR>