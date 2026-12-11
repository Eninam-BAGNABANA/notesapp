<h3> Enhanced Interior Gateway Routing Protocol (EIGRP)</h3>   


<p>Enhanced Interior Gateway Routing Protocol (EIGRP) is a Cisco
protocol that runs on Cisco routers and on some Cisco switches</p>

<p>EIGRP has a number of features that make it especially useful within large, complex
networks. A real standout among these is its support of VLSM, which is crucial to its ultraefficient scalability.</p>

<p>Cisco refers to EIGRP as a distance-vector routing protocol but also as an
advanced distance-vector or even a hybrid routing protocol.</p>


<h4>Features</h4>

There are a bunch of powerful features that make EIGRP a real standout from other protocols. Here’s a list of some of the major ones:
<font color="green">
<uL>
<li>Support for IP and IPv6 (and some other useless routed protocols) via protocol-dependent modules
<li>Considered classless (same as RIPv2 and OSPF)
<li>Support for VLSM/CIDR
<li>Support for summaries and discontiguous networks
<li>Efficient neighbor discovery
<li>Communication via Reliable Transport Protocol (RTP)
<li>Best path selection via Diffusing Update Algorithm (DUAL)
<li>Reduced bandwidth usage with bounded updates
<li>No broadcasts
</uL>
</font>


<h4>Neighbor Discovery</h4>
Before EIGRP routers can exchange routes with each other, they must become neighbors,
and there are three conditions that must be met before this can happen<br>

<img src="/DATA/NETWORK/cisco/routing/EIGRP/eigrp-1.jpg"><br><br>


And these three things will be exchanged with directly connected neighbors:
<font color="green">
<ul>
<li>Hello or ACK received [acknowledgement (ACK)]
<li>AS numbers match
<li>Identical metrics (K values)
</ul>
</font>

<p>Understand that the AS number is irrelevant—that is, as long as all routers use
the same number! You can use any number from 1 to 65,535.</p>


<font color="blue">LAB(config)#router eigrp ?</font><br>
  <1-65535>  Autonomous system number<br><br>



<h4>Syntax</h4>
<font color="blue">

<font color="red">Method 1</font><BR>
R1(config)#router eigrp <i>AS-number</i>  <BR>
R1(config-router)#network <i>net IP</i>  <BR>
R1(config-router)#network <i>net2 IP</i>  <BR>
R1(config-router)#no auto-summary  <BR> <BR>
</font>

NB: <BR>
📝 Eigrp est configuré dans un environnement composé uniquement de routeurs cisco  <BR>
📝 Par défaut le routeur est en "auto-summary".si dans l’environnement on a eu à utiliser des masques de sous réseaux, on ajoute "no auto-summary". <BR><BR>


<font color="red">Method 2</font><BR>
<p>By using the command network 10.0.0.0, we can effectively advertise to all subnets within that classful network; however, take a look at this configuration now:</p>

<font color="blue">
R1(config)#router eigrp <i>AS-Number</i><BR>
R1(config-router)#network <i>Network-IP</i> <i>Wildcard mask</i><BR>
R1(config-router)#network <i>Network-IP</i> <i>Wildcard mask</i><BR>

</font>
<BR><BR>

<font color="red">Example</font><BR>

<font color="blue">
R1#config t<BR>
R1(config)#router eigrp 20<BR>
R1(config-router)#network 10.10.11.0 0.0.0.255<BR>
R1(config-router)#network 172.16.10.0 0.0.0.3<BR>
R1(config-router)#network 172.16.10.4 0.0.0.3<BR>
</font>
<BR>


<font color="blue">Corp(config)#router eigrp ?</font><BR>
<1-65535> Autonomous System<BR>
WORD EIGRP Virtual-Instance Name<BR>
<font color="blue">Corp(config)#router eigrp 20</font><BR><BR>




<h4>Commands</h4>

<font color="blue">LAB#show ip eigrp neighbors</font><br>
Shows all EIGRP neighbors, their IP addresses, and the retransmit
interval and queue counts for the adjacent routers<br><br>

