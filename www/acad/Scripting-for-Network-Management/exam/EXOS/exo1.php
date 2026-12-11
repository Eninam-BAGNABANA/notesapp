<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>
<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h4>Exercice <?php $i++; echo "$i"   ?> : Protocole SNMP (13 Points)</h4>


<ol>
<li>Citer les différentes versions du protocole SNMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire les rôles du SNMP Manager, SNMP Agent et la MIB.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Lequel des 3 outils envoie les messages d’alerte ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quels sont les ports utilisés pas le SNMP Manager et le SNMP Agent ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
L\'agent utilise le port 161 et le manager, le port 162.
	</font><br><br>';     }   ?>
<li>Citer les 6 fonctions basiques qui permettent de faire des opérations via SNMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Définir OID et dire ce que ça représente.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous linux Quel outil faut-il installer pour activer le protocole SNMP ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
net-snmp
	</font><br><br>';     }   ?>
<li>Ecrire la commande qui nous permet d’installer toutes les composantes de l’outil sous RHEL8
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
yum install net-snmp*
	</font><br><br>';     }   ?>
<li>Décrire les étapes de l’activation et de la configuration de SNMP sous Windows
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous RHEL8 Quel est le fichier de configuration de base du SNMP ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
/etc/snmp/snmpd.conf
	</font><br><br>';     }   ?>
<li>Se basant sur les infos ci-dessous Afficher sur RHEL8<br>
	La Taille totale de la mémoire RAM<br>
	La taille de la mémoire RAM disponible<br>
	La taille de la quantité de mémoire libre<br>
	Le contact et la Localisation<br>
Community : Public<br>
IP : 192.168.1.1<br>

<img src="exam/EXOS/exo1-OID.jpg">
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>




<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>






