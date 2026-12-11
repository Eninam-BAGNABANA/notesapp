<h3>EIGRP Route Selection</h3>

Corp#sh ip eigrp topology
IP-EIGRP Topology Table for AS(20)/ID(10.10.11.1)

Codes: P - Passive, A - Active, U - Update, Q - Query, R - Reply,
r - reply Status, s - sia Status
P 10.10.10.0/24, 1 successors, FD is 128256
via Connected, GigbitEthernet0/0
P 10.10.11.0/24, 1 successors, FD is 128256
via Connected, GigbitEthernet0/1
P 10.10.20.0/24, 1 successors, FD is 2300416
via 172.16.10.6 (2300416/156160), Serial0/1
via 172.16.10.2 (3200000/128256), Serial0/0
P 10.10.30.0/24, 1 successors, FD is 2300416
via 172.16.10.6 (2300416/156160), Serial0/1
via 172.16.10.2 (3200000/128256), Serial0/0
P 10.10.40.0/24, 1 successors, FD is 2297856
via 172.16.10.6 (2297856/128256), Serial0/1
via 172.16.10.2 (3202560/156160), Serial0/0
P 10.10.50.0/24, 1 successors, FD is 2297856
via 172.16.10.6 (2297856/128256), Serial0/1
via 172.16.10.2 (3202560/156160), Serial0/0

P 192.168.10.0/24, 1 successors, FD is 2172416
via 172.16.10.6 (2172416/28160), Serial0/1
via 172.16.10.2 (3074560/28160), Serial0/0

P 172.16.10.4/30, 1 successors, FD is 2169856
via Connected, Serial0/1
P 172.16.10.0/30, 1 successors, FD is 3072000
via Connected, Serial0/0


<p>Okay, we can see there are two paths to the 192.168.10.0/24 network, but it’s using the next
hop of 172.16.10.6 (NY) because the feasible distance (FD) is less! The advertised distance
from both routers is 28160, but the cost to get to each router via the WAN links is not the
same. This means the FD is not the same, meaning we’re not load-balancing by default.</p>


192.168.10.0/24, 1 successors, FD is 2172416<br>
via 172.16.10.6 (<i>FD</i>/<i>AD</i>), <i>Interface</i><br>
via 172.16.10.2 (3074560/28160), Serial0/0<br><br>


feasible distance (FD)<br>
advertised distance (AD)<br>

The first number, 2195456, is the route’s feasible distance. This is the full metric of the route to the destination network.
The second number, 281600, is the route’s advertised distance. This is simply the metric from the next-hop router to the destination network.




AD = distance from the neighbor router to the destiny

FD = cost from local router = AD of next-hop router + cost between the local router and the next-hop router
FD On R2 =[[(10,000,000 / Bandwidth) + ((sum of delays) /10)] * 256 ] + RD value 