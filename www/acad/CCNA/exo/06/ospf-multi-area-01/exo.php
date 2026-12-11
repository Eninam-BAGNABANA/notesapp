<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01 - MULTI AREA OSPF</h3>

<h4>PART I </h4>
<ol>
<li>Telecharger la topologie suivante: <a href="/courses/ccna/exo/06/ospf-multi-area-01/topo1.rar">Download</a>
<li>Configurer le routage OSPF area 0
</ol>

<h4>PART II </h4>
<ol>
<li>Telecharger la topologie suivante: <a href="/courses/ccna/exo/06/ospf-multi-area-01/topo2.rar">Download</a>
<li>Configurer le routage OSPF Multi area en tenant compte des areas définies sur la topologie
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R0<br><br>

router ospf 1<br>
 network 10.0.0.0 0.0.0.3 area 0<br>
 network 10.0.0.4 0.0.0.3 area 0<br>
 network 10.0.0.8 0.0.0.3 area 0<br><br>

R1<br><br>

router ospf 1<br>
 network 10.0.0.0 0.0.0.3 area 0<br>
 network 10.0.0.12 0.0.0.3 area 1<br>
 network 10.0.0.16 0.0.0.3 area 1<br><br>

R11<br><br>
router ospf 1<br>
network 10.0.0.12 0.0.0.3 area 1<br>
network 192.168.11.0 0.0.0.255 area 1<br>


</font><br><br>';     }   ?>



<li>Afficher la table de routage OSPF sur R0
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R0#sh ip ospf route
	</font><br><br>';     }   ?>
<li>Afficher la table de routage OSPF sur R11
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R11#sh ip route ospf
	</font><br><br>';     }   ?>
<li>Afficher les BR sur R0
	<?php   if ($mode=="on") { echo'<br><font color="blue">
     R0#sh ip ospf border-routers <br>
     OSPF Process 1 internal Routing Table<br><br>

     Codes: i - Intra-area route, I - Inter-area route<br><br>

     i 10.0.0.17 [64] via 10.0.0.2, Serial0/0/0, ABR, Area 0, SPF 64<br>
     i 10.0.0.25 [64] via 10.0.0.6, Serial0/0/1, ABR, Area 0, SPF 64<br>
     i 10.0.0.33 [64] via 10.0.0.10, Serial0/1/0, ABR, Area 0, SPF 64<br>

	</font><br><br>';     }   ?>
<li>Afficher les BR sur R1
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1#sh ip ospf border-routers <br> 
OSPF Process 1 internal Routing Table<br> <br> 

Codes: i - Intra-area route, I - Inter-area route<br> <br> 

i 10.0.0.25 [128] via 10.0.0.1, Serial0/0/0, ABR, Area 0, SPF 128<br> 
i 10.0.0.33 [128] via 10.0.0.1, Serial0/0/0, ABR, Area 0, SPF 128<br> 


</font><br><br>';     }   ?>

<li>Afficher les BR sur R11
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R11#sh ip ospf border-routers <br>
OSPF Process 1 internal Routing Table<br><br>

Codes: i - Intra-area route, I - Inter-area route<br><br>

i 10.0.0.17 [1] via 10.0.0.13, FastEthernet0/0, ABR, Area 1, SPF 1<br>


</font><br><br>';     }   ?>


</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=06/ospf-multi-area-01/exo&mode=on">+ </a>Correction<BR>

