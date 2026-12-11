<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>EXERCICE 1 - ROUTING</h3>

<a href="/courses/ccna/exo/05/routing-01/Topo-Routing-01.rar">Topologie</a><br><br>


enable secret: lab<br><br>

<ol>
<li>Configure Static Routing<br><br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ip route 192.168.2.0 255.255.255.0 s0/0/0<br>
R2(config)#ip route 192.168.1.0 255.255.255.0 s0/0/0<br><br>
</font><br><br>';     }   ?>



<li>Configure RIP Routing<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#router rip<br>
R1(config-router)#version 2<br>
R1(config-router)#network 192.168.1.0<br>
R1(config-router)#network 10.0.0.0<br>
R1(config-router)#no auto-summary<br><br>


R2(config)#router rip <br>
R2(config-router)#version 2<br>
R2(config-router)#network 10.0.0.0<br>
R2(config-router)#network 192.168.2.0<br>
R2(config-router)#no auto-summary<br>

</font><br><br>';     }   ?>


<li>Display RIP Tables<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1#sh ip route rip<br>
     10.0.0.0/30 is subnetted, 1 subnets<br>
R    192.168.2.0/24 [120/1] via 10.0.0.2, 00:00:16, Serial0/0/0<br><br>


R2#sh ip route rip<br>
     10.0.0.0/30 is subnetted, 1 subnets<br>
R    192.168.1.0/24 [120/1] via 10.0.0.1, 00:00:26, Serial0/0/0<br><br>
</font><br><br>';     }   ?>


<li>Configure OSPF routing<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<font color="blue">Configure OSPF Routing</font><br><br>
R1(config)#router ospf 1<br>
R1(config-router)#network 192.168.1.0 0.0.0.255 area 0<br>
R1(config-router)#network 10.0.0.0 0.0.0.3 area 0<br><br>


R2(config)#router ospf 1<br>
R2(config-router)#network 192.168.2.0 0.0.0.255 area 0<br>
R2(config-router)#network 10.0.0.0 0.0.0.3 area 0<br>


</font><br><br>';     }   ?>



<li>Display OSPF Table<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R1#sh ip route ospf<br>
O    192.168.2.0 [110/65] via 10.0.0.2, 00:01:13, Serial0/0/0<br><br>

R2#sh ip route ospf<br>
O    192.168.1.0 [110/65] via 10.0.0.1, 00:03:28, Serial0/0/0<br>

</font><br><br>';     }   ?>



<li>Configure EIGRP Routing<br><br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#router eigrp 1<br>
R1(config-router)#network 10.0.0.0<br>
R1(config-router)#network 192.168.1.0<br>
R1(config-router)#no auto-summary<br><br>


R2(config)#router eigrp 1<br>
R2(config-router)#network 10.0.0.0<br>
R2(config-router)#network 192.168.2.0 <br>
R2(config-router)#no auto-summary<br>


</font><br><br>';     }   ?>

</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=05/routing-01/exo&mode=on">+ </a>Correction<BR>