<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>IPv6 Application Exercise</h3>

<a href="/courses/ccna/exo/ipv6-01/topo-exo-ipv6.rar">Topologie</a><br><br>


<hr><b>Link-Local Addresses</b><br>
PC1: FE80::200:CFF:FE9A:20B5<br>
PC2: FE80::201:97FF:FEEA:644E<br>
PC3: FE80::201:C9FF:FE31:5091<br>
PC4: FE80::202:16FF:FE02:8949<br><br>

<ol>
<li><hr>Pinging PC2 from PC1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">PC>ping FE80::201:97FF:FEEA:644E<br><br>

Pinging FE80::201:97FF:FEEA:644E with 32 bytes of data:<br><br>

Reply from FE80::201:97FF:FEEA:644E: bytes=32 time=0ms TTL=128<br>
Reply from FE80::201:97FF:FEEA:644E: bytes=32 time=0ms TTL=128<br>
Reply from FE80::201:97FF:FEEA:644E: bytes=32 time=0ms TTL=128<br>
Reply from FE80::201:97FF:FEEA:644E: bytes=32 time=0ms TTL=128<br><br></font><br><br>';     }   ?>



<li><hr>IPv6 Addressing and Routing on R1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">
LAB-R1(config)#ipv6 unicast-routing<br>
LAB-R1(config)#int f0/0<br>
LAB-R1(config-if)#ipv6 address 2001:db8:3c4d:11::/64 eui-64<br>
LAB-R1(config-if)#int s0/0/0<br>
LAB-R1(config-if)#ipv6 address 2001:db8:3c4d:12::/64 eui-64<br>
LAB-R1(config-if)#int s0/0/1<br>
LAB-R1(config-if)#ipv6 address 2001:db8:3c4d:13::/64 eui-64<br><br>
</font></font><br><br>';     }   ?>



<li><hr>Displaying ipv6 interfaces brief on R1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R1#sh ipv6 int brief</font><br><br>

FastEthernet0/0 [up/up]<br>
FE80::201:64FF:FE4E:4801<br>
2001:DB8:3C4D:11:201:64FF:FE4E:4801<br><br>

FastEthernet0/1 [administratively down/down]<br><br>

Serial0/0/0 [administratively down/down]<br>
FE80::201:64FF:FE4E:4801<br>
2001:DB8:3C4D:12:201:64FF:FE4E:4801<br><br>

Serial0/0/1 [administratively down/down]<br>
FE80::201:64FF:FE4E:4801<br>
2001:DB8:3C4D:13:201:64FF:FE4E:4801<br>
Vlan1 [administratively down/down]<br><br>

Nous remarquons l'."'".'adressage Link-Local et Global unicast<br>
On observe aussi la terminaison de l'."'".'adressse Global-unicast grace a EUI<br></font><br><br>';     }   ?>





<li><hr>Pinging f0/0 interface global address on R1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R1#ping 2001:DB8:3C4D:11:201:64FF:FE4E:4801</font><br><br>

Type escape sequence to abort.<br>
Sending 5, 100-byte ICMP Echos to 2001:DB8:3C4D:11:201:64FF:FE4E:4801, timeout is 2 seconds:<br>
!!!!!<br>
Success rate is 100 percent (5/5), round-trip min/avg/max = 0/10/36 ms<br><br></font><br><br>';     }   ?>




<li><hr>Pinging f0/0 interface link local address on R1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

nous allons specifier l interface apres validation parce que l adresse link local est unique pour le peripherique


<li><hr>Pinging local address of R1 from PC1<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">PC>ping FE80::201:64FF:FE4E:4801</font><br>

Pinging FE80::201:64FF:FE4E:4801 with 32 bytes of data:<br><br>

Reply from FE80::201:64FF:FE4E:4801: bytes=32 time=1ms TTL=255<br>
Reply from FE80::201:64FF:FE4E:4801: bytes=32 time=0ms TTL=255<br>
Reply from FE80::201:64FF:FE4E:4801: bytes=32 time=0ms TTL=255<br>
Reply from FE80::201:64FF:FE4E:4801: bytes=32 time=0ms TTL=255<br><br></font><br><br>';     }   ?>



<li><hr>Pinging local address of PC1 from R1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R1#ping FE80::200:CFF:FE9A:20B5</font><br>
Output Interface: fastethernet0/0<br>
Type escape sequence to abort.<br>
Sending 5, 100-byte ICMP Echos to FE80::200:CFF:FE9A:20B5, timeout is 2 seconds:<br>
!!!!!<br>
Success rate is 100 percent (5/5), round-trip min/avg/max = 0/0/3 ms<br><br></font><br><br>';     }   ?>



<li><hr>Configure global Address on PC1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">IPv6 Address: 2001:db8:3c4d:11:200:CFF:FE9A:20B5/128<br>
IPv6 Gateway: 2001:DB8:3C4D:11:201:64FF:FE4E:4801<br>
(global address of f0/0 on R1)<br><br></font><br><br>';     }   ?>



