<h3>Configuring Static Routing on Our Internetwork</h3>


<font color="blue">LAB-R1(config)#ipv6 route ::/0 s0/0/1</font>  Default Route<br>
<font color="blue">SF(config)#ipv6 route 2001:db8:3c4d:11::/64 s0/0/0 150</font><br><br>

Now since I put an AD of 150 on the static routes, once I configure a routing protocol such as
OSPF, they’ll be replaced with an OSPF injected route<br>


