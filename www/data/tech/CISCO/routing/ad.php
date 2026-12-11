<h3>Administrative distance (AD)</h3>

<p>Administrative distance (AD) is the trustworthiness (or preference) of the route source. OSPF has a default administrative distance of 110. As shown in the table below, OSPF is preferred over IS-IS and RIP.</p>


<table>
<tr><td>Route Source</td>	<td>Administrative Distance</td></tr>
<tr><td>Connected</td>	    <td>0</td></tr>
<tr><td>Static</td>	        <td>1</td></tr>
<tr><td>Internal EIGRP</td>	<td>90</td></tr>
<tr><td>OSPF</td>	        <td>110</td></tr>
<tr><td>RIP</td>	        <td>120</td></tr>
<tr><td></td>	<td></td></tr>
<tr><td></td>	<td></td></tr>
<tr><td></td>	<td></td></tr>
<tr><td></td>	<td></td></tr>
</table>

<hr>
EIGRP summary route	5<br>
External BGP	20<br>
Internal BGP	90<br>
IGRP	100<br>
IS-IS	115<br>
	<br>
External EIGRP	170<br>
Internal BGP	200<br>