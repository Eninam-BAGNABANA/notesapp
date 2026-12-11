
<h3>Types of Spanning-tree Protocols</h3>
<p>There are several varieties of spanning-tree protocols in use today:</p>

<font color="green">
<ul>
<li>Common Spanning Tree (CST) IEEE 802.1d
<li>Per-VLAN Spanning Tree+ (PVST+) Cisco
<li>Rapid Spanning Tree Protocol (RSTP) IEEE 802.1w
<li>Rapid Per-VLAN Spanning Tree+ (Rapid PVST+) Cisco
<li>Multiple Spanning Tree Protocol (MSTP) 802.1s
</ul></font>

<h4>Common Spanning Tree (CST)</h4>
IEEE Norm: <font color="blue">IEEE 802.1d</font> <br>
The original standard for bridging and STP, which is really slow but requires very little bridge resources.<br>
It’s also referred to as <font color="red">Common Spanning Tree (CST)</font>.<br><br>

<h4>Per-VLAN Spanning Tree+ (PVST+)</h4>
<font color="blue">PVST+ (Cisco default version) </font> is the Cisco proprietary enhancement for STP that provides a separate 802.1d spanning-tree instance for each VLAN. <br>
Know that this is just as slow as the CST protocol, but with it, we get to have multiple root bridges. <br>
This creates more efficiency of the links in the network, but it does use more bridge resources than CST does.<br><br>


<h4>Rapid Spanning Tree Protocol (RSTP)</h4>
IEEE Norm: <font color="blue">IEEE 802.1w</font> <br>
This iteration enhanced the
BPDU exchange and paved the way for much faster network convergence, but it still only allows for one root bridge per network like CST. <br>
The bridge resources used with RSTP are higher than CST’s but less than PVST+.<br><br>

<h4>Rapid Per-VLAN Spanning Tree+ (Rapid PVST+)</h4>
<font color="blue">Rapid PVST+</font> Cisco’s version of RSTP that also uses PVST+ and provides a separate instance of 802.1w per VLAN.<br> 
It gives us really fast convergence times and optimal traffic flow but predictably requires the most CPU and memory of all.<br><br>

<font color="red">Configuration</font><br>
<font color="blue">S2(config)#spanning-tree mode rapid-pvst</font><br><br>


<h4>Multiple Spanning Tree Protocol (MSTP)</h4>
<font color="blue">802.1s (MSTP)</font> IEEE standard that started out as Cisco propriety MISTP. Maps multiple VLANs into the same spanning-tree instance to save processing on the switch. It’s basically a spanning-tree protocol that rides on top of another spanning-tree protocol.<br><br>



<hr>





