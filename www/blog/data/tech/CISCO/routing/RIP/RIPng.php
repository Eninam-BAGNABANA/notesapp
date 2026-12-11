<h3>RIP next generation</h3>

RIPng (RIP next generation) is an extension of RIPv2 for support of IPv6, the next generation Internet Protocol. The main differences between RIPv2 and RIPng are:

<font color="green">
<ul>
<li>Support of IPv6 networking.
<li>While RIPv2 supports RIPv1 updates authentication, RIPng does not. IPv6 routers were, at the time, supposed to use IPsec for authentication.
<li>RIPv2 encodes the next-hop into each route entry, RIPng requires specific encoding of the next hop for a set of route entries.
<li>RIPng sends updates on UDP port 521 using the multicast group ff02::9.
</ul></font>

<h4>Configuration</h4>
<font color="blue">
Router(config)#ipv6 router rip <i>rip_tag</i><br>
Router(config)#int <i>interface_name</i><br>
Router(config-if)#ipv6 rip <i>rip_tag</i> enable<br>
</font>