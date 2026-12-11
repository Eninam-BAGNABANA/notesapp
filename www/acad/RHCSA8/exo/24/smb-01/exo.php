<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE: SMB Server Configuration</h3>

<ol>
<li>Créer le répertoire /SAMBA-SHARE/ qui sera uilisé pour le stockage en réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accordez toutes les permissions à tous les utilisateurs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Affectez la propriété du répertoire à l'utilisateur "nobody" et au groupe "nobody"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer le serveur "samba"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le principal fichier de configuration
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Attribuer des mots de passe spécifiques à samba aux utilisateurs valides configurés et à l'utilisateur "nobody"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Démarrer et mettre en mode enable les services smb et nmb
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accordez les autorisations d'accès sur le pare-feu et sur SELINUX
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis un système Windows mapper un lecteur réseau sur le répertoire /SAMBA-SHARE/ 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img height="600" width="1100" src="/courses/RHCSA8/EXO/24/SMB-01/WINDOWS/01.png"><br><br>
<img height="600" width="1100" src="/courses/RHCSA8/EXO/24/SMB-01/WINDOWS/02.png"><br><br>
<img height="600" width="1100" src="/courses/RHCSA8/EXO/24/SMB-01/WINDOWS/03.png"><br><br>
<img height="600" width="1100" src="/courses/RHCSA8/EXO/24/SMB-01/WINDOWS/04.png"><br><br>
<img height="600" width="1100" src="/courses/RHCSA8/EXO/24/SMB-01/WINDOWS/05.png"><br><br>
<img height="600" width="1100" src="/courses/RHCSA8/EXO/24/SMB-01/WINDOWS/06.png"><br><br>

	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=24/smb-01/exo&mode=on">+ </a>Correction<BR>