<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: OSPF 01</h3>

<a href="/courses/ccna/exo/05/ospf-01/Topo-OSPF-01.rar"><button id="morebutton">Telecharger la Topologie</button></a>

<ol>
	<li>Configurer le routage OSPF sur tous les routeurs en autorisant le LSA Flooding à transmettre les liens vers tous les réseaux<br><br>
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<hr>
R1(config)#router ospf 1<br>
R1(config-router)#network 192.168.1.0 0.0.0.255 area 0<br>
R1(config-router)#network 10.0.0.0 0.0.0.3 area 0<br>
R1(config-router)#network 10.0.0.8 0.0.0.3 area 0<br><br>

R2(config)#router ospf 1<br>
R2(config-router)#network 10.0.0.0 0.0.0.3 area 0<br>
R2(config-router)#network 10.0.0.4 0.0.0.3 area 0<br><br>

R3(config)#router ospf 1<br>
R3(config-router)#network 10.0.0.8 0.0.0.3 area 0<br>
R3(config-router)#network 10.0.0.12 0.0.0.3 area 0<br>
R3(config-router)#network 192.168.3.0 0.0.0.255 area 0<br><br>


R4(config)#router ospf 1<br>
R4(config-router)#network 192.168.2.0 0.0.0.255 area 0<br>
R4(config-router)#network 10.0.0.4 0.0.0.3 area 0<br>
R4(config-router)#network 10.0.0.12 0.0.0.3 area 0<br>
R4(config-router)#network 10.0.0.16 0.0.0.3 area 0<br><br>


R5(config)#router ospf 1<br>
R5(config-router)#network 192.168.3.0 0.0.0.255 area 0<br><br>

R6(config)#router ospf 1<br>
R6(config-router)#network 192.168.3.0 0.0.0.255 area 0<br>
R6(config-router)#network 10.0.0.16 0.0.0.3 area 0<br><br>


<hr>
</font><br><br>';     }   ?>

<li>Calculer la Métrique sur le Chemin R1-R3-R4<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<table>
<tr><td>R1#sh int f0/1</td>   <td>BW 100000 Kbit</td>  <td>Cost = 100 000 000/100 000 000 = 1</td></tr>
<tr><td>R3#sh int s0/0/0</td> <td>BW 1544 Kbit</td>    <td>Cost = 100 000 000/1 544 000 = 64,76 = 64</td></tr>
<tr><td>R4#sh int f0/0</td>   <td>BW 100000 Kbit</td>  <td>Cost = 100 000 000/100 000 000 = 1</td></tr>
</table>

<br>Metric = 1 + 64 + 1 = 66<br><br>

</font><br><br>';     }   ?>

<li>Calculer la Métrique sur le Chemin R1-R2-R4<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
PATH R1-R2-R4

Metric =  64 +  64 + 1 = 129<br><br>
</font><br><br>';     }   ?>


<li>Calculer la Métrique sur le Chemin R1-R3-R6-R4<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
PATH: R1-R3-R6-R4
Metric = 1+1+1+1 = 4<br><br>
</font><br><br>';     }   ?>



<li>Se basant sur le calcul des métriques Déterminer le path utilise par R1 pour communiquer avec le réseau 192.168.2.0<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">  
	PATH R1-R3-R6-R4 Car possède le coût le plus bas<br><br>
</font><br><br>';     }   ?>

<li>Vérifier le chemin le plus court en faisant un tracert sur le PC1  vers le PC3<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<img src="exo/05/OSPF-01/Tracert-1.png"><br><br>


On distingue clairement le chemin Emprunté<br><br>

</font><br><br>';     }   ?>


<li>Modifier le coût de l'interface f0/1 de R6 par 500<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	R6(config)#int f0/1<br>
  R6(config-if)#ip ospf cost 500<br><br>
</font><br><br>';     }   ?>

<li>ReVérifier le chemin le plus court en faisant un tracert sur le PC1  vers le PC3<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

PC>tracert 192.168.2.1<br><br>

On distingue clairement qu\'à cause du nouveau coût le chemin a changé R1-R3-R4

<hr>
</font><br><br>';     }   ?>



<li>Sur R2 taper la commande sh ip ospf int s0/0/0; Determiner le Router ID, le type de réseau, le coût de l'interface, le designated router (DR),
le backup designated router (BDR) sur le réseau <br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R2#sh ip ospf int s0/0/0<br><br>

