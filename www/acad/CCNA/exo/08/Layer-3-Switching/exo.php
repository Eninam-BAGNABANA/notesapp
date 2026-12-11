<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice: Layer 3 Switching</h3>

<a href ="/courses/ccna/exo/08/layer-3-switching/IPNET Exercise - Layer 3 Switching.pka"><button id="morebutton">TOPOLOGIE IPNET</button> </a> <BR><BR>



<img src="/courses/ccna/exo/08/layer-3-switching/topo.jpg"><br>

DNS  192.168.3.3

<table><tr>
<td>
Vlan 1<br>
Gateway 192.168.1.1<br>
A 192.168.1.2 f0/1<br>
B 192.168.1.3 f0/2<br>
</td>

<td>
Vlan 2<br>
Gateway 192.168.2.1<br>
C 192.168.2.2 f0/3<br>
D 192.168.2.3 f0/4<br>
</td>
<td>
Vlan 3<br>
Gateway 192.168.3.1<br>
E 192.168.3.2 f0/5<br>
Server 192.168.3.3 f0/6<br>
</td></tr></table><br>


<ol>
<li>Réaliser la Topologie ci-dessus
<li>Configurer la topologie en tenant compte des paramètres décrits plus haut
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Switch(config)#int range f0/3-4<br>
Switch(config-if-range)#switchport access vlan 2<br>
Switch(config-if-range)#int range f0/5-6<br>
Switch(config-if-range)#switchport access vlan 3<br><br>

</font><br><br>';     }   ?>

<li>Ajouter les 6 machines de la topologie sur le Serveur DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Adresser les interfaces VLAN qui vont servir de Gateway
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Switch(config)#int vlan 1<br>
Switch(config-if)#ip address 192.168.1.1 255.255.255.0<br>
Switch(config-if)#no shut<br>
Switch(config-if)#int vlan 2<br>
Switch(config-if)#ip address 192.168.2.1 255.255.255.0<br>
Switch(config-if)#no shut<br>
Switch(config-if)#int vlan 3<br>
Switch(config-if)#ip address 192.168.3.1 255.255.255.0<br>
Switch(config-if)#no shut<br>

</font><br><br>';     }   ?>

<li>Tester la communication entre les machines A et B puis entre A et Server
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Configurer le routage pour assurer la communication entre les 3 VLAN

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Switch(config)#ip routing<br>
	</font><br><br>';     }   ?>

</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=08/layer-3-switching/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>
