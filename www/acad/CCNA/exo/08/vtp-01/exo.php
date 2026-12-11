<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercise: VTP Configuration</h3>

<a href ="/courses/ccna/exo/08/vtp-01/TOPO-VTP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

■ Password: lab<br>
■ VTP Domain: CISCO<br>


<ol>
<li>Mettez en trunk toutes les liaisons de la topologie (Indispensable pour la configuration du VTP)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"><br>

LAB-SW1(config)#int f0/1<br>
LAB-SW1(config-if)#switchport mode trunk<br><br>


LAB-SW1(config-if)#int f0/2<br>
LAB-SW1(config-if)#switchport mode trunk<br>



	</font><br><br>';     }   ?>
<li>Configurer S1 en VTP mode server et S3 en VTP mode transparent
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

LAB-SW1(config)#vtp mode server<br>
Device mode already VTP SERVER.<br>
LAB-SW1(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br>
LAB-SW1(config)#<br><br>


LAB-SW3(config)#vtp mode transparent<br>
Setting device to VTP TRANSPARENT mode.<br>
LAB-SW3(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

Par défaut le switch est en mode server. ca se remarque lors de la configuration de S1

	</font><br><br>';     }   ?>
<li>Configurer S2, S4, S5 en VTP mode client
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">



LAB-SW4(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
LAB-SW4(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>


LAB-SW2(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
LAB-SW2(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>


LAB-SW5(config)#vtp mode client <br>
Setting device to VTP CLIENT mode.<br>
LAB-SW5(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

	</font><br><br>';     }   ?>


<li>Créer le VLAN 10 sur les Switchs S2, S3, S4, S5. Quelle Observation faites vous?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur S1 , Créez les VLANs (vlan 2 INGENIEURS, vlan 3 TECHNICIENS, vlan 4 COMMERCIAUX, vlan 5 ETUDIANTS)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"><br>

LAB-SW1(config)#vlan 2<br>
LAB-SW1(config-vlan)#name INGENIEURS<br>
LAB-SW1(config-vlan)#vlan 3<br>
LAB-SW1(config-vlan)#name TECHNICIENS<br>
LAB-SW1(config-vlan)#vlan 4 <br>
LAB-SW1(config-vlan)#name COMMERCIAUX<br>
LAB-SW1(config-vlan)#vlan 5<br>
LAB-SW1(config-vlan)#name ETUDIANTS<br>



	</font><br><br>';     }   ?>
<li>Taper la commande "show vlan" sur sur les Switchs S2, S3, S4, S5. Quelle Observation faites vous?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>




<hr><hr>
<a target="_blank" href ="index.php?exo=08/vtp-01/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>