
<h3>EIGRP Metrics</h3>
<p>Unlike many other protocols that use a single element to compare routes and select the best
possible path, EIGRP uses a combination of these four factors:</p>
<font color="green">
<ul>
<li>Bandwidth
<li>Delay
<li>Load
<li>Reliability
</ul>
</font>

<img src="/DATA/NETWORK/cisco/routing/EIGRP/eigrp-metric.png"><BR><BR>


By default, K1 = 1, K2 = 0, K3 = 1, K4 = 0, K5 = 0.<BR><BR>


Note: If K5 is set to zero, the last part of the EIGRP metric calculation formula (K5/(Reliability + K4)) is taken as 1. <BR><BR>

<p>If necessary, you can adjust the constant K values on a per-interface basis, but I would
recommend that you only do this under the direction of the Cisco Technical Assistance
Center (TAC). Metrics are tuned to change the manner in which routes are calculated. The K
values can be seen with a show ip protocols output:</p>

Delay equals the sum of all the delays of the links along the path.<BR>
<font color="blue">Delay = [Delay in 10s of microseconds] × 256</font>.<BR><BR>

Bandwidth is the lowest bandwidth of the links along the path.<BR>
<font color="blue">Bandwidth = [10000000 / (bandwidth in Kbps)] × 256</font>.<BR><BR>

By default, <font color="blue">metric = lowest bandwidth along path + sum of all delays along path</font>.<BR><BR>



<img src="/DATA/NETWORK/cisco/routing/EIGRP/eigrp-metric-simple.png"><BR><BR>


EIGRP has total 5 metrics which are the following:<BR><BR>

K1= Bandwidth (Slowest outgoing interface’s BW measured in Kbits)<BR>
K2= Load (total load of the path)<BR>
K3= Delay (Total delay of path)<BR>
K4= Reliability(Avg reliability of the path)<BR>
K5= MTU (Min MTU of the interface)<BR><BR><BR>

<table width="50%">
<tr><td><font color="blue">K</font> </td>  <td><font color="blue">Value</font></td>	    <td><font color="blue">Component</font></td>	<td><font color="blue">Description</font></td></tr>
<tr><td>K1</td>	<td>Bandwidth</td>	<td>Lowest</td>      <td>bandwidth of route</td></tr>
<tr><td>K2</td>	<td>Load</td>	    <td>Worst</td>      <td>load on route based on packet rate</td></tr>
<tr><td>K3</td>	<td>Delay</td>	    <td>Cumulative</td>  <td>interface delay of route</td></tr>
<tr><td>K4</td>	<td>Reliability</td>	<td>Worst</td>       <td>reliability of route based on keep alive</td></tr>
<tr><td>K5</td>	<td>MTU	</td>        <td>Smallest</td>    <td>MTU in path [Not used in route calculation]</td></tr>
</table>

<br><br>
<img src="/DATA/NETWORK/cisco/routing/EIGRP/eigrp-2.png"><BR><BR>
<img src="/DATA/NETWORK/cisco/routing/EIGRP/eigrp-3.png"><BR><BR>
<img src="/DATA/NETWORK/cisco/routing/EIGRP/eigrp-4.png"><BR><BR>
