<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: Port Security</h3>

<a href="/courses/ccna/exo/07/port-security-01/TOPO-PORT-SECURITY-01.rar">Topologie</a><br><br>
Password: lab

<ol>
<li>Configurer le port security sur les interfaces du Switch LAB-SW<br>
f0/1 shutdown<br>
f0/2 restrict<br>
f0/3 protect<br>

max: 3<br>
sticky<br>
f0/4 shutdown max: 3 (ajouter statiquement les adresses MAC de PC1, PC2 et PC3)<br>
f0/5 shutdown max=2 (ajouter statiquement les adresses MAC de PC2 et PC4)<br>

PC5: 192.168.1.2
PC1, PC2, PC3, PC4 : 192.168.1.1

Brancher PC5 sur f0/24

<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<hr>
LAB-SW(config)#int f0/1<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address sticky <br>
LAB-SW(config-if)#switchport port-security violation shutdown <br><br>



LAB-SW(config-if)#int f0/2<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address sticky <br>
LAB-SW(config-if)#switchport port-security violation restrict<br><br>



LAB-SW(config-if)#int f0/3<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address sticky <br>
LAB-SW(config-if)#switchport port-security violation protect<br><br>


LAB-SW(config-if)#int f0/4<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address 0030.F287.AAE0<br>
LAB-SW(config-if)#switchport port-security mac-address 00D0.BAE2.0D89<br>
LAB-SW(config-if)#switchport port-security mac-address 00D0.BC88.9739<br>
LAB-SW(config-if)#switchport port-security violation shutdown<br>


</font><br><br>';     }   ?>


<li>Afficher la configuration du port-security
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	<img src="/courses/ccna/exo/07/port-security-01/show-01.jpg">
	</font><br><br>';     }   ?>




<li>Connectez à tour de rôle PC1 à 4 sur chacune des interfaces f01-04 pour tester les violations

<li>Réactiver l'interface f0/1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	LAB-SW(config)#int f0/1<br>
LAB-SW(config-if)#shutdown<br><br>

%LINK-5-CHANGED: Interface FastEthernet0/1, changed state to administratively down<br>
LAB-SW(config-if)#no shut<br><br>

LAB-SW(config-if)#<br>
%LINK-5-CHANGED: Interface FastEthernet0/1, changed state to up<br><br>

%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/1, changed state to up<br><br>

LAB-SW(config-if)#<br>


	</font><br><br>';     }   ?>
</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=07/port-security-01/exo&mode=on">+ </a>Correction<BR>
