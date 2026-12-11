<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Security 1</h3>
<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

<table border cols=1>
  <tr style="background-color:lightgrey;"> <th> Device </th> <th>Interfaces  </th><th> IP </th> <th> Description </th></tr>
  <tr> <td>SERVEUR  </td><td>  </td> <td> 192.168.200.200 </td></tr>
  <tr> <td rowspan="3">R-SIEGE  </td> <td>fa0/1  </td><td>192.168.200.254  </td><td>  </td></tr>
  <tr> <td>fa0/0  </td> <td> 192.168.100.254 </td><td>  </td></tr>
  <tr> <td>s0/0/0  </td> <td> 10.0.0.1 </td><td>LIEN VERS ISP  </td></tr>
  <tr> <td>ADMIN  </td> <td>  </td><td> 192.168.100.100 </td></tr>
  <tr> <td rowspan="2">ISP  </td> <td>s0/0/0  </td><td>10.0.0.2  </td><td>LIEN VERS SIEGE</td></tr>
  <tr> <td>s0/0/1  </td> <td> 10.0.0.5 </td><td>LIEN VERS AGENCE  </td></tr>
  <tr> <td rowspan="2">R-AGENCE </td> <td>s0/0/1  </td><td>10.0.0.6  </td><td>LIEN VERS ISP  </td></tr>
  <tr> <td>f0/0  </td> <td>192.168.150.254  </td><td>  </td></tr>
  <tr> <td>TECH  </td> <td>  </td><td>192.168.150.150  </td><td>  </td></tr>
  <tr> <td>  </td> <td>  </td><td>  </td><td>  </td></tr>
</table>




<ol>
<li>Renommer les routeurs et switchs selon les noms qu'ils portent sur la Topologie<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname R-SIEGE<br>
Router(config)#hostname ISP<br>
Router(config)#hostname R-AGENCE

	</font><br><br>';     }   ?>

<li>Faire l'adressage de la Topologie en respectant les données du Tableau d'adressage<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-SIEGE(config-if)#int f0/0<br>
R-SIEGE(config-if)#ip address 192.168.100.254 255.255.255.0<br><br>

R-SIEGE(config)#int f0/1<br>
R-SIEGE(config-if)#ip address 192.168.200.254 255.255.255.0<br><br>

R-SIEGE(config)#int s0/0/0<br>
R-SIEGE(config-if)#ip address 10.0.0.1 255.255.255.252<br>
R-SIEGE(config-if)#description LIEN VERS ISP<br><br>


ISP(config)#int s0/0/0<br>
ISP(config-if)#ip address 10.0.0.2 255.255.255.252<br>
ISP(config-if)#description LIEN VERS SIEGE<br><br>

ISP(config)#int s0/0/1<br>
ISP(config-if)#ip address 10.0.0.5 255.255.255.252<br>
ISP(config-if)#description LIEN VERS AGENCE<br><br>


R-AGENCE(config)#int s0/0/1<br>
R-AGENCE(config-if)#ip address 10.0.0.6 255.255.255.252<br>
R-AGENCE(config-if)#description LIEN VERS ISP<br><br>

R-AGENCE(config)#int s0/0/1<br>
R-AGENCE(config-if)#ip address 10.0.0.6 255.255.255.252<br>
R-AGENCE(config-if)#description LIEN VERS ISP<br><br>


R-AGENCE(config)#int f0/0<br>
R-AGENCE(config-if)#ip address 192.168.150.254 255.255.255.0<br>


	</font><br><br>';     }   ?>
<li>Sur Chacun des 3 routeurs sécuriser l'accès au mode Privilège par le mot secret "lab" puis crypter tous les mots de passe.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-SIEGE(config)#enable secret lab<br>
R-SIEGE(config)#service password-encryption<br><br>

ISP(config)#enable secret lab<br>
ISP(config)#service password-encryption<br><br>

R-AGENCE(config)#enable secret lab<br>
R-AGENCE(config)#service password-encryption<br><br>

	</font><br><br>';     }   ?>
<li>Configurer le routage EIGRP pour que tous les équipements de la Topologie communiquent (AS Number 100 , Utiliser la configuration avec le Wildcard mask) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">


R-SIEGE(config)#router eigrp 100<br>
R-SIEGE(config-router)#network 192.168.100.0 0.0.0.255<br>
R-SIEGE(config-router)#network 192.168.200.0 0.0.0.255<br>
R-SIEGE(config-router)#network 10.0.0.0 0.0.0.3<br><br>

ISP(config)#router eigrp 100<br>
ISP(config-router)#network 10.0.0.0 0.0.0.3<br>
ISP(config-router)#network 10.0.0.4 0.0.0.3<br><br>

R-AGENCE(config)#router eigrp 100<br>
R-AGENCE(config-router)#network 192.168.150.0 0.0.0.255<br>
R-AGENCE(config-router)#network 10.0.0.4 0.0.0.3<br>



	</font><br><br>';     }   ?>

<li>Sur R-AGENCE créer le compte utilisateur local (username= edem, password=edempass) avec un accès direct au mode privilège<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-AGENCE(config)#username edem privilege 15 secret edempass
	</font><br><br>';     }   ?>




<li>Configuer l'accès distant ssh sur R-AGENCE (domain=cisco.com, version 2, vty=0-3, rsa 1024 bits, login with local user account)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-AGENCE(config)#ip domain-name cisco.com<br>
R-AGENCE(config)#crypto key generate rsa<br>
R-AGENCE(config)#ip ssh version 2<br><br>

R-AGENCE(config)#line vty 0 3<br>
R-AGENCE(config-line)#transport input ssh<br>
R-AGENCE(config-line)#login local<br>



	</font><br><br>';     }   ?>


<li>Toujours dans la configuration ssh bloquer l'accès suite  à 4 tentatives infructeuses puis configurer l'autorisation de réessai après 2 minutes<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-AGENCE(config)#ip ssh authentication-retries 4<br>
R-AGENCE(config)#ip ssh time-out 120<br>
	</font><br><br>';     }   ?>


<li>Depuis le laptop ADMIN initier une connexion ssh sur R-AGENCE<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">


	</font><br><br>';     }   ?>

<li>Configurer sur R-SIEGE l'accès console et telnet (vty:0-3) via le serveur Radius que vous aller configurer sur SERVEUR (radius client key:adminpass) (Radius user: edem ; password: edempass)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-SIEGE(config)#aaa new-model<br>
R-SIEGE(config)#aaa authentication login default group radius local<br>
R-SIEGE(config)#radius-server host 192.168.200.200<br>
R-SIEGE(config)#radius-server key adminpass<br>
R-SIEGE(config)#line console 0<br>
R-SIEGE(config-line)#login authentication default<br>
R-SIEGE(config-line)#line vty 0 3<br>
R-SIEGE(config-line)#transport input telnet<br>
R-SIEGE(config-line)#login authentication default<br>


</font><br><br>';     }   ?>

<li>Depuis ADMIN Initer une connexion telnet sur R-SIEGE<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<a target="_blank" href ="index.php?exo=SEC-1/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>