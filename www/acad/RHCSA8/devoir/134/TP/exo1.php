<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 01 : Install RHEL 8.1 via Kiskstart file (20 Points)</h3>

<ol>
<li>Installer une machine RHEL 8.1 "SERV-1" (Server Infrastructure) (5 Points) <br><br>
<li>Créer sur "SERV-1" un dépot RPM (Contenu du DVD RHEL 8.1) accessible via  FTP (Utiliser le répertoire /var/ftp/RH-DVD) (5 Points)<br><br>
<li>Installer la machine "DESK-1" (Server with GUI) via ftp (5 Points) <br><br>
<li>Installer la machine "DESK-2" en utilisant le fichier de Configuration kickstart de DESK-1 copié sur le serveur ftp de SERV-1 (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	Boot Machine and Tape tab key
	</font><br><br>';     }   ?>


</ol>


<hr><hr>
<a target="_blank" href ="index.php?dev=134/TP/exo1/exo&mode=on">+ </a>Correction<BR>
 