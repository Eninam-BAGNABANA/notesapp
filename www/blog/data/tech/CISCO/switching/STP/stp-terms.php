<h3>Spanning-Tree Terms</h3>
<p>Now, before I get into describing the details of how STP works within a network, it would be
good for you to have these basic ideas and terms down first:</p>

<p><font color="blue">Root bridge</font> The root bridge is the bridge with the lowest and, therefore, the best bridge ID.
The switches within the STP network elect a root bridge, which becomes the focal point in the
network. All other decisions in the network, like which ports on the non-root bridges should
be blocked or put in forwarding mode, are made from the perspective of the root bridge, and
once it has been elected, all other bridges must create a single path to it. The port with the
best path to the root bridge is called the root port.</p>

<p><font color="blue">Non-root bridges</font> These are all bridges that aren’t the root bridge. Non-root bridges
exchange BPDUs with all the other bridges and update the STP topology database on all
switches. This prevents loops and helps defend against link failures.</p>

<p><font color="blue">BPDU</font> All switches exchange information to use for the subsequent configuration of the
network. Each switch compares the parameters in the Bridge Protocol Data Unit (BPDU) that
it sends to a neighbor with the parameters in the BPDU that it receives from other neighbors. Inside the BPDU is the bridge ID.</p>

<p><font color="blue">Bridge ID</font> The bridge ID is how STP keeps track of all the switches in the network. It’s
determined by a combination of the bridge priority, which is 32,768 by default on all Cisco
switches, and the base MAC address. The bridge with the lowest bridge ID becomes the root
bridge in the network. Once the root bridge is established, every other switch must make a
single path to it. Most networks benefit by forcing a specific bridge or switch to be on the root
bridge by setting its bridge priority lower than the default value.</p>


<p><font color="blue">Port cost</font> Port cost determines the best path when multiple links are used between two
switches. The cost of a link is determined by the bandwidth of a link, and this path cost is the
deciding factor used by every bridge to find the most efficient path to the root bridge.</p>


<p><font color="blue">Path cost</font> A switch may encounter one or more switches on its path to the root bridge, and
there may be more than one possible path. All unique paths are analyzed individually, and a
path cost is calculated for each unique path by adding the individual port costs encountered on the way to the root bridge.</p>


