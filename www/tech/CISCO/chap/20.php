<h1>Troubleshooting IP, IPv6, and VLANs</h1>

<hr><?php  include ($dbcisco."tshoot/Tshoot.php");  ?>
<hr><?php  include ($dbcisco."tshoot/Step.php");  ?>
<hr><?php  include ($dbcisco."tshoot/SLA.php");  ?>
<hr><?php  include ($dbcisco."tshoot/SPAN.php");  ?>

Troubleshooting IP Network Connectivity<br>

1. Check the cables to find out if there’s a faulty cable or interface in the mix and verify theinterface’s statistics.<br>
2. Make sure that devices are determining the correct path from the source to thedestination. Manipulate the routing information if needed.<br>
3. Verify that the default gateway is correct.<br>
4. Verify that name resolution settings are correct.<br>
5. Verify that there are no access control lists (ACLs) blocking traffic.<br><br>


There are four steps for checking the PC1 configuration:<br>

1. Test that the local IP stack is working by pinging the loopback address.<br>
2. Test that the local IP stack is talking to the Data Link layer (LAN driver) by pinging thelocal IP address.<br>
3. Test that the host is working on the LAN by pinging the default gateway.<br>
4. Test that the host can get to remote networks by pinging remote Server1.<br><br>


Using IP SLA for Troubleshooting<br>
I want to mention one more thing that can help you troubleshoot your IP network, and this is
using IP service-level agreements (SLAs), which will allow us to use IP SLA ICMP echo to test
far-end devices instead of pinging manually.
There are several reasons to use the IP SLA measurements:
Edge-to-edge network availability monitoring
For example, packet loss statistics
Network performance monitoring and network performance visibility
For example, network latency and response time
Troubleshooting basic network operation
For example, end-to-end network connectivity<br><br>


Using SPAN for Troubleshooting<br>
A traffic sniffer can be a valuable tool for monitoring and troubleshooting your network.
However, since the inception of switches into our networks more than 20 years ago,
troubleshooting has become more difficult because we can’t just plug an analyzer into a
switch port and be able to read all the network traffic. Before we had switches, we used hubs,
and when a hub received a digital signal on one port, the hub sent that digital signal out on all
ports except the port it was received on. This allows a traffic sniffer that is connected to a hub
port to receive all traffic in the network.<br><br>



VLAN Troubleshooting<br>
A couple of key times to troubleshoot VLANs are when and if you lose connectivity between
hosts and when you’re configuring new hosts into a VLAN but they’re not working.
Here are the steps we’ll follow to troubleshoot VLANs:<br>
1. Verify the VLAN database on all your switches.<br>
2. Verify your Content Addressable Memory (CAM) table.<br>
3. Verify that your port VLAN assignments are configured correctly.<br>
And here’s a list of the commands we’ll be using in the following sections:<br>
Show vlan<br>
Show mac address-table<br>
Show interfaces interface switchport<br>
switchport access vlan vlan<br><br>


Trunk Troubleshooting<br>
You’ll need to troubleshoot trunk links when you lose connectivity between hosts that are in
the same VLAN but are located on different switches. Cisco refers to this as “VLAN leaking.”
Seems to me we are leaking VLAN 10 between switches somehow.
These are the steps we’ll take to troubleshoot VLANs:<br>
1. Verify that the interface configuration is set to the correct trunk parameters.<br>
2. Verify that the ports are configured correctly.<br>
3. Verify the native VLAN on each switch.<br>
And here are the commands we’ll use to perform trunk troubleshooting:<br>
Show interfaces trunk<br>
Show vlan<br>
Show interfaces interface trunk<br>
Show interfaces interface switchport<br>
Show dtp interface interface<br>
switchport mode<br>
switchport mode dynamic<br>
switchport trunk native vlan vlan<br>