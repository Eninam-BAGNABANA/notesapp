<h3>EXERCISE-LACP</h3>
enable secret :lab

<a href ="/courses/ccna/exo/lacp-01/topo.rar">Télécharger la topologie </a> <BR><BR>

LACP Configuration<BR><BR>

<b>Configuration on S1</b><BR><BR>
LAB-S1(config)#int range f0/1-3<BR>
LAB-S1(config-if-range)#channel-group 1 mode active<BR>
LAB-S1(config-if-range)#exit<BR><BR>


LAB-S1(config)#int port-channel 1<BR>
LAB-S1(config-if)#switchport mode trunk<BR>
LAB-S1(config-if)#switchport trunk allowed vlan 10,20<BR>
LAB-S1(config-if)#switchport trunk native vlan 99<BR><BR>


<b>Configuration on S2</b><BR><BR>
LAB-S2(config)#int range f0/1-3<BR>
LAB-S2(config-if-range)#channel-group 1 mode passive<BR>
LAB-S2(config-if-range)#exit<BR><BR>

LAB-S2(config)#int port-channel 1<BR>
LAB-S2(config-if)#switchport mode trunk<BR>
LAB-S2(config-if)#switchport trunk allowed vlan 10,20<BR>
LAB-S2(config-if)#switchport trunk native vlan 99<BR><BR>


<b>Display Port-Channel Configuration</b><BR><BR>
LAB-S1#sh etherchannel<BR>
LAB-S2#sh etherchannel<BR><BR>


Pinging PC4 from PC1<BR>
PC>ping 192.168.1.2<BR><BR>

Pinging 192.168.1.2 with 32 bytes of data:<BR><BR>

Reply from 192.168.1.2: bytes=32 time=5ms TTL=128<BR>
Reply from 192.168.1.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.1.2: bytes=32 time=1ms TTL=128<BR>
Reply from 192.168.1.2: bytes=32 time=0ms TTL=128<BR><BR>


Pinging PC5 from PC2<BR>
PC>ping 192.168.2.2<BR><BR>

Pinging 192.168.2.2 with 32 bytes of data:<BR><BR>

Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR><BR>


Pinging PC6 from PC3<BR>
PC>ping 192.168.3.2<BR><BR>

Pinging 192.168.3.2 with 32 bytes of data:<BR><BR>

Request timed out.<BR>
Request timed out.<BR>
Request timed out.<BR>
Request timed out.<BR>