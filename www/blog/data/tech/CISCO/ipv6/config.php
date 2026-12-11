<h3>Configurations</h3><br>


<h4>Commands</h4>

<font color="blue">LAB-R1(config)#ipv6 unicast-routing</font> Activate IPv6 Unicast Routing<br><br>
<font color="blue">LAB-R1(config-if)#ipv6 enable</font> Enable Link-Local Addressing on interface<br><br>
<font color="blue">LAB-R1# show ipv6 route</font> Display IPv6 Routing Table<br><br>
<font color="blue">LAB#sh ipv6 int brief</font> Display ipv6 Interfaces brief<br><br>
<font color="blue">LAB#ping ipv6 2001:DB8:3C4D:11:206:2AFF:FEAA:8401</font> Ping an ipv6 address<br><br>


<img src="/DATA/NETWORK/CISCO/IPv6/Ping.png">


<h4>Manual Address Assignment</h4>

<font color="blue">
LAB-R1(config)#ipv6 unicast-routing<br>
LAB-R1(config)#int <i>f0/0</i><br>
LAB-R1(config-if)#ipv6 address <i>ipv6prefix</i>/<i>prefix-length</i> <i>[eui-64]</i><br><br>
</font>



<fieldset><legend><font color="red">Examples</font></legend>
<font color="blue">
Corp(config-if)#ipv6 address 2001:db8:3c4d:1:0260:d6FF:FE73:1987/64<br><br>
Corp(config-if)#ipv6 address 2001:db8:3c4d:1::/64 eui-64<br>
</font>
</fieldset><br><br>


As an alternative to typing in an IPv6 address on a router, you can enable the interface
instead to permit the application of an automatic link-local address.
To configure a router so that it uses only link-local addresses, use the ipv6 enable
interface configuration command:<br>

<font color="blue">Corp(config-if)#ipv6 enable</font><br><br>

Remember, if you have only a link-local address, you will be able to communicate only on that local subnet.<br><br>

<b>Diagnostic</b><br>
show ipv6 interface<br>
show ipv6 neighbors<br>
show interfaces tunnel tunnel-number<br><br>

<font color="blue">

PC>ping FE80::200:CFF:FE9A:20B5<br>
</font><br>



<h4>Configuring Routing on Our Internetwork</h4>


<font color="blue">LAB-R1(config)#ipv6 route ::/0 s0/0/1</font>  Default Route<br>
<font color="blue">SF(config)#ipv6 route 2001:db8:3c4d:11::/64 s0/0/0 150</font><br><br>

Now since I put an AD of 150 on the static routes, once I configure a routing protocol such as
OSPF, they’ll be replaced with an OSPF injected route<br>



