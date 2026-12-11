<h3>Exercise- EIGRPv6 Configuration</h3><BR><BR>

<a href ="courses/ccna/exo-ospfv6/topo.rar">TELECHARGER LA TOPOLOGIE </a> <BR><BR>

<ol>

<li><font color="blue"> Configurer OSPFv6 sur R1</font><br><br>

LAB-R1(config)#ipv6 unicast-routing<br>
LAB-R1(config)#ipv6 router ospf 1<br>
LAB-R1(config-rtr)#router-id 1.1.1.1<br><br>

LAB-R1(config-rtr)#int f0/0<br>
LAB-R1(config-if)#ipv6 ospf 1 area 0<br>
LAB-R1(config-if)#int s0/0/0<br>
LAB-R1(config-if)#ipv6 ospf 1 area 0<br>
LAB-R1(config-if)#int s0/0/1<br>
LAB-R1(config-if)#ipv6 ospf 1 area 0<br><br>


<li><font color="blue"> Configurer OSPFv6 sur R2</font><br><br>

LAB-R2(config)#ipv6 unicast-routing<br>
LAB-R2(config)#ipv6 router ospf 1<br>
LAB-R2(config-rtr)#router-id 2.2.2.2<br><br>

LAB-R2(config-rtr)#int f0/0<br>
LAB-R2(config-if)#ipv6 ospf 1 area 0<br>
LAB-R2(config)#int s0/0/0<br>
LAB-R2(config-if)#ipv6 ospf 1 area 0<br><br>

<li><font color="blue"> Afficher sur R1 les interfaces OSPFv6</font><br><br>


<li><font color="blue"> Afficher sur R1 les voisins OSPFv6</font><br>


<li><font color="blue"> Afficher sur R1 les protocols de routage ipv6</font><br><br>



<li><font color="blue"> Ping PC4 from PC1</font><br>



<li><font color="blue"> tracert PC4 from PC1</font><br>




</ol>