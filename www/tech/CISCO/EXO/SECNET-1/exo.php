<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Simple Secured Network</h3>
<a href ="/DOCIT/CISCO/exo/SECNET-01/xxxxxx.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Renommer les routeurs et switchs suivant les noms portés sur la Topologie<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname LOCAL<br>
Router(config)#hostname ISP<br>
Router(config)#hostname INTERNET<br>

	</font><br><br>';     }   ?>

<li>Faire l'adressage de la Topologie<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LOCAL(config)#int g0/1<br>
LOCAL(config-if)#ip address 192.168.100.254 255.255.255.0<br><br>

LOCAL(config-if)#int g0/0<br>
LOCAL(config-if)#ip address 10.0.0.254 255.255.255.0<br><br>

LOCAL(config-if)#int s0/0/0<br>
LOCAL(config-if)#ip address 41.32.44.1 255.255.255.252<br><br>

ISP(config)#int s0/0/0<br>
ISP(config-if)#ip address 41.32.44.2 255.255.255.252<br><br>

ISP(config)#int s0/0/1<br>
ISP(config-if)#ip address 41.32.44.5 255.255.255.252<br><br>

INTERNET(config)#int s0/0/1<br>
INTERNET(config-if)#ip address 41.32.44.6 255.255.255.252<br><br>

INTERNET(config-if)#int g0/1<br>
INTERNET(config-if)#ip address 41.32.44.13 255.255.255.252<br><br>

INTERNET(config-if)#int g0/0<br>
INTERNET(config-if)#ip address 41.32.44.9 255.255.255.252<br><br>


	</font><br><br>';     }   ?>

<li>Configurer le routage . Sur le routeur "LOCAL" configurer comme routage uniquement la route par défaut<br><br>
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
LOCAL(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br>
ISP(config)#ip route 0.0.0.0 0.0.0.0 s0/0/1<br>
INTERNET(config)#ip route 0.0.0.0 0.0.0.0 s0/0/1<br>
  </font><br><br>';     }   ?>

<li>Sur le serveur DNS ajouter les enrégistrements des 3 serveurs de la DMZ et du serveur GOOGLE.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="EXO/SECNET-1/DNS.png">
	</font><br><br>';     }   ?>


<li>Configurer le NAT pour que les utilisateurs de l'INSIDE aient accès à Internet et que les serveurs de la DMZ soient accessibles depuis Internet par l'internaute.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LOCAL(config)#access-list 10 permit 192.168.100.0 0.0.0.255<br>
LOCAL(config)#ip nat inside source list 10 int s0/0/0 overload<br><br>

LOCAL(config)#int g0/1<br>
LOCAL(config-if)#ip nat inside<br><br>

LOCAL(config)#int s0/0/0<br>
LOCAL(config-if)#ip nat outside<br><br>


LOCAL(config)#ip nat inside source static tcp 10.0.0.7 80 41.32.44.1 80<br>
LOCAL(config)#ip nat inside source static tcp 10.0.0.7 443 41.32.44.1 443<br>
LOCAL(config)#ip nat inside source static udp 10.0.0.9 53 41.32.44.1 53<br>
LOCAL(config)#ip nat inside source static tcp 10.0.0.10 25 41.32.44.1 25<br>
LOCAL(config)#ip nat inside source static tcp 10.0.0.10 110 41.32.44.1 110<br>
LOCAL(config)#ip nat inside source static tcp 10.0.0.10 143 41.32.44.1 143<br><br>

LOCAL(config)#int g0/0<br>
LOCAL(config-if)#ip nat inside<br><br>

	</font><br><br>';     }   ?>


<li>Configurer une ACL pour que seuls les services web, mail et dns soient accessibles dans la DMZ<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

LOCAL(config)#access-list 101 permit tcp any host 10.0.0.7 eq 80<br>
LOCAL(config)#access-list 101 permit tcp any host 10.0.0.7 eq 443<br>
LOCAL(config)#access-list 101 permit tcp any host 10.0.0.10 eq 25<br>
LOCAL(config)#access-list 101 permit tcp any host 10.0.0.10 eq 110<br>
LOCAL(config)#access-list 101 permit tcp any host 10.0.0.10 eq 143<br>
LOCAL(config)#access-list 101 permit udp any host 10.0.0.9 eq 53<br><br>

LOCAL(config)#int g0/0<br>
LOCAL(config-if)#ip access-group 101 out<br>

	</font><br><br>';     }   ?>

<li>Configurer une ACL pour que l'INSIDE ait accès à la DMZ mais pas l'inverse. <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis la machine "INTERNAUTE", accéder à la page Web Google et celle de la DMZ via le nom de domaine<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis la machine "USER-1", accéder à la page Web Google et celle de la DMZ via le nom de domaine<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Tester l'envoi et la réception d'e-mails entre différents utilisateurs.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=SECNET-1/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>