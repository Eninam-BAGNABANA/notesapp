<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercice  : Routage Inter VLAN</h3>


<img src="/courses/ccna/exo/08/inter-vlans-routing-01/topo.jpg"><br>


<table BORDER COLS=1>
<tr><td><font color="red">Cablage Switch</font></td>
	<td><font color="red">Adressage</font><br></td>
	<td><font color="red">VLANs</font><br></td>
	<td><font color="red">Gateways</font><br></td>
</tr>
<tr>
<td valign="top">
Router F0/10<br>
A  F0/2<br>
B  F0/3<br>
C  F0/5<br>
D  F0/6<br>
E  F0/8<br>
F  F0/9<br><br></td>

<td valign="top">

Router 192.168.1.1 <br>
A 192.168.20.2 <br>
B 192.168.20.3 <br>
C 192.168.30.2 <br>
D 192.168.30.3 <br>
E 192.168.40.2 <br>
F 192.168.40.3 <br><br></td>


<td valign="top">
VLAN 20 (F0/1, F0/2, F0/3)<br>
VLAN 30 (F0/4, F0/5, F0/6)<br>
VLAN 40 (F0/7, F0/8, F0/9)<br><br></td>

<td valign="top">
VLAN 20 192.168.20.1<br>
VLAN 30 192.168.30.1<br>
VLAN 40 192.168.40.1<br><br></td>
</tr></table>




<hr><h4>Questions</h4>
<ol>
<li>Realiser la topologie en respectant les normes de cablage definies ci-dessus et Adresser les PCs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<li>Configurer les differents VLANs et Ajouter les differentes interfaces dans leurs VLANs respectifs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<br>
Switch(config)#int range f0/1-3<br>
Switch(config-if-range)#switchport access vlan 20<br><br>

Switch(config-if-range)#int range f0/4-6<br>
Switch(config-if-range)#switchport access vlan 30<br><br>

Switch(config-if-range)#int range f0/7-9<br>
Switch(config-if-range)#switchport access vlan 40<br>

	</font><br><br>';     }   ?>


<li>Tester le ping entre A et B puis entre C et D
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester le ping entre A et C et expliquez Pourquoi ca ne passe passe pas ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



	
<li>Modifier la topologie et Configurer le réseau de telle sorte que les 3 vlans puissent communiquer.<br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Simplifier l’architecture de votre réseau en utilisant les avantages du DTP<br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<font color="black">Configuation du trunk sur le switch</font><br>
Switch(config)#int f0/10<br>
Switch(config-if)#switchport mode trunk<br><br>


<font color="black">Configuation du trunk sur le Routeur</font><br>
Router(config)#int f0/0<br>
Router(config-if)#no shut<br><br>

<font color="black">Création et configuration des sous-interfaces sur le routeur</font><br>
Router(config-if)#int f0/0.20<br>
Router(config-subif)#encapsulation dot1q 20<br>
Router(config-subif)#ip address 192.168.20.1 255.255.255.0<br><br>

Router(config-subif)#int f0/0.30<br>
Router(config-subif)#encapsulation dot1q 30<br>
Router(config-subif)#ip address 192.168.30.1 255.255.255.0<br><br>

Router(config-subif)#int f0/0.40<br>
Router(config-subif)#encapsulation dot1q 40<br>
Router(config-subif)#ip address 192.168.40.1 255.255.255.0<br>


	</font><br><br>';     }   ?>
</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=08/inter-vlans-routing-01/exo&mode=on">+ </a>Correction<BR>
