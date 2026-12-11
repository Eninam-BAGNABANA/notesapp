<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice 01: SNMP Server Configuration</h3>



<ol>
<li>Installer le serveur snmp "net-snmp"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le serveur avec les paramètres ci-dessous<br>
	- Security name : IPNET<br>
	- Community : snmpass<br>
	- Group: L2RSS<br>
	- View: VOISTOUT<br>
	- Version: v2
	<?php   if ($mode=="on") { echo'<br> <br> <font color="blue">
Editer le fichier /etc/snmp/snmpd.conf en ajoutant les configurations ci-dessous dans les sections correspondantes<br><br>

com2sec IPNET 127.0.0.1 snmpass<br>
group L2RSS v2c IPNET<br>
view VOISTOUT included .1<br>
access L2RSS "" any noauth exact VOISTOUT VOISTOUT none<br>


	</font><br><br>';     }   ?>
<li>Avec le client snmpget afficher la taille totale de la mémoire RAM
	<?php   if ($mode=="on") { echo'<br><br>  <font color="blue">
<img src="exo/04/01/01.png">
	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=04/01/exo&mode=on">+ </a>Correction<BR>