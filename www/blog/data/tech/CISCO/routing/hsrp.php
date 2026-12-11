<h3>Hot Standby Router Protocol (HSRP)</h3>


Hot Standby Router Protocol (HSRP)
<p>Again, HSRP is a Cisco proprietary protocol that can be run on most, but not all, of Cisco’s
router and multilayer switch models. It defines a standby group, and each standby group that
you define includes the following routers:</p>

<font color="green">
<ul>
<li>Active router<br>
<li>Standby router<br>
<li>Virtual router<br>
</ul>
</font>
Any other routers that maybe attached to the subnet<br><br>

<p>The problem with HSRP is that with it, only one router is active and two or more routers just
sit there in standby mode and won’t be used unless a failure occurs—not very cost effective or
efficient!</p>

<p>The standby group will always have at least two routers participating in it. The primary
players in the group are the one active router and one standby router that communicate to
each other using multicast Hello messages. The Hello messages provide all of the required
communication for the routers. The Hellos contain the information required to accomplish
the election that determines the active and standby router positions. They also hold the key
to the failover process. If the standby router stops receiving Hello packets from the active
router, it then takes over the active router role.</p>

<img src="/DATA/NETWORK/cisco/routing/hsrp-1.jpg">
<img src="/DATA/NETWORK/cisco/routing/hsrp-2.jpg"><br><br>

<p>As soon as the active router stops responding to Hellos, the standby router automatically
becomes the active router and starts responding to host requests.</p>



<h4>Virtual MAC Address</h4>
<p>A virtual router in an HSRP group has a virtual IP address and a virtual MAC address. So
where does that virtual MAC come from? The virtual IP address isn’t that hard to figure out;
it just has to be a unique IP address on the same subnet as the hosts defined in the
configuration. But MAC addresses are a little different, right? Or are they? The answer is yes
—sort of. With HSRP, you create a totally new, made-up MAC address in addition to the IP address.</p>

The HSRP MAC address has only one variable piece in it. 
<font color="green">
<ul>
<li>The first 24 bits still identify thevendor who manufactured the device (the organizationally unique identifier, or OUI). 
<li>The next 16 bits in the address tell us that the MAC address is a well-known HSRP MAC address.
<li>Finally, the last 8 bits of the address are the hexadecimal representation of the HSRP group number.
</ul></font>


<font color="red">Explanation</font><br><br>

Let me clarify all this with an example of what an HSRP MAC address would look like:
0000.0c07.ac0a<br><br>


The first 24 bits (0000.0c) are the vendor ID of the address; in the case of HSRP being a
Cisco protocol, the ID is assigned to Cisco.<br><br>


The next 16 bits (07.ac) are the well-known HSRP ID. This part of the address was
assigned by Cisco in the protocol, so it’s always easy to recognize that this address is for
use with HSRP.<br><br>


The last 8 bits (0a) are the only variable bits and represent the HSRP group number that
you assign. In this case, the group number is 10 and converted to hexadecimal when
placed in the MAC address, where it becomes the 0a that you see.<br><br>

You can see this displayed with every MAC address added to the ARP cache of every router in
the HSRP group. There will be the translation from the IP address to the MAC address, as
well as the interface on which it’s located.<br><br>


<h4>HSRP Timers</h4>
<ol>
Before we get deeper into the roles that each of the routers can have in an HSRP group, I
want to define the HSRP timers for HSRP to function because they ensure communication
between the routers, and if something goes wrong, they allow the standby router to take over.
The HSRP timers include hello, hold, active, and standby.<br><br>


<li><b>Hello timer </b><br>
The hello timer is the defined interval during which each of the routers send
out Hello messages. <font color="blue">Their default interval is 3 seconds and they identify the state that each
router is in</font>. This is important because the particular state determines the specific role of each
router and, as a result, the actions each will take within the group<br><br>



<li><b>Hold timer </b><br>
The hold timer specifies the interval the standby router uses to determine
whether the active router is offline or out of communication. By default, <font color="blue">the hold timer is 10
seconds</font>, roughly three times the default for the hello timer. If one timer is changed for some
reason, I recommend using this multiplier to adjust the other timers too. By setting the hold
timer at three times the hello timer, you ensure that the standby router doesn’t take over the
active role every time there’s a short break in communication.<br><br>

<li><b>Active timer </b><br>
The active timer monitors the state of the active router. The timer resets each
time a router in the standby group receives a Hello packet from the active router. This timer
expires based on the hold time value that’s set in the corresponding field of the HSRP Hello
message.<br><br>

