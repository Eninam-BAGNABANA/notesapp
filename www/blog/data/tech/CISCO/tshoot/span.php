<h3>Switched Port Analyzer (SPAN)</h3>

<h4>Using SPAN for Troubleshooting</h4>

<p>A traffic sniffer can be a valuable tool for monitoring and troubleshooting your network.
However, since the inception of switches into our networks more than 20 years ago,
troubleshooting has become more difficult because we can’t just plug an analyzer into a
switch port and be able to read all the network traffic. Before we had switches, we used hubs,
and when a hub received a digital signal on one port, the hub sent that digital signal out on all
ports except the port it was received on. This allows a traffic sniffer that is connected to a hub
port to receive all traffic in the network.</p>

<p>Modern local networks are essentially switched networks. After a switch boots, it starts to
build up a layer 2 forwarding table based on the source MAC addresses of the different
packets that the switch receives. After the switch builds this forwarding table, it forwards
traffic that is destined for a MAC address directly to the exit port. By default, this prevents a
traffic sniffer that is connected to another port from receiving the unicast traffic. The SPAN
feature was therefore introduced on switches to help solve this problem</p>


<img src="/DATA/NETWORK/cisco/tshoot/span.gif">
<img src="/DATA/NETWORK/cisco/tshoot/span-02.jpg"><br><br>

<p>The SPAN feature allows you to analyze network traffic passing through the port and send a
copy of the traffic to another port on the switch that has been connected to a network
analyzer or other monitoring device. SPAN copies the traffic that the device receives and/or
sends on source ports to a destination port for analysis.</p>

<p>For example, if you would like to analyze the traffic flowing from PC1 to PC2, shown in
Figure 20.2, you need to specify a source port where you want to capture the data. You can
either configure the interface Fa0/1 to capture the ingress traffic or configure the interface
Fa0/3 to capture the egress traffic—your choice! Next, specify the destination port interface
where the sniffer is connected and will capture the data, in this example Fa0/2. The traffic
flowing from PC1 to PC2 will then be copied to that interface, and you will be able to analyze
it with a traffic sniffer.</p>

Step 1: Associate a SPAN session number with the source port of what you want to monitor.<br>
<font color="blue">S1(config)#monitor session 1 source interface f0/1</font><br><br>

Step 2: Associate a SPAN session number of the sniffer with the destination interface.<br>
<font color="blue">S1(config)#monitor session 1 dest interface f0/2</font><br><br>

Step 3: Verify that the SPAN session has been configured correctly.<br>


<font color="blue">S1(config)#do sh monitor</font><br>
Session 1<br>
---------<br>
Type : Local Session<br>
Source Ports :<br>
Both : Fa0/1<br>
Destination Ports : Fa0/2<br>
Encapsulation : Native<br>
Ingress : Disabled<br><br>


Now connect up your network analyzer into port F0/2 and enjoy!<br>