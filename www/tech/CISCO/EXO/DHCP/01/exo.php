<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Configure Cisco Router as dhcp Server</h3>
<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Renommer le routeur par "R1"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname R1
	</font><br><br>';     }   ?>
<li>Sécuriser l'accès au mode enable par le mot de passe secret "cisco"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#enable secret cisco
	</font><br><br>';     }   ?>
<li>Adressez puis allumer l'interface du routeur.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#int f0/0
R1(config-if)#ip address 192.168.10.254 255.255.255.0
R1(config-if)#no shut

	</font><br><br>';     }   ?>

<li>Nous allons configurer R1 comme serveur DHCP du réseau 192.168.10.0 afin qu'il attribue automatiquement une configuration IPv4 aux machines.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>En première étape nous allons exclure l'adresse du routeur qui doit être static vu qu'il joue le rôle de serveur DHCP.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ip dhcp excluded-address 192.168.10.254
	</font><br><br>';     }   ?>

<li>Créer le pool dhcp "MY-NETWORK" qui va identifier notre réseau 192.168.10.0<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ip dhcp pool MY-NETWORK
	</font><br><br>';     }   ?>

<li>Dans la configuration spécifique du pool indiquer l'adresse IP et le masque du réseau<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(dhcp-config)#network 192.168.10.0 255.255.255.0
	</font><br><br>';     }   ?>

<li>Enrégistrer la configuration active comme configuration de démarrage puis exécuter les requêtes DHCP sur les 4 machines<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=DHCP/01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>