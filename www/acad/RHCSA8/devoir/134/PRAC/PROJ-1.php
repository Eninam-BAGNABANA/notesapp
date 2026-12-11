<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Projet 01: Mise en Place d'un serveur multifonction</h3>

Installer un serveur sans interface graphique puis configurer les services ci-dessous



<ol>
<li>Dépôt RPM via FTP<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>DHCP Server (IP, mask, dns, gateway). Le rôle DNS du VMnet désactivé, Le Client DHCP Windows devrait suite à une requête recevoir les 4 paramètres. L'adresse DNS doit être celle du serveur.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>DNS Server BIND (Serveur autoritaire pour un domaine en suite le cache pour les domaines internet)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Apache avec Hébergement de sites Web. Au minimum 2 websites avec des noms de domaine différents. Notre serveur doit être le serveur autoritaire de ces 2 noms de domaines.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Serveur Mail Postfix. Depuis un utilisateur user1@panda.tg envoyez un email à un autre utilisateur user2@panda.tg , Se connecter avec le compte user2 et consulter le mail<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>NTP Serveur. Depuis le Client Windows Synchroniser l'horloge avec notre serveur. Vérifier la synchronisation sur le serveur avec la commande chronyc clients. <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>FTP Server (Upload and Download). Depuis le Client Windows (Filezilla ou WinSCP) Télécharger puis uploader un fichier.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>SNMP Server. Depuis Un client Windows (Adrem SNMP Walker,...). Lancer une requête SNMP sur le seveur.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>MariaDB. Faire une requête sur le serveur de base de données.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>OpenLDAP. Joindre une machine Linux au domaine. Se connecter sur la machine jointe avec un compte utilisateur créé sur le contrôleur de domaine.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Virtualization. Installer une machine virtuelle peut importe l'OS<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=134/PROJ-1&mode=on">+ </a>Correction<BR>