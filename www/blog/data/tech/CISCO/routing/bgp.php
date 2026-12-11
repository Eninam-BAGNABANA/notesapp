<h3>Border Gateway Protocol (BGP)</h3>

Single-Homed EBGP<br>
<p>The Border Gateway Protocol (BGP) is perhaps one of the most well-known routing
protocols in the world of networking. This is understandable because BGP is the routing
protocol that powers the Internet and makes possible what we take for granted: connecting to
remote systems on the other side of the country or planet. Because of its pervasive use, it’s
likely that each of us will have to deal with it at some point in our careers. So it’s appropriate
that we spend some time learning about BGP.</p>

<h4>Configuration Steps</h4>

<font color="green">
<ol>
<li>Define the BGP Process
<li>Establish One or More Neighbor Relationships
<li>Advertise the Local Networks Into BGP
</ol></font>


<h4>Configuration</h4>
<font color="blue">
LAB(config)#router bgp <i>AS-Number</i><br>
LAB(config-router)#neighbor <i>neighbor-IP</i> remote-as <i>neighbor-AS</i><br>
LAB(config-router)#network <i>Network-IP</i></font> Network with default mask<br>
<font color="blue">LAB(config-router)#network <i>Network-IP</i> mask <i>Network-Mask</i></font><br><br>

AS-Number: 1 to 65535<br><br>

Example<br>
<font color="blue">
R1(config)#router bgp 100<br>
RA(config-router)#neighbor 10.0.0.6 remote-as 100<br>
R1(config-router)#network 10.0.0.4 mask 255.255.255.252<br>
R1(config-router)#network 10.0.0.0 mask 255.255.255.252<br>
</font><br>



<font color="red">Define the BGP Process</font><br>
To start the BGP process on a router, use the router bgp AS command. Each process must
be assigned a local AS number. There can only be one BGP process in a router, which means
that each router can only be in one AS at any given time.<br>
Here is an example:<br><br>

<font color="blue">ISP(config)#router bgp ?</font><br>
<1-65535> Autonomous system number<br>
<font color="blue">ISP(config)#router bgp 1</font><br>
Notice the AS number can be from 1 to 65,535.<br><br>


<font color="red">Establish One or More Neighbor Relationships</font><br>
Since BGP does not automatically discover neighbors like other routing protocols do, you
have to explicitly configure them using the neighbor peer-ip-address remote-as
peer-as-number command:<br><br>
<font color="blue">
ISP(config-router)#neighbor 192.168.1.2 remote-as 100<br>
ISP(config-router)#neighbor 192.168.2.2 remote-as 200<br>
</font>
<br><br>


<font color="red">Advertise the Local Networks Into BGP</font><br>
To specify your local networks and advertise them into BGP, you use the network command with the mask keyword and then the subnet mask:<br>

<font color="blue">ISP(config-router)#network 10.0.0.0 mask 255.255.255.0</font>

<p>These network numbers must match what is found on the local router’s forwarding table
exactly, which can be seen with the show ip route or show ip int brief command.
For other routing protocols, the network command has a different meaning. For OSPF and
EIGRP, for example, the network command indicates the interfaces for which the routing
protocol will send and receive route updates. In BGP, the network command indicates which
routes should be injected into the BGP table on the local router.</p>


<font color="blue">
<br>
R1(config)#router bgp 100<br>
R1(config-router)#neighbor 192.168.1.1 remote-as 1<br>
R1(config-router)#network 10.0.1.0 mask 255.255.255.0<br>
<br>
R2(config)#router bgp 200<br>
R2(config-router)#neighbor 192.168.2.1 remote-as 1<br>
R2(config-router)#network 10.0.2.0 mask 255.255.255.0<br>
</font>
<br>

<br>
We’ll use the following commands to verify our little EBGP network.<br><br>




<h4>Commands</h4>
<font color="blue">
R1#show ip route bgp<br>
R1#show ip bgp summary<br>
R1#show ip bgp<br>
R1#show ip bgp neighbors<br><br>
</font>


<b>The show ip bgp summary Command</b><br>
The show ip bgp summary command gives you an overview of the BGP status. Each
configured neighbor is listed in the output of the command. The output will display the IP
address and AS number of the neighbor, along with the status of the session. You can use this
information to verify that BGP sessions are up and established, or to verify the IP address and
AS number of the configured BGP neighbor.<br>

