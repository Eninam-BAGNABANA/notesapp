<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Windows  (5 Points)</h3>

<ol>
<li>Quel Outil Natif en CLI de Windows permet de créer des partitions et SGF sur les disques?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"> DISKPART</font><br><br>';     }   ?>
<li>Décrire comment Partitionner un disque et créer des SGF sur ces partitions.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faisant usage du CLI Citer les commandes nous permettant de faire les opérations basiques sur le SGF (Copie, Suppression, déplacement, navigation, ...)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire l'installation du serveur Apache sur votre système Windows
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le principal fichier de Configuration du serveur http sous Apache?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire le fonctionnement d'un serveur Web (Préciser les interactions avec le client web)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Nous disposons de 2 interfaces graphiques nous permettant de configurer le pare-feu. Lesquels?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire la configuration du pare-feu avec l'interface la plus avancée.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Proposer nous une configuration du serveur Apache pour héberger sur une même machine plusieurs sites web qui doivent être accessibles via leur nom de domaine.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Comment gérez vous la lecture et l'analyse des Logs?
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>	
</ol>