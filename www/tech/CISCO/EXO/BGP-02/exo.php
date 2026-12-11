<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - BGP Route Aggregation</h3>
<a href ="/DOCIT/CISCO/exo/BGP-02/Exercise - BGP Route Aggregation.pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Renommner les routeurs par les noms portés sur la topologie puis Faire l'adressage<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname RA
RA(config)#int s0/0/0
RA(config-if)#ip address 10.0.0.1 255.255.255.252

RA(config-if)#int f0/0
RA(config-if)#ip address 172.16.128.254 255.255.255.0

RA(config-if)#int f0/1
RA(config-if)#ip address 172.16.17.254 255.255.255.0


RA(config)#int Ethernet0/1/0
RA(config-if)#ip address 172.16.200.254 255.255.255.0


Router(config)#hostname RB
RB(config)#int s0/0/0
RB(config-if)#ip address 10.0.0.2 255.255.255.252


RB(config-if)#int s0/0/1
RB(config-if)#ip address 10.0.0.5 255.255.255.252


Router(config)#hostname RC
RC(config-if)#int s0/0/1
RC(config-if)#ip address 10.0.0.6 255.255.255.252


RC(config-if)#int f0/0
RC(config-if)#ip address 145.16.128.254 255.255.255.0


RC(config-if)#int f0/1
RC(config-if)#ip address 145.16.17.254 255.255.255.0

RC(config)#int Ethernet0/1/0
RC(config-if)#ip address 145.16.200.254 255.255.255.0

	</font><br><br>';     }   ?>

<li>La communication inter-réseaux sera assurée par un routage BGP [AS (RA=100, RB=200, RC=300) ]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Configurer le BGP sur RA avec une seule route aggrégée<br><br>
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
RA(config)#router bgp 100
RA(config-router)#neighbor 10.0.0.2 remote-as 200
RA(config-router)#network 172.16.0.0 mask 255.255.0.0

  </font><br><br>';     }   ?>


<li>Configurer le BGP sur RB en ajoutant les 2 Réseaux voisins<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
RB(config)#router bgp 200
RB(config-router)#neighbor 10.0.0.1 remote-as 100
RB(config-router)#network 10.0.0.0 mask 255.255.255.252
RB(config-router)#network 10.0.0.4 mask 255.255.255.252

	</font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=BGP-02/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>