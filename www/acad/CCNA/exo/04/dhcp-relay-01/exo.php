<h3>EXERCISE: DHCP Relay</h3>

<img src="/courses/ccna/exo/04/dhcp-relay-01/topo.jpg">

<h4>PART I : Preparation de l'environnement</h4>
1 - Realiser la topologie ci-dessus et preparer l'environnement en suivant les instructions ci-dessous<br><br>

<font color="red">Networks</font><br>
RA – R1 10.0.0.0/30<br>

Réseau S1 192.168.0.0/24<br>
Réseau S2 192.168.1.0/24<br><br>

<font color="red">Interfaces</font><br>
RA:F0/0	192.168.1.1/24<br>
RA:F0/1	192.168.0.1/24<br>
RA:S0/0/0	10.0.0.1/30<br><br>

R1:S0/0/0	10.0.0.2/30<br>

A: Fa0	192.168.1.2<br><br>


<font color="red">Routage Statique</font><br>
R1(config)#ip route 192.168.1.0 255.255.255.0 s0/0/0<br>



<h4>PART II : Questions</h4>
NB : Toutes les configurations doivent se faire à partir de la machine A<br><br>
1.	Configurer R1 comme serveur DHCP du réseau 192.168.1.0 puis tester<br>
2.	Configurer B comme serveur DHCP du réseau 192.168.0.0 , tester puis annuler<br>
3.	Configurer S2 comme serveur DHCP du réseau 192.168.0.0 puis tester<br>



