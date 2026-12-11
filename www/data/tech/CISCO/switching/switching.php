
<H2>Ethernet LAN Switching</H2>


<B> 1. Data link Layer </B>   <BR>  <BR>

<p>
Unlike old bridges, which used software to create and manage a Content Addressable
Memory (CAM) filter table, our new, fast switches use<i> application-specific integrated circuits
(ASICs)</i> to build and maintain their MAC filter tables. But it’s still okay to think of a layer 2
switch as a multiport bridge because their basic reason for being is the same: to break up collision domains.</p>




The IEEE Ethernet Data Link layer has two sublayers: 
<font color="green"> 
<ul>
<li> Media Access Control (MAC)
<li> Logical Link Control (LLC)
</ul>
</font>

<BR>
<B> 1.1 Media Access Control (MAC) </B>   <BR>
<ul>
<li>Defines how packets are placed on the media.    <BR>
<li>Contention for media access is “first come/first served”    <BR>
<li>Physical addressing is defined here    <BR>
<li>Line discipline, error notification (but not correction), the ordered delivery of frames, <BR>
	and optional flow control can also be used at this sublayer.   <BR>   <BR>
</ul>

<B>1.2 Logical Link Control (LLC)   </B> <BR>  <BR>
Responsible for identifying Network layer protocols and then encapsulating them.    <BR>
An LLC header tells the Data Link layer what to do with a packet once a frame is received. <BR>
It works like this: a host receives a frame and looks in the LLC header to find out where the packet is destined—for instance, the IP protocol at the Network layer.    <BR>
The LLC can also provide flow control and sequencing of control bits.   <BR>   <BR>


<B>2. Switch Functions at Layer 2  </B> <BR>
<font color="green"> 
<ul>
<li>Address learning   <BR>
<li>Forward/filter decisions   <BR>
<li>Loop avoidance   <BR>
</ul>
</font>

<font color="red"> 2.1 Address learning </font><BR> 
Layer 2 switches remember the source hardware address of each frame<BR>
received on an interface and enter this information into a MAC database called a forward/filter table.<BR><BR>

<font color="red">Steps</font><br>

1. Host A sends a frame to Host B. Host A’s MAC address is 0000.8c01.000A; Host B’s MAC  <BR> 
address is 0000.8c01.000B.  <BR>  <BR>

2. The switch receives the frame on the Fa0/0 interface and places the source address in the  <BR>
MAC address table.  <BR>  <BR>

3. Since the destination address isn’t in the MAC database, the frame is forwarded out all  <BR>
interfaces except the source port.  <BR>  <BR>

4. Host B receives the frame and responds to Host A. The switch receives this frame on  <BR>
interface Fa0/1 and places the source hardware address in the MAC database.  <BR>  <BR>

<p>5. Host A and Host B can now make a point-to-point connection and only these specific
devices will receive the frames. Hosts C and D won’t see the frames, nor will their MAC
addresses be found in the database because they haven’t sent a frame to the switch yet.</p>


<font color="red"> 2.2 Forward/filter decisions </font><BR>
<p>When a frame is received on an interface, the switch looks at the
destination hardware address, then chooses the appropriate exit interface for it in the MAC
database. This way, the frame is only forwarded out of the correct destination port.</p>

<p>
When a frame arrives at a switch interface, the destination hardware address is compared to
the forward/filter MAC database. If the destination hardware address is known and listed in
the database, the frame is only sent out of the appropriate exit interface. The switch won’t
transmit the frame out any interface except for the destination interface, which preserves
bandwidth on the other network segments. This process is called frame filtering.
</p>

<p>
But if the destination hardware address isn’t listed in the MAC database, then the frame will
be flooded out all active interfaces except the interface it was received on. If a device answers
the flooded frame, the MAC database is then updated with the device’s location—its correct interface.
If a host or server sends a broadcast on the LAN, by default, the switch will flood the frame
out all active ports except the source port. Remember, the switch creates smaller collision
domains, but it’s always still one large broadcast domain by default.</p>





<font color="red"> 2.3 Loop avoidance</font> <BR>
If multiple connections between switches are created for redundancy<BR>
purposes, network loops can occur. Spanning Tree Protocol (STP) is used to prevent network<BR>
loops while still permitting redundancy.<BR><BR>


<b>3. Configurations</b><br>
<font color="blue"> SW1# show mac address-table </font>    <BR>
Display CAM (Content Addressable Memory) Table <BR><BR>


<font color="blue"> SW1# show mac address-table dynamic </font><br>
Display Dynamic content of CAM (Content Addressable Memory) Table <br> <br>

<font color="blue"> LAB-SW1#sh mac address-table static</font><br>
Display Static content of CAM (Content Addressable Memory) Table <br> <br>


<font color="blue"> S3(config)#mac address-table static aaaa.bbbb.cccc vlan 1 int fa0/7 </font>  <BR>
Add mac Address statically <BR><BR>


<font color="blue">S2(config)#ip default-gateway 192.168.1.1</font><br>
Set a gateway on Switch<br><br>