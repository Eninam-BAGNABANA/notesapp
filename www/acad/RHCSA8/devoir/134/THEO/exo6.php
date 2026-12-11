<?php if (isset($i)) ; else $i=5;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>:  Secure Shell (SSH)  (5 Points)</h3>

<ol>
<li>Quel est le rôle joué par le protocole SSH ? (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">Accès sécurisé au système</font><br><br>';     }   ?>

<li>Dans quel fichier le client ssh stocke les clefs publiques recues? (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">~/.ssh/known_hosts</font><br><br>';     }   ?>
<li>Quelles sont les étapes de configuration du SSH Key-based Authentication? (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Génération de la paire de clefs<br>
Envoi de la clef publique au serveur<br>
	</font><br><br>';     }   ?>
<li>Quel est le principal fichier de configuration du serveur ssh? (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/etc/ssh/sshd_config</font><br><br>';     }   ?>

<li>Citer et Décrire deux configurations à faire sur le serveur SSH afin de renforcer la sécurité (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Empêcher la connexion via le compte root<br>
Autoriser uniquement les connexions key-based<br>
	</font><br><br>';     }   ?>


</ol>