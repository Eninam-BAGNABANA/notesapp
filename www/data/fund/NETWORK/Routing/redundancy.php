<h3>Routing Redundancy</h3>


<p>There are three important redundancy protocols, but only HSRP is covered on the CCNA
objectives now:</p>


<p><font color="blue">Hot Standby Router Protocol (HSRP)</font> HSRP is by far Cisco’s favorite protocol ever!
Don’t buy just one router; buy up to eight routers to provide the same service, and keep seven
as backup in case of failure! HSRP is a Cisco proprietary protocol that provides a redundant
gateway for hosts on a local subnet, but this isn’t a load-balanced solution. HSRP allows you
to configure two or more routers into a standby group that shares an IP address and MAC
address and provides a default gateway. When the IP and MAC addresses are independent
from the routers’ physical addresses (on a virtual interface, not tied to a specific interface),
HSRP can swap control of an address if the current forwarding and active router fails. But
there is actually a way you can sort of achieve load balancing with HSRP—by using multiple
VLANs and designating a specific router active for one VLAN, then an alternate router as
active for the other VLAN via trunking. This still isn’t a true load-balancing solution and it’s
not nearly as solid as what you can achieve with GLBP!</p>


<p><font color="blue">Virtual Router Redundancy Protocol (VRRP)</font> Also provides a redundant—but again,
not load-balanced—gateway for hosts on a local subnet. It’s an open standard protocol that
functions almost identically to HSRP.</p>


<p><font color="blue">Gateway Load Balancing Protocol (GLBP)</font> GLBP doesn’t just stop at providing us with a
redundant gateway; it’s a true load-balancing solution for routers. GLBP allows a maximum
of four routers in each forwarding group. By default, the active router directs the traffic from
hosts to each successive router in the group using a round-robin algorithm. The hosts are
directed to send their traffic toward a specific router by being given the MAC address of the
next router in line to be used.</p>