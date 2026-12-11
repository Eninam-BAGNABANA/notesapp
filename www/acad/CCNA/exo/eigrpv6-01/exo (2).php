<h3>Exercise- EIGRPv6 Configuration</h3><BR><BR>

<a href ="courses/ccna/exo-eigrpv6/topo.rar">TELECHARGER LA TOPOLOGIE </a> <BR><BR>

<ol>

<li><font color="blue"> Configurer EIGRPv6 sur R1</font><br><br>

LAB-R1(config)#ipv6 router eigrp 10<br>
LAB-R1(config-rtr)#no shut<br>
LAB-R1(config-rtr)#eigrp router-id 1.1.1.1<br>
LAB-R1(config-rtr)#int f0/0<br>
LAB-R1(config-if)#ipv6 eigrp 10<br>
LAB-R1(config-if)#int s0/0/0<br>
LAB-R1(config-if)#ipv6 eigrp 10<br>
LAB-R1(config-if)#int s0/0/1<br>
LAB-R1(config-if)#ipv6 eigrp 10<br><br>


<li><font color="blue"> Configurer EIGRPv6 sur R2</font><br><br>

LAB-R2(config)#ipv6 router eigrp 10<br>
LAB-R2(config-rtr)#no shut<br>
LAB-R2(config-rtr)#eigrp router-id 2.2.2.2<br>
LAB-R2(config-rtr)#int f0/0<br>
LAB-R2(config-if)#ipv6 eigrp 10<br>
LAB-R2(config-if)#int s0/0/0<br>
LAB-R2(config-if)#ipv6 eigrp 10<br><br>


<li><font color="blue"> Afficher sur R1 les interfaces EIGRPv6</font><br><br>
LAB-R1#sh ipv6 eigrp interfaces<br>
IPv6-EIGRP interfaces for process 10<br><br>

                        Xmit Queue   Mean   Pacing Time   Multicast    Pending<br>
Interface        Peers  Un/Reliable  SRTT   Un/Reliable   Flow Timer   Routes<br>
Fa0/0              0        0/0      1236       0/10           0           0<br>
Se0/0/0            0        0/0      1236       0/10           0           0<br>
Se0/0/1            1        0/0      1236       0/10           0           0<br><br>

<li><font color="blue"> Afficher sur R1 les voisins EIGRPv6</font><br>
LAB-R1#sh ipv6 eigrp neighbors<br>
IPv6-EIGRP neighbors for process 10<br>
H   Address                 Interface     Hold   Uptime   SRTT   RTO  Q  Seq<br>
                                          (sec)           (ms)       Cnt Num<br>
0   Link-local address:       Se0/0/1      14   00:03:47  40     1000  0   5<br>
    FE80::260:2FFF:FEBB:7301<br><br>

<li><font color="blue"> Afficher sur R1 les protocols de routage ipv6</font><br><br>
LAB-R1#sh ipv6 protocols<br>
IPv6 Routing Protocol is "connected"<br>
IPv6 Routing Protocol is "static"<br>
IPv6 Routing Protocol is "eigrp  10 " <br>
  EIGRP metric weight K1=1, K2=0, K3=1, K4=0, K5=0<br>
  EIGRP maximum hopcount 100<br>
  EIGRP maximum metric variance 1<br>
  Interfaces:<br>
    FastEthernet0/0<br>
    Serial0/0/0<br>
    Serial0/0/1<br>
Redistributing: eigrp 10<br>
  Maximum path: 16<br>
  Distance: internal 90 external 170<br><br>


<li><font color="blue"> Afficher sur R1 la topologie EIGRPv6</font><br>
LAB-R1#sh ipv6 eigrp topology<br>
IPv6-EIGRP Topology Table for AS 10/ID(1.1.1.1)<br><br>

Codes: P - Passive, A - Active, U - Update, Q - Query, R - Reply,<br>
       r - Reply status<br><br>

P 2001:DB8:3C4D:11::/64, 1 successors, FD is 28160<br>
         via Connected, FastEthernet0/0<br>
P 2001:DB8:3C4D:12::/64, 1 successors, FD is 2169856<br>
         via Connected, Serial0/0/0<br>
P 2001:DB8:3C4D:13::/64, 1 successors, FD is 2169856<br>
         via Connected, Serial0/0/1<br>
P 2001:DB8:3C4D:14::/64, 1 successors, FD is 2172416<br>
         via FE80::260:2FFF:FEBB:7301 (2172416/28160), Serial0/0/1<br><br>


<li><font color="blue"> Ping PC4 from PC1</font><br>
PC>ping 2001:DB8:3C4D:14:201:C9FF:FE31:5091<br><br>

Pinging 2001:DB8:3C4D:14:201:C9FF:FE31:5091 with 32 bytes of data:<br><br>

Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=1ms TTL=126<br>
Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=1ms TTL=126<br>
Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=10ms TTL=126<br>
Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=10ms TTL=126<br><br>

Ping statistics for 2001:DB8:3C4D:14:201:C9FF:FE31:5091:<br>
    Packets: Sent = 4, Received = 4, Lost = 0 (0% loss),<br>
Approximate round trip times in milli-seconds:<br>
    Minimum = 1ms, Maximum = 10ms, Average = 5ms<br><br>

<li><font color="blue"> tracert PC4 from PC1</font><br>

PC>tracert 2001:DB8:3C4D:14:201:C9FF:FE31:5091<br><br>

Tracing route to 2001:DB8:3C4D:14:201:C9FF:FE31:5091 over a maximum of 30 hops: <br><br>

  1   0 ms      0 ms      0 ms      2001:DB8:3C4D:11:201:64FF:FE4E:4801<br>
  2   1 ms      1 ms      0 ms      2001:DB8:3C4D:13:260:2FFF:FEBB:7301<br>
  3   0 ms      1 ms      10 ms     2001:DB8:3C4D:14:201:C9FF:FE31:5091<br>

Trace complete.<br>



</ol>