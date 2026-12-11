<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - RIP Next Generation</h3>
<a href ="/DOCIT/CISCO/exo/RIPng/TOPO-RIPng.pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Renommer les routeurs puis Faire l'adressage de la Topologie<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname RA<br>
RA(config)#ipv6 unicast-routing <br><br>

RA(config)#int f0/0<br>
RA(config-if)#ipv6 address 2001:DB8:0:1::/64 eui-64<br><br>

RA(config-if)#int s0/0/0<br>
RA(config-if)#ipv6 address 2001:DB8:0:7::/64 eui-64<br><br>

Router(config)#hostname RB<br>
RB(config)#ipv6 unicast-routing<br><br>

RB(config)#int f0/0<br>
RB(config-if)#ipv6 address 2001:DB8:0:2::/64 eui-64<br><br>

RB(config-if)#int s0/0/1<br>
RB(config-if)#ipv6 address 2001:DB8:0:8::/64 eui-64<br><br>

Router(config)#hostname CENTRAL<br>
CENTRAL(config)#ipv6 unicast-routing <br><br>

CENTRAL(config)#int s0/0/0<br>
CENTRAL(config-if)#ipv6 address 2001:DB8:0:7::/64 eui-64<br><br>

CENTRAL(config-if)#int s0/0/1<br>
CENTRAL(config-if)#ipv6 address 2001:DB8:0:8::/64 eui-64<br><br>

	</font><br><br>';     }   ?>


<li>Configurer le routage RIPng pour que PCA et PCB communiquent (rip tag = MYRIP)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
RA(config)#ipv6 router rip MYRIP<br><br>

RA(config-rtr)#int f0/0<br>
RA(config-if)#ipv6 rip MYRIP enable<br><br>

RA(config-if)#int s0/0/0<br>
RA(config-if)#ipv6 rip MYRIP enable<br><br>

CENTRAL(config)#ipv6 router rip MYRIP<br><br>

CENTRAL(config-rtr)#int s0/0/0<br>
CENTRAL(config-if)#ipv6 rip MYRIP enable<br><br>

CENTRAL(config-if)#int s0/0/1<br>
CENTRAL(config-if)#ipv6 rip MYRIP enable<br><br>

RB(config)#ipv6 router rip MYRIP<br><br>

RB(config-rtr)#int s0/0/1<br>
RB(config-if)#ipv6 rip MYRIP enable<br><br>

RB(config-if)#int f0/0<br>
RB(config-if)#ipv6 rip MYRIP enable<br><br>


	</font><br><br>';     }   ?>

<li>Ping and tracert PCB from PCA<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/DOCIT/CISCO/EXO/RIPng/Ping.png"><br><br>
<img src="/DOCIT/CISCO/EXO/RIPng/Tracert.png">
	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=RIPng/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>