Serial0/0/0 is up, line protocol is up<br>
  Internet address is 10.0.0.2/30, Area 0<br>
  Process ID 1, <i>Router ID 10.0.0.5</i>, Network Type POINT-TO-POINT, <i>Cost: 64</i><br>
  Transmit Delay is 1 sec, State POINT-TO-POINT, Priority 0<br>
  <i>No designated router on this network</i><br>
  <i>No backup designated router on this network</i><br>
  Timer intervals configured, Hello 10, Dead 40, Wait 40, Retransmit 5<br>
    Hello due in 00:00:07<br>
  Index 1/1, flood queue length 0<br>
  Next 0x0(0)/0x0(0)<br>
  Last flood scan length is 1, maximum is 1<br>
  Last flood scan time is 0 msec, maximum is 0 msec<br>
  Neighbor Count is 1 , Adjacent neighbor count is 1<br>
    Adjacent with neighbor 192.168.1.254<br>
  Suppress hello for 0 neighbor(s)<br><br>


Sur les Reseaux Point-to-Point pas de DR ni BDR, les adjencies se font directement avec les neighbors
<hr>
</font><br><br>';     }   ?>

<li>Sur R1 taper la commande sh ip ospf int f0/0; Determiner le Router ID, le type de reseau, le coût de l'interface, le designated router (DR), le backup designated router (BDR) sur le réseau <br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
 R1#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up<br>
  Internet address is 192.168.1.254/24, Area 0<br>
  Process ID 1, <i>Router ID 192.168.1.254</i>, Network Type BROADCAST, <i>Cost: 1</i><br>
  Transmit Delay is 1 sec, State DR, Priority 1<br>
  <i>Designated Router (ID) 192.168.1.254</i>, Interface address 192.168.1.254<br>
  <i>No backup designated router on this network</i><br>
  Timer intervals configured, Hello 10, Dead 40, Wait 40, Retransmit 5<br>
    Hello due in 00:00:06<br>
  Index 1/1, flood queue length 0<br>
  Next 0x0(0)/0x0(0)<br>
  Last flood scan length is 1, maximum is 1<br>
  Last flood scan time is 0 msec, maximum is 0 msec<br>
  Neighbor Count is 0, Adjacent neighbor count is 0<br>
  Suppress hello for 0 neighbor(s)<br>

■ Le router ID est l\'adresse IP la plus élevée des interfaces<br>
■ On a un DR mais pas de BDR Ce routeur est seul sur ce réseau<br><br>
<hr>

</font><br><br>';     }   ?>

<li>Sur R1 taper la commande sh ip ospf int f0/1; Déterminer le Router ID, le type de réseau, le coût de l'interface, le designated router (DR), le backup designated router (BDR) sur le réseau <br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1#sh ip ospf int f0/1<br><br>

FastEthernet0/1 is up, line protocol is up<br>
  Internet address is 10.0.0.9/30, Area 0<br>
  Process ID 1, Router ID 192.168.1.254, Network Type BROADCAST, Cost: 1<br>
  Transmit Delay is 1 sec, State DR, Priority 1<br>
  Designated Router (ID) 192.168.1.254, Interface address 10.0.0.9<br>
  Backup Designated Router (ID) 192.168.3.1, Interface address 10.0.0.10<br>
  Timer intervals configured, Hello 10, Dead 40, Wait 40, Retransmit 5<br>
    Hello due in 00:00:07<br>
  Index 3/3, flood queue length 0<br>
  Next 0x0(0)/0x0(0)<br>
  Last flood scan length is 1, maximum is 1<br>
  Last flood scan time is 0 msec, maximum is 0 msec<br>
  Neighbor Count is 1, Adjacent neighbor count is 1<br>
    Adjacent with neighbor 192.168.3.1  (Backup Designated Router)<br>
  Suppress hello for 0 neighbor(s)<br>
  <hr>
</font><br><br>';     }   ?>


<li>Dans les réseaux 10.0.0.8 , 10.0.0.16, 192.168.3.0 Déterminer les DR et les BDR.<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Vérifier l'exactitude avec les commandes "R6#sh ip ospf int f0/0" , R5#sh ip ospf int f0/0, R3#sh ip ospf int f0/0<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R6#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up1<br>
  Internet address is 192.168.3.3/24, Area 01<br>
  Process ID 1, Router ID 192.168.3.3, Network Type BROADCAST, Cost: 11<br>
  Transmit Delay is 1 sec, State DR, Priority 1<br>
  <font color="red">Designated Router (ID) 192.168.3.3, Interface address 192.168.3.3</font><br>
  <font color="red">Backup Designated Router (ID) 192.168.3.2, Interface address 192.168.3.2</font><br>
  Timer intervals configured, Hello 10, Dead 40, Wait 40, Retransmit 5<br>
    Hello due in 00:00:06<br>
  Index 1/1, flood queue length 0<br>
  Next 0x0(0)/0x0(0)<br>
  Last flood scan length is 1, maximum is 1<br>
  Last flood scan time is 0 msec, maximum is 0 msec<br>
  Neighbor Count is 2, Adjacent neighbor count is 2<br>
    Adjacent with neighbor 192.168.3.1<br>
    Adjacent with neighbor 192.168.3.2  (Backup Designated Router)<br>
  Suppress hello for 0 neighbor(s)<br><br>
