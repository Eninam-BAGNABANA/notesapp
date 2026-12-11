
<h4>Commands</h4>
<font color="blue">S2# sh spanning-tree</font><br>
<font color="blue">S2# sh spanning-tree summary</font><br>
<font color="blue">SW1(config)#spanning-tree vlan 170 priority 32767</font>   Modify BID priority<br><br>

Switch(config)#spanning-tree vlan 1 priority 1<br>
% Bridge Priority must be in increments of 4096.<br>
% Allowed values are:<br>
  0     4096  8192  12288 16384 20480 24576 28672<br>
  32768 36864 40960 45056 49152 53248 57344 61440<br><br>


<b>Settings Display</b><br>
•	<font color="blue">show spantree <mark>vlan_id</mark></font> —Shows the current state of the spanning tree for this VLAN ID, from the perspective of the switch on which you issue the command.<br>
•	<font color="blue">show spantree summary</font> —Provides a summary of connected spanning tree ports by VLAN.<br>
•	<font color="blue">show spantree statistics</font> —Shows spanning tree statistical information.<br>
•	<font color="blue">show spantree backbonefast</font> —Displays whether the spanning tree BackboneFast Convergence feature is enabled.<br>
•	<font color="blue">show spantree blockedports</font> —Displays only the blocked ports.<br>
•	<font color="blue">show spantree portstate</font> —Determines the current spanning tree state of a Token Ring port within a spanning tree.<br>
•	<font color="blue">show spantree portvlancost</font> —Shows the path cost for the VLANs on a port.<br>
•	<font color="blue">show spantree uplinkfast</font> —Shows the UplinkFast settings.<br><br>


S2(config)#spanning-tree mode rapid-pvst<br><br>