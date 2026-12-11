<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: Install RHEL 8.1 via Kiskstart file (20 Points)</h3>

NB:<br>
Chaque question vaut 5 Points<br>
Les Questions 3 et 4 doivent se faire en présence du surveillant<br>
Les documents sont autorisés<br>
Durée : 3h<br>

<ol>
<li>Installer une machine RHEL 8.1 "SERV-1" (Server Infrastructure)<br><br>
<li>Creer sur "SERV-1" un dépot RPM (Contenu du DVD RHEL 8.1) accessible via  FTP (Utiliser le répertoire /var/ftp/RH-DVD)<br><br>
<li>Installer la machine "DESK-1" via ftp<br><br>
<li>Installer la machine "DESK-2" en utilisant le fichier de Configuration kickstart de DESK-1 copié sur le serveur ftp de SERV-1<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	Boot Machine and Tape tab key
	</font><br><br>';     }   ?>


</ol>


<hr><hr>
<a target="_blank" href ="index.php?dev=01/exo&mode=on">+ </a>Correction<BR>
 