<font color="blue">LAB#show ip eigrp interfaces</font> Lists the interfaces on which the router has actually enabled EIGRP<BR>
<font color="blue">LAB#show ip route eigrp</font> Shows EIGRP entries in the routing table<BR>
<font color="blue">LAB#show ip route <i>Net-IP</i></font> Display Routing Details for a Network<BR>
<font color="blue">LAB#show ip eigrp topology</font> Shows entries in the EIGRP topology table<BR>
<font color="blue">LAB#show ip eigrp topology <i>Net-IP</i> <i>mask</i></font> Shows entries in the EIGRP topology table for a network<BR>
<font color="blue">LAB#show ip eigrp traffic</font> Shows the packet count for EIGRP packets sent and received<BR>
<font color="blue">LAB#show ip protocols</font> Shows information about the active protocol sessions<BR>
<font color="blue">LAB#show ip eigrp interface detail s0/0</font><BR>
<font color="blue">LAB#show ip eigrp events</font><BR>
<font color="blue">LAB#show ip route <i>Net-IP</i></font><BR><BR>



R1#sh ip route 192.168.2.0<BR>


<h4>Controlling EIGRP Traffic</h4>
But what if you need to stop EIGRP from working on a specific interface? Maybe it’s a
connection to your ISP, or where we didn’t want to have the g0/0 interface be part of the
EIGRP process as in our earlier example. All you need to do is to flag the interface as passive,
and to do this from an EIGRP session, just use this command:<BR>
<font color="blue">passive-interface <mark>interface-type</mark> <mark>interface-number</mark></font><BR><BR>

This works because the interface-type portion defines the type of interface and the
interface-number portion defines the number of the interface. The following command
makes interface serial 0/0 into a passive interface:<BR>
<font color="blue">
Corp(config)#router eigrp 20<BR>
Corp(config-router)#passive-interface g0/0<BR>
</font><BR><BR>



<h4>EIGRP Tables</h4>
<font color="red">Neighbor table</font> Contains information about the specific routers with whom neighbor
relationships have been formed. It also displays information about the Hello transmit
interval and queue counts for unaccounted Hello acknowledgment.<BR><BR>

<font color="blue">LAB#show ip eigrp neighbors</font><br><br>


<font color="red">Topology table</font> Stores the route advertisements received from each neighbor. All routes in
the AS are stored in the topology table, both successors and feasible successors.<BR><BR>
<font color="blue">LAB#show ip eigrp topology</font> Shows entries in the EIGRP topology table<BR><br>



<font color="red">Route table</font> Stores the routes that are currently in use to make local routing decisions.
Anything in the routing table is considered a successor route.<BR><BR>

<font color="blue">LAB#show ip route eigrp</font> Shows EIGRP entries in the routing table<BR><br>

<p>The neighbor and topology tables are stored in RAM and maintained through the
use of Hello and update packets. While the routing table is also stored in RAM, the
information stored in the routing table is gathered only from the topology table.</p>



<h4>EIGRP Terms</h4>

<p><font color="blue">Successor</font> A successor route—again, think “successful”—is the best route to a remote
network. A successor route is the lowest cost to a destination and stored in the topology table
along with everything else. However, this particular best route is copied and placed in the
routing table so IP can use it to get to the remote network. The successor route is backed up
by a feasible successor route, which is also stored in the topology table, if there’s one
available. The routing table contains only successor routes; the topology table contains successor and feasible successor routes.</p>

<p><font color="blue">Feasible successor (FS)</font> So a feasible successor is basically an entry in the topology table
that represents a path that’s inferior to the successor route(s). An FS is defined as a path
whose advertised distance is less than the feasible distance of the current successor and
considered a backup route. EIGRP will keep up to 32 feasible successors in the topology table
in 15.0 code but only up to 16 in previous IOS versions, which is still a lot! Only the path with
the best metric—the successor—is copied and placed in the routing table. The show ip
eigrp topology command will display all the EIGRP feasible successor routes known to the router.</p>

<p>A feasible successor is a backup route and is stored in the topology table. A
successor route is stored in the topology table and is copied and placed in the routing table.</p>



<h4>Reliable Transport Protocol (RTP)</h4>

<p>EIGRP depends on a proprietary protocol, called Reliable Transport Protocol (RTP), to
manage the communication of messages between EIGRP-speaking routers. As the name
suggests, reliability is a key concern of this protocol, so Cisco designed this mechanism,
which leverages multicasts and unicasts, to ensure that updates are delivered quickly and that
data reception is tracked accurately.</p>

<p>When EIGRP sends <font color="red">multicast traffic, it uses the Class D
address 224.0.0.10</font>, and each EIGRP router knows who its neighbors are. For each multicast
it sends out, a list is built and maintained that includes all the neighbors who have replied. If
a router doesn’t get a reply from a neighbor via the multicast, EIGRP will then try using
unicasts to resend the same data. If there’s no reply from a neighbor after 16 unicast
attempts, that neighbor will then be declared dead. This process is often referred to as <font color="blue">reliable
multicast</font>.</p>

