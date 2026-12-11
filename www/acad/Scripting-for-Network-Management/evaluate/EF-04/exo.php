<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Evaluation 04 : Devoir sur Table</h3>

<img src="evaluate/EF-04/PIC.jpg">

<h4>Instructions</h4>
- Pour Chacune des questions Expliciter clairement les étapes, les actions à mener et les commandes nécessaires<br>
- Documents autorisés.<br>
- Communauté : ipnetsnmpass<br>
- Security-name: Mynetwork<br>
- Groupname: SUPERVISEURS<br>
- VUE: VUEADMINS<br>



<ol>
<li>Configurer le serveur SNMP sur "CISCO-ROUTER".<br>
	Mettre sur le rabat toutes les commandes de configuration en expliquant les étapes.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer le serveur SNMP sur "WINDOWS-PC"<br>
	Décrire vraiment (Onglets, fenêtres, boutons, ...) en détail la configuration.<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le serveur SNMP sur "LINUX-SERVER"<br>
	Décrire en détail les étapes de l'installation à la configuration.<br>
	Mettre sur le rabat le contenu nécessaire du fichier de configuration<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur "SUPERVISEUR" Installer et configurer le logiciel de supervision "OPManager" ou "PRTG" pour superviser les 3 serveurs SNMP.<br>
	Décrire en détail les étapes de l'installation à la configuration.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ecrire un script en bash permettant de superviser les 3 serveurs SNMP<br>
	Mettre le script sur le rabat<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>



<hr><hr>
<a target="_blank" href ="index.php?exo=exo_dir/exo&mode=on">+ </a>Correction<BR>