<li><hr>Pinging global address of PC1 from R1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R1#ping 2001:db8:3c4d:11:200:CFF:FE9A:20B5</font><br><br>

Type escape sequence to abort.<br>
Sending 5, 100-byte ICMP Echos to 2001:db8:3c4d:11:200:CFF:FE9A:20B5, timeout is 2 seconds:<br>
!!!!!<br>
Success rate is 100 percent (5/5), round-trip min/avg/max = 0/0/1 ms<br><br>
</font><br><br>';     }   ?>



<li><hr>Pinging global address of f0/0 (R1) from PC1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">PC>ping 2001:DB8:3C4D:11:201:64FF:FE4E:4801<br><br>

Pinging 2001:DB8:3C4D:11:201:64FF:FE4E:4801 with 32 bytes of data:<br><br>

Reply from 2001:DB8:3C4D:11:201:64FF:FE4E:4801: bytes=32 time=0ms TTL=255<br>
Reply from 2001:DB8:3C4D:11:201:64FF:FE4E:4801: bytes=32 time=1ms TTL=255<br>
Reply from 2001:DB8:3C4D:11:201:64FF:FE4E:4801: bytes=32 time=0ms TTL=255<br>
Reply from 2001:DB8:3C4D:11:201:64FF:FE4E:4801: bytes=32 time=0ms TTL=255<br><br></font><br><br>';     }   ?>



<li><hr>Static Routing<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R1(config)#ipv6 route ::/0 s0/0/1<br><br>

LAB-R2(config)#ipv6 route ::/0 s0/0/0<br>
LAB-R2(config-if)#ipv6 address autoconfig<br>
LAB-R2#sh ipv6 int brief<br></font>
FastEthernet0/0            [up/up]<br>
FastEthernet0/1            [administratively down/down]<br>
Serial0/0/0                [up/up]<br>
    FE80::260:2FFF:FEBB:7301<br>
    2001:DB8:3C4D:13:260:2FFF:FEBB:7301<br>
Serial0/0/1                [administratively down/down]<br>
Vlan1                      [administratively down/down]<br><br></font><br><br>';     }   ?>




<li><hr>Ping PC1 From router R2<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R2#ping 2001:DB8:3C4D:11:200:CFF:FE9A:20B5</font><br><br>

Type escape sequence to abort.<br>
Sending 5, 100-byte ICMP Echos to 2001:DB8:3C4D:11:200:CFF:FE9A:20B5, timeout is 2 seconds:<br>
!!!!!<br>
Success rate is 100 percent (5/5), round-trip min/avg/max = 1/3/6 ms<br><br></font><br><br>';     }   ?>



<li><hr>Configuration of f0/0 on R2<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">LAB-R2(config)#int f0/0<br>
LAB-R2(config-if)#ipv6 address 2001:db8:3c4d:14::/64 eui-64</font><br><br></font><br><br>';     }   ?>


<li><hr>Configuration on PC3<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">IPv6 Address: 2001:db8:3c4d:14:201:C9FF:FE31:5091<br>
Link-Lacal Address: FE80::201:C9FF:FE31:5091<br>
Gateway: 2001:DB8:3C4D:14:260:2FFF:FEBB:7301<br><br></font><br><br>';     }   ?>



<hr><li>Pinging PC3 from PC1<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">PC>ping 2001:db8:3c4d:14:201:C9FF:FE31:5091<br><br>

Pinging 2001:db8:3c4d:14:201:C9FF:FE31:5091 with 32 bytes of data:<br><br>

Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=1ms TTL=126<br>
Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=1ms TTL=126<br>
Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=7ms TTL=126<br>
Reply from 2001:DB8:3C4D:14:201:C9FF:FE31:5091: bytes=32 time=1ms TTL=126<br><br></font><br><br>';     }   ?>


<li>Configure R3 to communicate with PC3 and PC1 (Don't use default route)<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue"><hr>
<font color="blue">
LAB-R3(config)#ipv6 unicast-routing<br><br>


LAB-R3(config)#int s0/0/0<br>
LAB-R3(config-if)#ipv6 address 2001:db8:3c4d:12::/64 eui-64<br><br>


LAB-R3#sh ipv6 int brief<br><br>

LAB-R3(config)#ipv6 route 2001:db8:3c4d:14::/64 s0/0/0<br>
LAB-R3(config)#ipv6 route 2001:db8:3c4d:11::/64 s0/0/0<br>
LAB-R3#sh ipv6 route<br><br>

LAB-R3#ping 2001:DB8:3C4D:14:201:C9FF:FE31:5091<br>
LAB-R3#ping 2001:DB8:3C4D:11:200:CFF:FE9A:20B5<br></font>
<hr></font><br><br>';     }   ?>


</ol>



<hr><hr>
<a target="_blank" href ="index.php?exo=ipv6-01/exo&mode=on">+ </a>Correction<BR>