<p>Routers keep track of the information they send by assigning a sequence number to each
packet that enables them to identify old, redundant information and data that’s out of
sequence. You’ll get to actually see this information in the neighbor table coming up when we
get into configuring EIGRP.</p>

<p>Remember, EIGRP is all about topology changes and updates, making it the quiet,
performance-optimizing protocol it is. Its ability to synchronize routing databases at startup
time, while maintaining the consistency of databases over time, is achieved quietly by
communicating only necessary changes. The downside here is that you can end up with a
corrupted routing database if any packets have been permanently lost or if packets have been
mishandled out of order!</p>


<h4>Diffusing Update Algorithm (DUAL)</h4>
<p>I mentioned that EIGRP uses Diffusing Update Algorithm (DUAL) for selecting and
maintaining the best path to each remote network. DUAL allows EIGRP to carry out these
vital tasks:</p>
<font color="green">
<ul>
<li>Figure out a backup route if there’s one available.
<li>Support variable length subnet masks (VLSMs).
<li>Perform dynamic route recoveries.
<li>Query neighbors for unknown alternate routes.
<li>Send out queries for an alternate route.
</ul>
</font>


<p>Quite an impressive list, but what really makes DUAL so great is that it enables EIGRP to
converge amazingly fast! The key to the speed is twofold: First, EIGRP routers maintain a
copy of all of their neighbors’ routes to refer to for calculating their own cost to each remote
network. So if the best path goes down, all it often takes to find another one is a quick scan of
the topology table looking for a feasible successor. Second, if that quick table survey doesn’t
work out, EIGRP routers immediately ask their neighbors for help finding the best path. It’s
exactly this, ahem, DUAL strategy of reliance upon, and the leveraging of, other routers’
information that accounts for the algorithm’s “diffusing” character. Unlike other routing
protocols where the change is propagated through the entire network, EIGRP bounded
updates are propagated only as far as needed.</p>

Three critical conditions must be met for DUAL to work properly:
<font color="green">
<ul>
<li>Neighbors are discovered or noted as dead within a finite time.
<li>All transmitted messages are received correctly.
<li>All changes and messages are processed in the order in which they’re detected.
</ul>
</font>


<p>As you already know, the Hello protocol ensures the rapid detection of new or dead
neighbors, and RTP provides a reliable method of conveying and sequencing messages. Based
upon this solid foundation, DUAL can then select and maintain information about the best
paths. Let’s check further into the process of route discovery and maintenance next.</p>



<h4>VLSM Support and Summarization</h4>
<p>Being one of the more sophisticated classless routing protocols, EIGRP supports using
variable length subnet masks. This is good because it allows us to conserve address space by
using subnet masks that map to specific host requirements in a much better way. Being able
to use 30-bit subnet masks for the point-to-point networks that I configured in our
internetwork is a great example. Plus, because the subnet mask is propagated with every
route update, EIGRP also supports the use of discontiguous subnets, giving us greater
administrative flexibility when designing a network IP address scheme. Another versatile
feature is that EIGRP allows us to use and place route summaries at strategically optimal
locations throughout the EIGRP network to reduce the size of the routing table.</p>

<p>Keep in mind that EIGRP automatically summarizes networks at their classful boundaries
and supports the manual creation of summaries at any and all EIGRP routers. This is usually
a good thing, but by checking out the routing table in the Corp router, you can see the
possible complications that auto-summarization can cause:</p>



<b>Maximum Paths and Hop Count</b><BR>
<p>By default, EIGRP can provide equal-cost load balancing across up to 4 links. RIP and OSPF
do this too. But you can have EIGRP actually load-balance across up to 32 links with 15.0
code (equal or unequal) by using the following command:</p>

<font color="blue">
Corp(config)#router eigrp 10<BR>
Corp(config-router)#maximum-paths ?<BR>
<1-32> Number of paths<BR><BR>
</font>


<p>EIGRP has a default maximum hop count of 100 for route update packets, but it can be set up
to 255. Chances are you wouldn’t want to ever change this, but if you did, here is how you
would do it:</p>

<font color="blue">
Corp(config)#router eigrp 10<BR>
Corp(config-router)#metric maximum-hops ?<BR>
<1-255> Hop count<BR><BR>
</font>

<p>As you can see from this router output, EIGRP can be set to a maximum of 255 hops. Even
though it doesn’t use hop count in the path metric calculation, it still uses the maximum hop
count to limit the scope of the AS.</p>

