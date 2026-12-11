<h3>Cisco Discovery Protocol (CDP)</h3>


<p>Le protocole CDP – Cisco Discovery Protocol – permet de visualiser ses voisins directement branchés comme des switchs, des routeurs, des bornes Wifi… tant que ce sont des équipements Cisco car c’est un protocole propriétaire. 
En tapant « show cdp neighbors », on récupère le nom des voisins et les ports local et distant par lequel les voisins sont connectés.</p>


<font color="blue">Router#sh cdp neighbors</font><br>
Capability Codes: R - Router, T - Trans Bridge, B - Source Route Bridge<br>
S - Switch, H - Host, I - IGMP, r - Repeater, P - Phone<br>
Device ID Local Intrfce Holdtme Capability Platform Port ID<br>
Switch Fas 0/0 171 S 2960 Fas 0/2<br><br>



You can see in the example that the NTP client in SF is not synchronized with the server by using the show ntp status command. The stratum value is a number from 1 to 15, and a lower stratum value indicates a higher NTP priority; 16 means there is no clocking received.
There are many other configurations of an NTP client that are available, such as authentication of NTP so a router or switch isn’t fooled into changing the time of an attack, for example.

<h4>Using Cisco Discovery Protocol (CDP)</h4>
<p>Cisco Discovery Protocol (CDP) is a proprietary protocol designed by Cisco to help administrators collect information about locally attached devices. Armed with CDP, you can gather hardware and protocol information about neighbor devices, which is crucial information to have when troubleshooting and documenting the network.
Let’s start by exploring the CDP timer and CDP commands we’ll need to verify our network.</p>

<h4>Getting CDP Timers and Holdtime Information</h4>
<p>The show cdp command (sh cdp for short) gives you information about two CDP global parameters that can be configured on Cisco devices:</p>

<font color="blue">Router#sh cdp</font><br>
Global CDP information:<br>
Sending CDP packets every 60 seconds<br>
Sending a holdtime value of 180 seconds<br>
Sending CDPv2 advertisements is enabled<br><br>


<font color="red">CDP timer</font> delimits how often CDP packets are transmitted out all active interfaces.<br>
<font color="red">CDP holdtime</font> delimits the amount of time that the device will hold packets received from neighbor devices.<br><br>

Both Cisco routers and switches use the same parameters. Check out Figure 7.5 to see
how CDP works within a switched network that I set up for my switching labs in this book.<br><br>


change the CDP update frequency<br><br>
Router(config)#cdp timer ?<br>
<5-900> Rate at which CDP packets are sent (in sec)<br>
Router(config)#cdp timer 90<br><br>



<h4>Other Configurations</h4>

<font color="red">Router(config-if)# </font><font color="blue">no cdp enable</font> Disable CDP on Interface<br><br>

<font color="red">Example</font><br>
Router# config terminal<br>
Router(config)# interface TenGigabitEthernet4/1<br>
Router(config)# no cdp enable<br><br>


<font color="red">Router(config)# </font><font color="blue">cdp run</font> Enable CDP on Cisco Device<br><br>
<font color="red">Router(config)# </font><font color="blue">no cdp run</font> Disable CDP on Cisco Device<br><br>
