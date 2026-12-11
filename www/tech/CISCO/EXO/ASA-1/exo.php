<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - CISCO ASA</h3>
<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Sur l'ASA afficher les VLANs<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<img src="/DOCIT/CISCO/EXO/ASA-1/VLAN.png">
</font><br><br>';     }   ?>

<li>Ajouter l'interface Et0/2 de l'ASA dans le VLAN 3 (DMZ)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#int Et0/2<br>
ciscoasa(config-if)#switchport access vlan 3<br>
	</font><br><br>';     }   ?>

<li>Nommer l'interface VLAN 3 par "DMZ", lui affecter le security level 50 puis l'adresser.<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#int vlan 3<br>
ciscoasa(config-if)#no forward interface vlan 1<br>
ciscoasa(config-if)#nameif DMZ<br>
ciscoasa(config-if)#security-level 50<br>
ciscoasa(config-if)#ip address 192.168.20.1 255.255.255.0<br>

	</font><br><br>';     }   ?>

<li>Vérifier dans la configuration si l'interface VLAN 1 a déja une adresse IP, si Oui supprimer puis configurer l'adresse mise sur la Topologie.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#int vlan 1<br>
ciscoasa(config-if)#no ip address<br>
ciscoasa(config-if)#ip address 192.168.10.1 255.255.255.0<br>
	</font><br><br>';     }   ?>


<li>Configurer le serveur DHCP pour le réseau INSIDE. Marge (192.168.10.5 à 192.168.10.36)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#dhcpd address 192.168.10.5-192.168.10.36 inside<br>
ciscoasa(config)#dhcpd enable inside<br>
</font><br><br>';     }   ?>


<li>Adresser l'interface VLAN 2<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#int vlan 2<br>
ciscoasa(config-if)#ip address 40.0.0.1 255.255.255.2<br>

	</font><br><br>';     }   ?>

<li>Configurer comme route par défaut la route menant vers l'ISP.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#route outside 0.0.0.0 0.0.0.0 40.0.0.2
</font><br><br>';     }   ?>


<li>Configurer le PAT pour permettre à l'inside d'accéder à Internet. (Object Network : LAN) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#object network LAN<br>
ciscoasa(config-network-object)#subnet 192.168.10.0 255.255.255.0<br>
ciscoasa(config-network-object)#nat (inside,outside) dynamic interface<br>
	</font><br><br>';     }   ?>

<li>Configurer un ACL pour autoriser l'accès à Internet à l'INSIDE<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

ciscoasa(config)#access-list 101 permit ip any 192.168.10.0 255.255.255.0<br>
ciscoasa(config)#access-group 101 in interface outside<br>


</font><br><br>';     }   ?>

<li>Configurer un NAT Static entre le serveur Web et l' IP publique de l' ASA (Object Network : web) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#object network web<br>
ciscoasa(config-network-object)#host 192.168.20.3<br>
ciscoasa(config-network-object)#nat (DMZ,outside) static 40.0.0.1<br>
</font><br><br>';     }   ?>


<li>Configurer un ACL pour autoriser l'accès au serveur web de la DMZ par les internautes.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ciscoasa(config)#access-list 101 permit ip any host 192.168.20.3<br>
	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=ASA-1/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>