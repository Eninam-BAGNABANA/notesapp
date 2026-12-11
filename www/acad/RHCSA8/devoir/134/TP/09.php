<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 09 - SMB Configuration</h3>


<ol>
<li>Configurer le server SMB sur la machine redhat nommée server.lab.tg<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer sur votre Hôte Windows un mappage Réseau accédant au partage SMB<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le client windows accéder au partage et y créer ou ajouter un fichier<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le serveur vérifier la présence du fichier ajouté.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

Instructions<br>
- A Chacune des questions insérer des captures d'écran montrant la configuration faite<br>



<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?dev=134/TP/09&mode=on"><button id="sectionbutton2">Correction</button></a><BR>