<font color="blue">ISP#sh ip bgp summary</font><br>
BGP router identifier 10.0.0.1, local AS number 1<br>
BGP table version is 4, main routing table version 6<br>
3 network entries using 396 bytes of memory<br>
3 path entries using 156 bytes of memory<br>
2/2 BGP path/bestpath attribute entries using 368 bytes of memory<br>
3 BGP AS-PATH entries using 72 bytes of memory<br>
0 BGP route-map cache entries using 0 bytes of memory<br>
0 BGP filter-list cache entries using 0 bytes of memory<br>
Bitfield cache entries: current 1 (at peak 1) using 32 bytes of<br>
memory<br>
BGP using 1024 total bytes of memory<br>
BGP activity 3/0 prefixes, 3/0 paths, scan interval 60 secs<br>
Neighbor V AS MsgRcvd MsgSent TblVer InQ OutQ Up/Down<br>
State/PfxRcd<br>
192.168.1.2 4 100 56 55 4 0 0 00:53:33<br>
41<br>
92.168.2.2 4 200 47 46 4 0 0 00:44:53<br>
4<br><br>


The first section of the show ip bgp summary command output describes the BGP table and its content:<br>
The router ID of the router and local AS number.<br>
The BGP table version is the version number of the local BGP table. This number is increased every time the table is changed.<br>
The second section of the show ip bgp summary command output is a table in which the
current neighbor statuses are shown. Here’s information about what you see displayed in the output of this command:<br>
IP address of the neighbor.<br>
BGP version number that is used by the router when communicating with the neighbor (v4).<br>
AS number of the remote neighbor.<br>
Number of messages and updates that have been received from the neighbor since the session was established.<br>
Number of messages and updates that have been sent to the neighbor since the session was established.<br>
Version number of the local BGP table that has been included in the most recent update to the neighbor.<br><br>


Number of messages that are waiting to be processed in the incoming queue from this neighbor.<br>
Number of messages that are waiting in the outgoing queue for transmission to the neighbor.<br>
How long the neighbor has been in the current state and the name of the current state.
Interestingly, notice there is no state listed, which is actually what you want because that means the peers are established.<br>
Number of received prefixes from the neighbor.<br>
ISP1 has two established sessions with the following neighbors:<br>
192.168.1.2, which is the IP address of R1 router and is in AS 100<br>
192.168.2.2, which is the IP address of R2 router and is in AS 200<br>
From each of the neighbors, ISP1 has received one prefix (one network).
if you see this type of output at the end of the
show ip bgp summary command, that the BGP session is not established between peers:<br>

Neighbor V AS MsgRcvd MsgSent TblVer InQ OutQ Up/Down<br>
State/PfxRcd<br>
192.168.1.2 4 64 0 0 0 0 0 never<br>
Active<br>
Notice the state of Active. Remember, seeing no state output is good! Active means we’re actively trying to establish with the peer.<br><br>

<b>The show ip bgp Command</b><br>
With the show ip bgp command, the entire BGP table is displayed. A list of information
about each route is displayed, so this is a nice command to get quick information on your BGP routes.<br>

ISP#sh ip bgp<br>

<img src="/DATA/NETWORK/CISCO/routing/BGP-01.png"><br><br>


The output is sorted in network number order, and if the BGP table contains more than one
route to the same network, the backup routes are displayed on separate lines. We don’t have multiple routes, so none are shown.<br>
The BGP path selection process selects one of the available routes to each of the networks as<br>
the best. This route is pointed out by the > character in the left column.<br>
ISP1 has the following networks in the BGP table:<br>
10.0.0.0/24, which is locally originated via the network command in BGP on the ISP router<br>
10.0.1.0/24, which has been advertised from 192.168.1.2 (R1) neighbor<br>
10.0.2.0/24, which has been advertised from 192.168.2.2 (R2) neighbor<br>
Since the command displays all routing information, note that network 10.0.0.0/24, with the<br>
next-hop attribute set to 0.0.0.0, is also displayed. The next-hop attribute is set to 0.0.0.0<br>
when you view the BGP table on the router that originates the route in BGP. The 10.0.0.0/24<br>
network is the network that I locally configured on ISP1 into BGP.<br><br>


<b>The show ip bgp neighbors Command</b><br>
The show ip bgp neighbors command provides more information about BGP
connections to neighbors than the show ip bgp command does. This command can be used
to get information about the TCP sessions and the BGP parameters of the session, as well as
the showing the TCP timers and counters, and it’s a long output! <br><br>

ISP#sh ip bgp neighbors<br>


<br>
Notice (and remember!) you can use the show ip bgp neighbors command to see the
hold time on two BGP peers.<br>