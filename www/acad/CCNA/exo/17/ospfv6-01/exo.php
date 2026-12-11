<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - OSPFv6 Configuration</h3>

<a href ="/courses/ccna/exo/17/ospfv6-01/Topo-OSPFv6-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

<ol>

<li> Configurer OSPFv6 sur R1<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-R1(config)#ipv6 unicast-routing<br>
LAB-R1(config)#ipv6 router ospf 1<br>
LAB-R1(config-rtr)#router-id 1.1.1.1<br><br>

LAB-R1(config-rtr)#int f0/0<br>
LAB-R1(config-if)#ipv6 ospf 1 area 0<br>
LAB-R1(config-if)#int s0/0/0<br>
LAB-R1(config-if)#ipv6 ospf 1 area 0<br>
LAB-R1(config-if)#int s0/0/1<br>
LAB-R1(config-if)#ipv6 ospf 1 area 0<br><br>

</font><br><br>';     }   ?>



<li> Configurer OSPFv6 sur R2<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-R2(config)#ipv6 unicast-routing<br>
LAB-R2(config)#ipv6 router ospf 1<br>
LAB-R2(config-rtr)#router-id 2.2.2.2<br><br>

LAB-R2(config-rtr)#int f0/0<br>
LAB-R2(config-if)#ipv6 ospf 1 area 0<br>
LAB-R2(config)#int s0/0/0<br>
LAB-R2(config-if)#ipv6 ospf 1 area 0<br><br>

</font><br><br>';     }   ?>


<li> Afficher sur R1 les interfaces OSPFv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li> Afficher sur R1 les voisins OSPFv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li> Afficher sur R1 les protocoles de routage ipv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/ospfv6-01/Q5.png">
</font><br><br>';     }   ?>


<li> Ping PC4 from PC1<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/ospfv6-01/Q6.png">
</font><br><br>';     }   ?>


<li> tracert PC4 from PC1<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/ospfv6-01/Q7.png">

</font><br><br>';     }   ?>



</ol>

<a target="_blank" href ="index.php?exo=17/ospfv6-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>