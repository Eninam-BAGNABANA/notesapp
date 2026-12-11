<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h4>IIT Licence 1 2019-2020</h4>
<h3>DEVOIR DE MAISON 1: ACL (20 Points)</h3>

NB:<br>
A ramasser au plus tard Lundi le 23 Mars 2020<br>
Livrables  par email sur <font color="blue">eninam.bagnabana@ipnetinstitute.com</font> : <br>
■ Document PDF avec toutes les questions traitées idiquant votre Nom et Prénoms.<br>
■ Fichier pkt de la topologie<br>
■ La présentation du document pdf doit être irréprochable<br>
■ Les fichiers pdf et pkt doivent être nommés sous le format NOM-PRENOMS<br>
■ Toute copie identifiée sera sanctionnée par la note "0"
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Identifier en regardant le propriétaire du fichier dans les propriétés
</font><br><br>';     }   ?>
<br><br>

<img src="/courses/ccna/devoir/IIT-L1-2019-2020/DDM-1-TOPO.jpg">

<br><br>

<ol>
<li>Réaliser la topologie ci-dessus
<li>Etablir le tableau d'adressage de toute la topologie	
<li>Faire l'adressage de la topologie
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer sur le serveur les services HTTP, MAIL, WEB
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage statique pour que tous les hôtes communiquent entre eux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ajouter les adresses des hôtes A,B,C,D,E sur le serveur DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester la commnication entre machines se basant sur les noms au lieu des adresses IP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Empêcher le réseau 192.168.2.0 de faire usage du service DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>A ne doit accéder qu'au service web du serveur. Configurer R1 à cet effet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En faisant usage d'une ACL Nommée empêcher le réseau 192.168.3.0 de communiquer avec le serveur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En faisant usage d'une ACL Nommée empêcher B d'utiliser le service DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=acl-04/exo&mode=on">+ </a>Correction<BR>