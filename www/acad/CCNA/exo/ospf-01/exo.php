<h3>Exercise: OSPF</h3>

<a href="/courses/ccna/exo/ospf/Topo-OSPF-01.rar">Telecharger la Topologie</a>

<ol>
	<li><font color="red">Configurer le routage OSPF sur tous les routeurs en autorisant le LSA Flooding a transmettre les liens vers tous les reseaux</font>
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


<li><font color="red"> Calculer la Metrique sur le Chemin R1-R3-R4</font><br><br>

<table>
<tr><td>R1#sh int f0/1</td>   <td>BW 100000 Kbit</td>  <td>Cost = 100 000 000/100 000 000 = 1</td></tr>
<tr><td>R3#sh int s0/0/0</td> <td>BW 1544 Kbit</td>    <td>Cost = 100 000 000/1 544 000 = 64,76 = 64</td></tr>
<tr><td>R4#sh int f0/0</td>   <td>BW 100000 Kbit</td>  <td>Cost = 100 000 000/100 000 000 = 1</td></tr>
</table>

<br>Metric = 1 + 64 + 1 = 66<br><br>

<li><font color="red"> Calculer la Metrique sur le Chemin R1-R2-R4</font><br>
PATH R1-R2-R4

Metric =  64 +  64 + 1 = 129<br><br>

<li><font color="red"> Calculer la Metrique sur le Chemin R1-R3-R6-R4</font><br><br>
PATH: R1-R3-R6-R4
Metric = 1+1+1+1 = 4<br><br>

<li><font color="red">Se basant sur le calcul des metriques Determiner le path utilise par R1 pour communiquer avec le reseau 192.168.2.0</font><br>
	PATH R1-R3-R6-R4 Car possede le cout le plus bas<br><br>


<li><font color="red">Verifier le chemin le plus court en faisant un tracert sur le PC1  vers le PC3</font><br>
PC>tracert 192.168.2.1<br><br>

Tracing route to 192.168.2.1 over a maximum of 30 hops: <br>

  1   0 ms      0 ms      0 ms      192.168.1.254<br>
  2   3 ms      0 ms      0 ms      10.0.0.10<br>
  3   3 ms      0 ms      0 ms      192.168.3.3<br>
  4   12 ms     0 ms      0 ms      10.0.0.18<br>
  5   11 ms     11 ms     11 ms     192.168.2.1<br><br>

  On distigue clairement le chemin Emprunte<br><br>

<li><font color="red">Modifier le cout de l'interface f0/1 de R6 par 500</font><br>

	R6(config)#int f0/1<br>
    R6(config-if)#ip ospf cost 500<br><br>


<li><font color="red">ReVerifier le chemin le plus cours en faisant un tracert sur le PC1  vers le PC3</font><br>
PC>tracert 192.168.2.1<br><br>

On distingue clairement qu'a cause du nouveau cout le chemin a change R1-R3-R4

<hr>

<li><font color="red"> Sur R2 taper la commande sh ip ospf int s0/0/0; Determiner le Router ID, le type de reseau, le cout le l'interface, le designated router (DR),
le backup designated router (BDR) sur le reseau </font><br><br>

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


<li><font color="red"> Sur R1 taper la commande sh ip ospf int f0/0; Determiner le Router ID, le type de reseau, le cout le l'interface, le designated router (DR),
le backup designated router (BDR) sur le reseau </font><br><br>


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

■ Le router ID est l'adresse IP la plus elevee des interfaces<br>
■ On a un DR mais pas de BDR Ce routeur est seul sur ce reseau<br><br>
<hr>

<li><font color="red"> Sur R1 taper la commande sh ip ospf int f0/1; Determiner le Router ID, le type de reseau, le cout le l'interface, le designated router (DR),
le backup designated router (BDR) sur le reseau </font><br><br>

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

<li><font color="red"> Dans les reseaux 10.0.0.8 , 10.0.0.16, 192.168.3.0 Determiner les DR et les BDR.</font><br><br>

<li><font color="red">Verifier l'exactitude avec les commandes "R6#sh ip ospf int f0/0" , R5#sh ip ospf int f0/0, R3#sh ip ospf int f0/0</font><br><br>

R6#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up1<br>
  Internet address is 192.168.3.3/24, Area 01<br>
  Process ID 1, Router ID 192.168.3.3, Network Type BROADCAST, Cost: 11<br>
  Transmit Delay is 1 sec, State DR, Priority 1<br>
  <font color="blue">Designated Router (ID) 192.168.3.3, Interface address 192.168.3.3</font><br>
  <font color="blue">Backup Designated Router (ID) 192.168.3.2, Interface address 192.168.3.2</font><br>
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


<li><font color="red">Modifier la priorite OSPF par 200 sur l'interface f0/0 de R5</font><br><br>


R5(config)#int f0/0<br>
R5(config-if)#ip ospf priority 200<br>
R5(config-if)#end<br>
R5#clear ip ospf process<br><br>


<li><font color="red">Verifier les nouveaux DR et BDR dans le reseau</font><br><br>

R5#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up<br>
  Internet address is 192.168.3.2/24, Area 0<br>
  Process ID 1, Router ID 192.168.3.2, Network Type BROADCAST, Cost: 1<br>
  Transmit Delay is 1 sec, <font color="blue">State DR, Priority 200</font><br>
  <font color="blue">Designated Router (ID) 192.168.3.2, Interface address 192.168.3.2</font><br>
  <font color="blue">Backup Designated Router (ID) 192.168.3.3, Interface address 192.168.3.3</font><br>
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



<li><font color="red">Modifier le Router ID par 5.5.5.5</font><br><br>

R5(config)#router ospf 1<br>
R5(config-router)#router-id 5.5.5.5<br>
R5(config-router)#end<br>
R5#clear ip ospf process<br><br>


<li><font color="red">Verifier les modifications avec la commande R5#sh ip ospf int f0/0</font>

<hr>
R5#sh ip ospf int f0/0<br><br>

FastEthernet0/0 is up, line protocol is up<br>
  Internet address is 192.168.3.2/24, Area 0<br>
  Process ID 1, Router ID 5.5.5.5, Network Type BROADCAST, Cost: 1<br>
  Transmit Delay is 1 sec, <font color="blue">State DR, Priority 200</font><br>
  <font color="blue">Designated Router (ID) 5.5.5.5, Interface address 192.168.3.2</font><br>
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


R5 demeure le DR malgre du il a le router ID le plus faible , grace a s priorite<br><br>

<li><font color="red">Faire l'adressage IPv6</font><br>

R1-PC1-PC2  2001:0db8:0:1<br>
R1-R2  2001:0db8:0:2<br>
R1-R3  2001:0db8:0:3<br>
R2-R4  2001:0db8:0:4<br>
R3-R4  2001:0db8:0:5<br>
R3-R5-R6 2001:0db8:0:6<br>
R6-R4  2001:0db8:0:7<br>
R4-PC3-PC4 2001:0db8:0:8<br>



</ol>



