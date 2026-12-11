<?php if (isset($i)) ; else $i=4;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>:   (20 Points)</h3>

<ol>
<li>Installer une machine RHEL 8.1 "SERV-1" (Server Infrastructure) en tenant compte des paramètres ci-dessus (3 Points)<br><br>
<li>Creer sur "SERV-1" un dépot RPM (Contenu du DVD RHEL 8.1) accessible via  FTP (Utiliser le répertoire /var/ftp/RH-DVD)(3 Points)<br><br>
<li>Afficher le contenu des fichiers de configuration du dépôt [Faire des captures] (3 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Exécuter la commande "yum repolist" [Faire une capture] (3 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Installer la machine "DESK-1" via ftp [Faire une capture de la page de configuration des paramètres du pré-installation Environment] (4 Points)<br><br>
<li>Installer la machine "DESK-2" en utilisant le fichier de Configuration kickstart de DESK-1 copié sur le serveur ftp de SERV-1<br>
	[Faire une capture de la page de configuration du lien KS] (4 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	Boot Machine and Tape tab key
	</font><br><br>';     }   ?>


</ol>