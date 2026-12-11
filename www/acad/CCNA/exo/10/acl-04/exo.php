<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE: ACL 04</h3>

<a href="/courses/ccna/exo/10/acl-04/ACL-04-Topo.rar"><button id="morebutton">Télécharger la Topologie</button></a><br><br>

<ol>
<li>Faire l'adressage de la topologie
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    A 192.168.1.1<br>
    B 192.168.1.2<br>
    C 192.168.2.1<br>
    D 192.168.2.2<br>
    E 192.168.3.1<br>
    F 192.168.3.2<br>
    SERVER 40.16.0.1<br><br>
    
R1(config)#int f0/0<br>
R1(config-if)#ip address 192.168.1.254 255.255.255.0<br>
R1(config-if)#int s0/0/0<br>
R1(config-if)#ip address 10.0.0.1 255.255.255.252<br><br>

R2(config)#int f0/1<br>
R2(config-if)#ip address 40.16.0.254 255.255.0.0<br>
R2(config-if)#int f0/0<br>
R2(config-if)#ip address 192.168.2.254 255.255.255.0<br>
R2(config-if)#int s0/0/0<br>
R2(config-if)#ip address 10.0.0.2 255.255.255.252<br>
R2(config-if)#int s0/0/1<br>
R2(config-if)#ip address 10.0.0.5 255.255.255.252<br><br>

R3(config)#int f0/0<br>
R3(config-if)#ip address 192.168.3.254 255.255.255.0<br>
R3(config-if)#int s0/0/0<br>
R3(config-if)#ip address 10.0.0.6 255.255.255.252<br>



	</font><br><br>';     }   ?>
<li>Configurer sur le serveur les services HTTP, MAIL, DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage statique pour que tous les hôtes communiquent entre eux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br> 
R3(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br> 
R2(config)#ip route 192.168.1.0 255.255.255.0 s0/0/0<br> 
R2(config)#ip route 192.168.3.0 255.255.255.0 s0/0/1<br> 

	</font><br><br>';     }   ?>
<li>Ajouter les adresses des hôtes A,B,C,D,E sur le serveur DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester la communication entre machines se basant sur les noms au lieu des adresses IP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Empêcher le réseau 192.168.2.0 de faire usage du service DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R2(config)#access-list 100 deny udp 192.168.2.0 0.0.0.255 any eq 53<br>
R2(config)#access-list 100 permit ip any any<br>
R2(config)#int f0/0<br>
R2(config-if)#ip access-group 100 in<br>

	</font><br><br>';     }   ?>
<li>A ne doit accéder qu'au service web du serveur. Configurer R1 à cet effet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#access-list 100 permit tcp host 192.168.1.1 host 40.16.0.1 eq 80<br>
R1(config)#access-list 100 permit udp host 192.168.1.1 host 40.16.0.1 eq 53<br>
R1(config)#access-list 100 deny ip host 192.168.1.1 any<br>
R1(config)#access-list 100 permit ip any any<br>
R1(config)#int f0/0<br>
R1(config-if)#ip access-group 100 in<br>

	</font><br><br>';     }   ?>
<li>En faisant usage d'une ACL Nommée empêcher le réseau 192.168.3.0 de communiquer avec le serveur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R3(config)#ip access-list standard LISTE-1<br>
R3(config-std-nacl)#deny host 40.16.0.1<br>
R3(config-std-nacl)#permit any<br>
R3(config-std-nacl)#int f0/0<br>
R3(config-if)#ip access-group LISTE-1 out<br>


	</font><br><br>';     }   ?>
<li>En faisant usage d'une ACL Nommée empêcher B d'utiliser le service DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ip access-list extended LISTE-2<br>
R1(config-ext-nacl)#deny udp host 192.168.1.2 any eq 53<br>
R1(config-ext-nacl)#permit ip any any<br>
R1(config-ext-nacl)#int f0/0<br>
R1(config-if)#ip access-group LISTE-2 in<br>

	</font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=10/acl-04/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>