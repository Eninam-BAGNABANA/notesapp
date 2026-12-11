<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: VLANs</h3>

<img src="/courses/ccna/exo/vlan-01/topo.jpg"><br><br>
A: 192.168.1.1<br>
B: 192.168.2.1<br>
C: 192.168.1.2<br>
D: 192.168.2.2<br><br>


<ol>

<li>Depuis A ping B, C et D<br>
<li>Afficher la configuration VLAN<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW#sh vlan<br>
</font><br><br>';     }   ?>

<li>Création de vlans<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW(config)#vlan 10<br>
LAB-SW(config-vlan)#name INGENIEURS<br>
LAB-SW(config-vlan)#vlan 20<br>
LAB-SW(config-vlan)#name TECHNICIENS<br>



LAB-SW#sh vlan<br>
</font><br><br>';     }   ?>

<li>Ajout des interfaces dans leurs VLANs<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW(config)#int range f0/1 - 2<br>
LAB-SW(config-if-range)#switchport access vlan 10<br>
LAB-SW(config-if-range)#int range f0/3-4<br>
LAB-SW(config-if-range)#switchport access vlan 20<br><br>

LAB-SW#sh vlan<br>
</font><br><br>';     }   ?>

<li>Création d'un vlan en y ajoutant des interfaces<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW(config-if-range)#switchport access vlan 50<br>
% Access VLAN does not exist. Creating vlan 50<br>
</font><br><br>';     }   ?>

<li>Delete VLAN<br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW(config)#vlan 2<br>
LAB-SW(config-vlan)#exit<br>
LAB-SW(config)#no vlan 2<br>
	</font><br><br>';     }   ?>




<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>

<a target="_blank" href ="index.php?exo=vlan-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>