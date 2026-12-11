<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Route Redistribution between EIGRP and OSPF</h3>
<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Renommer les routeurs selon les noms qu'ils portent sur la topologie. <br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname R-2<br>
Router(config)#hostname R-3<br>
Router(config)#hostname R-1<br>
Router(config)#hostname R-200<br>
Router(config)#hostname R-300<br>
Router(config)#hostname R-100<br>
Router(config)#hostname CENTRAL<br>
	</font><br><br>';     }   ?>


<li>Faire l'adressage du réseau.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-2(config-if)#int g0/1<br>
R-2(config-if)#ip address 10.0.0.1 255.255.255.252<br><br>

R-2(config-if)#int g0/0<br>
R-2(config-if)#ip address 10.0.0.9 255.255.255.252<br><br>

R-3(config)#int g0/0<br>
R-3(config-if)#ip address 10.0.0.6 255.255.255.252<br><br>

R-3(config-if)#int g0/1<br>
R-3(config-if)#ip address 10.0.0.13 255.255.255.252<br><br>


R-1(config)#int g0/0<br>
R-1(config-if)#ip address 10.0.0.10 255.255.255.252<br><br>

R-1(config-if)#int g0/1<br>
R-1(config-if)#ip address 10.0.0.14 255.255.255.252<br><br>

R-1(config-if)#int s0/0/0<br>
R-1(config-if)#ip address 40.40.40.2 255.255.255.252<br><br>

R-200(config)#int g0/1<br>
R-200(config-if)#ip address 192.168.10.5 255.255.255.252<br><br>

R-200(config-if)#int g0/0<br>
R-200(config-if)#ip address 192.168.10.2 255.255.255.252<br><br>


R-300(config)#int g0/0<br>
R-300(config-if)#ip address 192.168.20.5 255.255.255.252<br><br>

R-300(config-if)#int g0/1<br>
R-300(config-if)#ip address 192.168.20.2 255.255.255.252<br><br>

R-100(config)#int g0/0<br>
R-100(config-if)#ip address 192.168.10.1 255.255.255.252<br><br>

R-100(config-if)#int g0/1<br>
R-100(config-if)#ip address 192.168.20.1 255.255.255.252<br><br>

R-100(config-if)#int s0/0/1<br>
R-100(config-if)#ip address 50.50.50.2 255.255.255.252<br><br>

CENTRAL(config)#int s0/0/0<br>
CENTRAL(config-if)#ip address 40.40.40.1 255.255.255.252<br><br>

CENTRAL(config-if)#int s0/0/1<br>
CENTRAL(config-if)#ip address 50.50.50.1 255.255.255.252<br><br>



	</font><br><br>';     }   ?>
<li>Configurer le routage OSPF dans le réseau OSPF<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R-2(config)#router ospf 1<br>
R-2(config-router)#network 10.0.0.0 0.0.0.3 area 0<br>
R-2(config-router)#network 10.0.0.8 0.0.0.3 area 0<br><br>

R-3(config)#router ospf 1<br>
R-3(config-router)#network 10.0.0.4 0.0.0.3 area 0<br>
R-3(config-router)#network 10.0.0.12 0.0.0.3 area 0<br><br>


R-1(config)#router ospf 1<br>
R-1(config-router)#network 10.0.0.8 0.0.0.3 area 0<br>
R-1(config-router)#network 10.0.0.12 0.0.0.3 area 0<br>
R-1(config-router)#network 40.40.40.0 0.0.0.3 area 0<br><br>

CENTRAL(config-if)#router ospf 1<br>
CENTRAL(config-router)#network 40.40.40.0 255.255.255.252 area 0<br><br>

	</font><br><br>';     }   ?>
<li>Configurer le routage EIGRP dans le réseau EIGRP (Méthode avec le Wildcard Mask)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R-200(config)#router eigrp 1<br>
R-200(config-router)#network 192.168.10.4 0.0.0.3<br>
R-200(config-router)#network 192.168.10.0 0.0.0.3<br><br>


R-300(config)#router eigrp 1<br>
R-300(config-router)#network 192.168.20.0 0.0.0.3<br>
R-300(config-router)#network 192.168.20.4 0.0.0.3<br><br>


R-100(config)#router eigrp 1<br>
R-100(config-router)#network 192.168.10.0 0.0.0.3<br>
R-100(config-router)#network 192.168.20.0 0.0.0.3<br>
R-100(config-router)#network 50.50.50.0 0.0.0.3<br><br>


CENTRAL(config)#router eigrp 1<br>
CENTRAL(config-router)#network 50.50.50.0 255.255.255.252 <br><br>

	</font><br><br>';     }   ?>

<li>Redistribuer les routes OSPF dans EIGRP<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

CENTRAL(config)#router eigrp 1<br>
CENTRAL(config-router)#redistribute ospf 1 metric 1000 100 255 1 1500<br><br>

</font><br><br>';     }   ?>


<li>Vérifier sur R-100<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/DOCIT/CISCO/EXO/EIGRP-1/OSPF-IN-EIGRP.png">
	</font><br><br>';     }   ?>


<li>Redistribuer les routes EIGRP dans OSPF<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
CENTRAL(config)#router ospf 1<br>
CENTRAL(config-router)#redistribute eigrp 1 metric 1 subnets <br><br>

</font><br><br>';     }   ?>

<li>Vérifier sur R-1<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/DOCIT/CISCO/EXO/EIGRP-1/EIGRP-IN-OSPF.png">
	</font><br><br>';     }   ?>




</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=EIGRP-1/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>