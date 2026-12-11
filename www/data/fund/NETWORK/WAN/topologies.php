<h3>WAN Topology Options</h3>
<p>A physical topology describes the physical layout of the network, in contrast to logical
topologies, which describe the path a signal takes through the physical topology. There are
three basic topologies for a WAN design.</p>

<font color="green">
<ol>
<li>Star or hub-and-spoke topology
<li>Fully meshed topology
<li>Partially meshed topology
</ol> 
</font>




<h4>Star or hub-and-spoke topology</h4>
<p>This topology features a single hub (central router) that provides access from remote networks to a core router. 
All communication among the networks travels through the core router.</p>

<p>The advantages of a star physical topology are less cost and easier administration, but the disadvantages can be
significant:</p>

■ The central router (hub) represents a single point of failure.<br>
■ The central router limits the overall performance for access to centralized resources. It is
a single pipe that manages all traffic intended either for the centralized resources or for the other regional routers.<br><br>



<h4>Fully meshed topology </h4>
In this topology, each routing node on the edge of a given packetswitching network has a direct path to every other node on the cloud. 

This configuration clearly provides a high level of redundancy, but the costs are the highest.
So a fully meshed topology really isn’t viable in large packet-switched networks. Here are
some issues you’ll contend with using a fully meshed topology:
Many virtual circuits are required—one for every connection between routers, which brings up the cost.
Configuration is more complex for routers without multicast support in non-broadcast environments.<br><br>



<h4>Partially meshed topology </h4>
This type of topology reduces the number of routers within a
network that have direct connections to all other routers in the topology.<br>

Unlike in the full mesh network, all routers are not connected to all other routers, but it still
provides more redundancy than a typical hub-and-spoke design will. This is actually
considered the most balanced design because it provides more virtual circuits, plus redundancy and performance.<br>

<img src="/DATA/network/FUND/wan/partial-and-full-mesh-topology.jpg">