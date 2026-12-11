<h3>Netflow</h3>

NetFlow is a protocol used to collect metadata on IP traffic flows traversing a network device.

<p>Developed by Cisco Systems, NetFlow is used to record metadata about IP traffic flows traversing a network device such as a router, switch, or host.</p>

<p>A NetFlow-enabled device generates metadata at the interface level and sends flow data information to a flow collector, where the flow records are stored to enable network traffic analytics and management. A network operator can use NetFlow data to determine network throughput, packet loss, and traffic congestion at a specific interface level. NetFlow data also supports other network-level monitoring use cases such as DDoS detection and BGP peering.</p>

PRTG is a NetFlow collector



<h4>Netflow Configuration</h4>

In configuration mode issue the following to enable NetFlow Export:<br><br>

<font color="blue">
ip flow-export destination <i>netflow_collector_IP_address</i> <i>Port</i><br>
ip flow-export source <i>interface</i><br>
ip flow-export version 9 → (if version 9 does not take, use version 5)<br>
ip flow-cache timeout active 1<br>
ip flow-cache timeout inactive 15<br>
snmp-server ifindex persist<br><br>
</font>

Ports
2055

Enable NetFlow on each layer-3 interface you are interested in monitoring traffic for:<br>
interface <interface><br>
ip flow ingress<br><br>


<font color="red">Example</font><br>
ip flow-export destination 10.100.110.69 2055<br>
ip flow-export destination 10.100.110.69 9996<br><br>


Validate configuration:<br>
<font color="blue">LAB-R1# show ip cache flow</font><br><br>
<font color="blue">LAB-R1# show ip flow export</font><br><br>
<font color="blue">LAB-R1# show ip flow interface</font><br><br>
<font color="blue">LAB-R1# show ip flow export template</font><br><br>
