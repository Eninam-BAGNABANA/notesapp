<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 08 - NFS Configuration</h3>


<ol>
<li>Configurer le server NFS sur la machine nommée server.lab.tg<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le client NFS sur la machine nommée client.lab.tg<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le client accéder au partage et y créer ou ajouter un fichier<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le serveur vérifier la présence du fichier ajouté.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

Instructions<br>
- A Chacune des questions insérer des captures d'écran montrant la configuration faite<br>



<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?dev=134/TP/08&mode=on"><button id="sectionbutton2">Correction</button></a><BR>