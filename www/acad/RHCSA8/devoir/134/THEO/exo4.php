<?php if (isset($i)) ; else $i=3;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Apache, Network Storage  (5 Points)</h3>

<ol>
<li>Quel est le principal fichier de configuration du serveur Apache?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/etc/httpd/conf/httpd.conf</font><br><br>';     }   ?>
<li>Quel répertoire par défaut constitue la racine des documents du serveur Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/var/www/html/</font><br><br>';     }   ?>
<li>Quel est le démon utilisé par le serveur Apache?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">httpd.service	</font><br><br>';     }   ?>
<li>Quels sont les 2 protocoles utilisées pour l'accès au stockage en réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">SMB et NFS</font><br><br>';     }   ?>
<li>Quelle est la particularité de chacun de ces 2 protocoles?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	NFS entre machines Linux et SMB entre machines Linux et Windows
	</font><br><br>';     }   ?>

</ol>