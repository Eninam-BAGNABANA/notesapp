

<h4>OSPF Terminology</h4>
<font color="blue">Link</font> A link is a network or router interface assigned to any given network. 
When an interface is added to the OSPF process, it’s considered to be a link. 
This link, or interface, will have up or down state information associated with it as well as one or more IP addresses.<BR><br>

<font color="blue">Router ID (RID)</font> The router ID  is an IP address used to identify the router. Cisco chooses
the router ID by using the highest IP address of all configured loopback interfaces. If no
loopback interfaces are configured with addresses, OSPF will choose the highest IP address
out of all active physical interfaces. To OSPF, this is basically the “name” of each router.<BR><br>

<font color="blue">Neighbor</font> Neighbors are two or more routers that have an interface on a common network,
such as two routers connected on a point-to-point serial link. OSPF neighbors must have a
number of common configuration options to be able to successfully establish a neighbor
relationship, and all of these options must be configured exactly the same way:
Area ID
Stub area flag
Authentication password (if using one)
Hello and Dead intervals<BR><br>

<p><font color="blue">Adjacency</font> An adjacency is a relationship between two OSPF routers that permits the direct
exchange of route updates. Unlike EIGRP, which directly shares routes with all of its
neighbors, OSPF is really picky about sharing routing information and will directly share
routes only with neighbors that have also established adjacencies. And not all neighbors will
become adjacent—this depends upon both the type of network and the configuration of the routers. </p>

■ In multi-access networks, routers form adjacencies with designated and backup
designated routers. <BR><br>

■ In point-to-point and point-to-multipoint networks, routers form
adjacencies with the router on the opposite side of the connection.<BR><br>

<p><font color="blue">Designated router (DR)</font> A designated router  is elected whenever OSPF routers are
connected to the same broadcast network to minimize the number of adjacencies formed and
to publicize received routing information to and from the remaining routers on the broadcast
network or link.</p>

<p>■ Elections are won based upon a router’s priority level, with the one having
the highest priority becoming the winner.</p>

<p>■ If there’s a tie, the router ID will be used to break
it. All routers on the shared network will establish adjacencies with the DR and the BDR,
which ensures that all routers’ topology tables are synchronized.</p>

<font color="blue">Backup designated router</font> A backup designated router (BDR) is a hot standby for the DR
on broadcast, or multi-access, links. The BDR receives all routing updates from OSPF
adjacent routers but does not disperse LSA updates.<BR><br>


<p>NB: L'election des DR et BDR se font sur chaque Reseau</p>

<p><font color="blue">Hello protocol</font> The OSPF Hello protocol provides dynamic neighbor discovery and
maintains neighbor relationships. Hello packets and Link State Advertisements (LSAs) build
and maintain the topological database. Hello packets are addressed to multicast address 224.0.0.5.</p>

<font color="blue">Neighborship database</font> The neighborship database is a list of all OSPF routers for which
Hello packets have been seen. A variety of details, including the router ID and state, are
maintained on each router in the neighborship database.<BR><br>

<font color="blue">Topological database</font> The topological database contains information from all of the Link
State Advertisement packets that have been received for an area. The router uses the
information from the topology database as input into the Dijkstra algorithm that computes
the shortest path to every network.<BR><br>

LSA packets are used to update and maintain the topological database.<BR><br>


<font color="blue">Link State Advertisement (LSA)</font> A Link State Advertisement  is an OSPF data packet
containing link-state and routing information that’s shared among OSPF routers. An OSPF
router will exchange LSA packets only with routers to which it has established adjacencies.<BR><br>

<font color="blue">OSPF areas</font> An OSPF area is a grouping of contiguous networks and routers. All routers in
the same area share a common area ID. Because a router can be a member of more than one
area at a time, the area ID is associated with specific interfaces on the router. This would
allow some interfaces to belong to area 1 while the remaining interfaces can belong to area 0.
All of the routers within the same area have the same topology table. When configuring OSPF
with multiple areas, you’ve got to remember that there must be an area 0 and that this is
typically considered the backbone area. Areas also play a role in establishing a hierarchical
network organization—something that really enhances the scalability of OSPF!<BR><br>

<font color="blue">Broadcast (multi-access)</font> Broadcast (multi-access) networks such as Ethernet allow
multiple devices to connect to or access the same network, enabling a broadcast ability in
which a single packet is delivered to all nodes on the network. In OSPF, a DR and BDR must
be elected for each broadcast multi-access network.<BR><br>


<font color="blue">Nonbroadcast multi-access</font> Nonbroadcast multi-access (NBMA) networks are networks
such as Frame Relay, X.25, and Asynchronous Transfer Mode (ATM). These types of
networks allow for multi-access without broadcast ability like Ethernet. NBMA networks
require special OSPF configuration to function properly.<BR><br>

<font color="blue">Point-to-point</font> Point-to-point refers to a type of network topology made up of a direct
connection between two routers that provides a single communication path. The point-topoint
connection can be physical—for example, a serial cable that directly connects two
routers—or logical, where two routers thousands of miles apart are connected by a circuit in a
Frame Relay network. Either way, point-to-point configurations eliminate the need for DRs
or BDRs.<BR><br>

<font color="blue">Point-to-multipoint</font> Point-to-multipoint refers to a type of network topology made up of a
series of connections between a single interface on one router and multiple destination
routers. All interfaces on all routers share the point-to-multipoint connection and belong to
the same network. Point-to-multipoint networks can be further classified according to
whether they support broadcasts or not. This is important because it defines the kind of OSPF
configurations you can deploy.<BR><br>