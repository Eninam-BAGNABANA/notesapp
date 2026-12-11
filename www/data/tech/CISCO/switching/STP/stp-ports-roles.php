
<h3>Bridge Port Roles</h3>
STP uses roles to determine how a port on a switch will act within the spanning-tree algorithm.<br><br>

<font color="blue">Root port</font> The root port is the link with the lowest path cost to the root bridge. If more than
one link connects to the root bridge, then a port cost is found by checking the bandwidth of each link. 
The lowest-cost port becomes the root port. When multiple links connect to the same device, the port connected to the lowest port number on the upstream switch will be the one that’s used. The root bridge can never have a root port designation, while every other switch in a network must have one and only one root port.<br><br>

<font color="blue">Designated port</font> A designated port is one that’s been determined to have the best (lowest)
cost to get to on a given network segment, compared to other ports on that segment. A
designated port will be marked as a forwarding port, and you can have only one forwarding port per network segment.<br><br>

<font color="blue">Non-designated port</font> A non-designated port is one with a higher cost than the designated
port. These are basically the ones left over after the root ports and designated ports have been
determined. Non-designated ports are put in blocking or discarding mode—they are not forwarding ports!<br><br>

<font color="blue">Forwarding port</font> A forwarding port forwards frames and will be either a root port or a designated port.<br><br>


<font color="blue">Blocked port</font> A blocked port won’t forward frames in order to prevent loops. A blocked port
will still always listen to BPDU frames from neighbor switches, but it will drop any and all other frames received and will never transmit a frame.<br><br>



<hr>

<font color="blue">Alternate port</font> This corresponds to the blocking state of 802.1d and is a term used with the
newer 802.1w (Rapid Spanning Tree Protocol). An alternative port is located on a switch
connected to a LAN segment with two or more switches connected, and one of the other switches holds the designated port.<br><br>

<font color="blue">Backup port</font> This corresponds to the blocking state of 802.1d and is a term now used with
the newer 802.1w (Rapid PVST+). A backup port is connected to a LAN segment where another port on that switch is acting as the designated port.<br><br>