<p><li><b>Standby timer </b><br>
The standby timer is used to monitor the state of the standby router. The
timer resets anytime a router in the standby group receives a Hello packet from the standby
router and expires based on the hold time value that’s set in the respective Hello packet.</p>
</ol>

<h4>Large Enterprise Network Outages with FHRPs</h4>
<p>Years ago when HSRP was all the rage, and before VRRP and GLBP, enterprises used
hundreds of HSRP groups. With the hello timer set to 3 seconds and a hold time of 10
seconds, these timers worked just fine and we had great redundancy with our core routers.</p>

<p>However, as we’ve seen in the last few years and certainly will see in the future, 10
seconds is now a lifetime! Some of my customers have been complaining with the
failover time and loss of connectivity to their virtual server farm.
So lately I’ve been changing the timers to well below the defaults. Cisco had changed the
timers so you could use sub-second times for failover. Because these are multicast
packets, the overhead that is seen on a current high-speed network is almost nothing.
The hello timer is typically set to 200 msec and the hold time is 700 msec. The command is as follows:</p>

<font color="blue">(config-if)#Standby 1 timers msec 200 msec 700</font><br>
This almost ensures that not even a single packet is lost when there is an outage.<br><br>


<h4>Group Roles</h4>
<p>Each of the routers in the standby group has a specific function and role to fulfill. The three
main roles are as virtual router, active router, and standby router. Additional routers can also be included in the group.</p>

<p><font color="red">Virtual router</font> As its name implies, the virtual router is not a physical entity. It really just
defines the role that’s held by one of the physical routers. The physical router that
communicates as the virtual router is the current active router. The virtual router is nothing
more than a separate IP address and MAC address to which packets are sent.</p>

<p><font color="red">Active router</font> The active router is the physical router that receives data sent to the virtual
router address and routes it onward to its various destinations. As I mentioned, this router
accepts all the data sent to the MAC address of the virtual router in addition to the data that’s
been sent to its own physical MAC address. The active router processes the data that’s being
forwarded and will also answer any ARP requests destined for the virtual router’s IP address.</p>

<p><font color="red">Standby router</font> The standby router is the backup to the active router. Its job is to monitor
the status of the HSRP group and quickly take over packet-forwarding responsibilities if the
active router fails or loses communication. Both the active and standby routers transmit
Hello messages to inform all other routers in the group of their role and status.</p>

<p><font color="red">Other routers</font> An HSRP group can include additional routers, which are members of the
group but don’t take the primary roles of either active or standby states. These routers
monitor the Hello messages sent by the active and standby routers to ensure that an active
and standby router exists for the HSRP group that they belong to. They will forward data
that’s specifically addressed to their own IP addresses, but they will never forward data
addressed to the virtual router unless elected to the active or standby state. These routers
send “speak” messages based on the hello timer interval that informs other routers of their
position in an election.</p>


<h4>Configuration</h4>
<font color="blue">
R1(config-if)#standby <i>group-number</i> ip <i>gateway-ip</i><br>
R1(config-if)#standby <i>group-number</i> priority <i>priority-number</i><br><br>
R1#sh standby<br>
R1#sh standby <i>Interface</i><br>
R1#sh standby brief<br>
</font>


The router with the highest priority will win the election to become the active router.<br>
Default Priority: 100<br><br>


<font color="red">Settings</font><br>
group number: 0-4095<br>
priority: 0-255<br><br><br>


<font color="red">Examples</font><br>
R1#sh standby f0/0<br>


<h4>HSRP states</h4>

<font color="blue">Initial (INIT)</font>
<p>This is the state at the start. This state indicates that HSRP does not run. This state
is entered through a configuration change or when an interface first becomes available.</p>

<p><font color="blue">Learn</font> The router has not determined the virtual IP address and has not yet seen
an authenticated Hello message from the active router. In this state, the router still waits to hear from the active router.</p>

<p><font color="blue">Listen</font> The router knows the virtual IP address, but the router is neither the active router
nor the standby router. It listens for Hello messages from those routers.</p>


<p><font color="blue">Speak</font> The router sends periodic Hello messages and actively participates in the election of
the active and/or standby router. A router cannot enter speak state unless the router has the virtual IP address.</p>

<p><font color="blue">Standby</font> The router is a candidate to become the next active router and sends periodic Hello
messages. With the exclusion of transient conditions, there is, at most, one router in the group in standby state.</p>

<p><font color="blue">Active</font> The router currently forwards packets that are sent to the group virtual
MAC address. The router sends periodic Hello messages. With the exclusion of
transient conditions, there must be, at most, one router in active state in the group.</p>
