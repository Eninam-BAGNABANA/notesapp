
<h3>Exercise- EIGRP Configuration 01</h3>

<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar">TELECHARGER LA TOPOLOGIE </a> <BR><BR>


<ol>

<li><font color="blue"> Configurer le HSRP dans le réseau 192.168.2.0 (Protocole à voir plus tard)</font><br><br>

R3(config)#int f0/0<br>
R3(config-if)#standby 1 ip 192.168.2.254<br><br>

R5(config-if)#int f0/1<br>
R5(config-if)#standby 1 ip 192.168.2.254<br><br>



<li><font color="blue"> Configurer EIGRP sur R1</font><br>
R1(config)#router eigrp 1<BR>
R1(config-router)#network 192.168.1.0<BR>
R1(config-router)#network 10.0.0.0 0.0.0.3<BR>
R1(config-router)#network 10.0.0.4 0.0.0.3<BR>
R1(config-router)#network 10.0.0.8 0.0.0.3<BR><BR>

<li><font color="blue"> Configurer EIGRP sur R2</font><br>
R2(config)#router eigrp 1<BR>
R2(config-router)#network 192.168.3.0<BR>
R2(config-router)#network 10.0.0.0 0.0.0.3<BR><BR>

<li><font color="blue"> Configurer EIGRP sur R3</font><br>
R3(config)#router eigrp 1<BR>
R3(config-router)#network 192.168.2.0<BR>
R3(config-router)#network 10.0.0.4 0.0.0.3<BR><BR>

<li><font color="blue"> Configurer EIGRP sur R4</font><br>
R4(config)#router eigrp 1<BR>
R4(config-router)#network 10.0.0.8 0.0.0.3<BR>
R4(config-router)#network 10.0.0.16 0.0.0.3<BR><BR>

<li><font color="blue"> Configurer EIGRP sur R5</font><br>
R5(config)#router eigrp 1<BR>
R5(config-router)#network 192.168.2.0<BR>
R5(config-router)#network 10.0.0.16 0.0.0.3<BR><BR>

<li><font color="blue"> Observer les paramètres EIGRP sur R1</font><br>
R1#show ip eigrp neighbors<BR>
R1#show ip eigrp interfaces<BR>
R1#show ip route eigrp<BR>
R1#show ip eigrp topology<BR><BR>

<li><font color="blue">Observer l'entrée concernant le réseau  192.168.2.0/24 et Identifier le Successor et le Feasible successor</font><BR>

P 192.168.2.0/24, 1 successors, FD is 2172416<BR>
 &nbsp  &nbsp  &nbsp   via 10.0.0.6 (2172416/28160), Serial0/0/1<BR>
 &nbsp  &nbsp  &nbsp   via 10.0.0.10 (2174976/30720), Serial0/1/0<BR><BR>

 <BR>


<li><font color="blue">Identifier le successor dans la table de routage</font><BR><BR>
R1#show ip route eigrp<BR>

 D    192.168.2.0/24 [90/2172416] via 10.0.0.6, 00:17:51, Serial0/0/1<BR><BR>



<li><font color="blue">Observer la topologie EIGRP sur R2</font><BR><BR>

R2#sh ip eigrp topology<BR>
IP-EIGRP Topology Table for AS 1<BR><BR>

Codes: P - Passive, A - Active, U - Update, Q - Query, R - Reply,<BR>
       r - Reply status<BR><BR>

P 10.0.0.0/8, 1 successors, FD is 2169856<BR>
         via Summary (2169856/0), Null0<BR>
P 10.0.0.0/30, 1 successors, FD is 2169856<BR>
         via Connected, Serial0/0/0<BR>
P 10.0.0.4/30, 1 successors, FD is 2681856<BR>
         via 10.0.0.1 (2681856/2169856), Serial0/0/0<BR>
P 10.0.0.8/30, 1 successors, FD is 2681856<BR>
         via 10.0.0.1 (2681856/2169856), Serial0/0/0<BR>
P 10.0.0.16/30, 1 successors, FD is 2684416<BR>
         via 10.0.0.1 (2684416/2172416), Serial0/0/0<BR>
P 192.168.1.0/24, 1 successors, FD is 2172416<BR>
         via 10.0.0.1 (2172416/28160), Serial0/0/0<BR>
P 192.168.2.0/24, 1 successors, FD is 2684416<BR>
         via 10.0.0.1 (2684416/2172416), Serial0/0/0<BR>
P 192.168.3.0/24, 1 successors, FD is 28160<BR>
         via Connected, FastEthernet0/0<BR><BR>


<li><font color="blue">Empêcher le summarization sur R2 </font><BR><BR>

R2(config)#router eigrp 1<BR>
R2(config-router)#no auto-summary <BR>
%DUAL-5-NBRCHANGE: IP-EIGRP 1: Neighbor 10.0.0.1 (Serial0/0/0) resync: summary configured<BR><BR>


<li><font color="blue">Reobserver la topologie EIGRP sur R2 et remarquer que l'adresse de summarization ne s'y retrouve plus</font><BR><BR>

R2#sh ip eigrp topology<BR>
IP-EIGRP Topology Table for AS 1<BR><BR>

Codes: P - Passive, A - Active, U - Update, Q - Query, R - Reply,<BR>
       r - Reply status<BR><BR>

P 10.0.0.0/30, 1 successors, FD is 2169856<BR>
         via Connected, Serial0/0/0<BR>
P 10.0.0.4/30, 1 successors, FD is 2681856<BR>
         via 10.0.0.1 (2681856/2169856), Serial0/0/0<BR>
P 10.0.0.8/30, 1 successors, FD is 2681856<BR>
         via 10.0.0.1 (2681856/2169856), Serial0/0/0<BR>
P 10.0.0.16/30, 1 successors, FD is 2684416<BR>
         via 10.0.0.1 (2684416/2172416), Serial0/0/0<BR>
P 192.168.1.0/24, 1 successors, FD is 2172416<BR>
         via 10.0.0.1 (2172416/28160), Serial0/0/0<BR>
P 192.168.2.0/24, 1 successors, FD is 2684416<BR>
         via 10.0.0.1 (2684416/2172416), Serial0/0/0<BR>
P 192.168.3.0/24, 1 successors, FD is 28160<BR>
         via Connected, FastEthernet0/0<BR><BR>



<li><font color="blue">Stopper le EIGRP sur l'interface s0/0/0 de R2 </font><BR><BR>
R2(config)#router eigrp 1<BR>
R2(config-router)#passive-interface s0/0/0<BR><BR>


<li><font color="blue">Observer la console de R1 puis afficher la table de routage EIGRP pour observer le départ d'une route</font><BR><BR>
R1#<BR>
%DUAL-5-NBRCHANGE: IP-EIGRP 1: Neighbor 10.0.0.2 (Serial0/0/0) is down: Interface Goodbye received<BR><BR>


R1#sh ip route eigrp<BR>
     10.0.0.0/8 is variably subnetted, 5 subnets, 2 masks<BR>
D       10.0.0.0/8 is a summary, 01:45:59, Null0<BR>
D       10.0.0.16/30 [90/2172416] via 10.0.0.10, 01:45:49, Serial0/1/0<BR>
D    192.168.2.0/24 [90/2172416] via 10.0.0.6, 01:45:53, Serial0/0/1<BR>


</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=05/eigrp-01/exo&mode=on">+ </a>Correction<BR>