</font><br><br>';     }   ?>

<li>Modifier la priorité OSPF par 200 sur l'interface f0/0 de R5<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R5(config)#int f0/0<br>
R5(config-if)#ip ospf priority 200<br>
R5(config-if)#end<br>
R5#clear ip ospf process<br><br>
</font><br><br>';     }   ?>

<li>Vérifier les nouveaux DR et BDR dans le réseau<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R5#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up<br>
  Internet address is 192.168.3.2/24, Area 0<br>
  Process ID 1, Router ID 192.168.3.2, Network Type BROADCAST, Cost: 1<br>
  Transmit Delay is 1 sec, <font color="blue">State DR, Priority 200</font><br>
  <font color="red">Designated Router (ID) 192.168.3.2, Interface address 192.168.3.2</font><br>
  <font color="red">Backup Designated Router (ID) 192.168.3.3, Interface address 192.168.3.3</font><br>
  Timer intervals configured, Hello 10, Dead 40, Wait 40, Retransmit 5<br>
    Hello due in 00:00:05<br>
  Index 1/1, flood queue length 0<br>
  Next 0x0(0)/0x0(0)<br>
  Last flood scan length is 1, maximum is 1<br>
  Last flood scan time is 0 msec, maximum is 0 msec<br>
  Neighbor Count is 2, Adjacent neighbor count is 2<br>
    Adjacent with neighbor 192.168.3.1<br>
    Adjacent with neighbor 192.168.3.3  (Backup Designated Router)<br>
  Suppress hello for 0 neighbor(s)<br><br>
</font><br><br>';     }   ?>


<li>Modifier le Router ID par 5.5.5.5<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R5(config)#router ospf 1<br>
R5(config-router)#router-id 5.5.5.5<br>
R5(config-router)#end<br>
R5#clear ip ospf process<br><br>
</font><br><br>';     }   ?>

<li>Vérifier les modifications avec la commande R5#sh ip ospf int f0/0<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<hr>
R5#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up<br>
  Internet address is 192.168.3.2/24, Area 0<br>
  Process ID 1, Router ID 5.5.5.5, Network Type BROADCAST, Cost: 1<br>
  Transmit Delay is 1 sec, <font color="blue">State DR, Priority 200</font><br>
  <font color="red">Designated Router (ID) 5.5.5.5, Interface address 192.168.3.2</font><br>
  Backup Designated Router (ID) 192.168.3.3, Interface address 192.168.3.3<br>
  Timer intervals configured, Hello 10, Dead 40, Wait 40, Retransmit 5<br>
    Hello due in 00:00:05<br>
  Index 1/1, flood queue length 0<br>
  Next 0x0(0)/0x0(0)<br>
  Last flood scan length is 1, maximum is 1<br>
  Last flood scan time is 0 msec, maximum is 0 msec<br>
  Neighbor Count is 2, Adjacent neighbor count is 2<br>
    Adjacent with neighbor 192.168.3.1<br>
    Adjacent with neighbor 192.168.3.3  (Backup Designated Router)<br>
  Suppress hello for 0 neighbor(s)<br><br>


R5 demeure le DR malgré qu\' il a le router ID le plus faible , grace à sa priorité<br><br>

</font><br><br>';     }   ?>


<li>Faire l'adressage IPv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1-PC1-PC2  2001:0db8:0:1<br>
R1-R2  2001:0db8:0:2<br>
R1-R3  2001:0db8:0:3<br>
R2-R4  2001:0db8:0:4<br>
R3-R4  2001:0db8:0:5<br>
R3-R5-R6 2001:0db8:0:6<br>
R6-R4  2001:0db8:0:7<br>
R4-PC3-PC4 2001:0db8:0:8<br>

</font><br><br>';     }   ?>

</ol>



<a target="_blank" href ="index.php?exo=05/ospf-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>