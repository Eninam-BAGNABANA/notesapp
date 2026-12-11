<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - AAA - Local Base</h3>
<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<p>Le modèle AAA est un modèle de contrôle d'accès qui se focalise sur 3 aspects l'Authentification, l'Autorisation et la Traçabilité
Nous disposons de 2 méthodes d'Authentification AAA. Dans cet exercice nous allons utiliser la méthode Authentification AAA locale</p>

<ol>
<li>Faire l'adressage du réseau puis renommer le routeur comme indiqué sur la Topologie.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname R1<br>
R1(config)#int f0/0<br>
R1(config-if)#ip address 10.0.0.1 255.255.255.252<br>
	</font><br><br>';     }   ?>

<li>Sécuriser l'accès au Mode Privilège du routeur par le mot secret "cisco123" puis crypter tous les mots de passe de l'équipement<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#enable secret cisco123<br>
R1(config)#service password-encryption <br>
	</font><br><br>';     }   ?>

<li>Créer le compte utilisateur (username: "kekeli" , secret: "keli123" )<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#username kekeli secret keli123
	</font><br><br>';     }   ?>


<li>Créer le compte utilisateur (username: "admin" , secret: "admin123" ) avec un accès direct au mode Privilège<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#username admin privilege 15 secret admin123
	</font><br><br>';     }   ?>


<li>Configurer l'accès à la console avec une authentification AAA locale<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#line console 0
R1(config-line)#login local
	</font><br><br>';     }   ?>


<li>Configurer l'accès distant telnet sur les canaux vty 0 et 1 avec une authentification AAA locale<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#line vty 0 1
R1(config-line)#login local
	</font><br><br>';     }   ?>



<li>Depuis la machine "USER" , initiez une communication telnet sur le routeur<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=AAA-1/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>