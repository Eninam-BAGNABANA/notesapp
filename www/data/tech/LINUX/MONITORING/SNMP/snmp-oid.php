<h3>Linux SNMP OIDs for CPU,Memory and Disk Statistics</h3>

<h4>CPU Statistics</h4>

Load<br>
1 minute Load: .1.3.6.1.4.1.2021.10.1.3.1<br>
5 minute Load: .1.3.6.1.4.1.2021.10.1.3.2<br>
15 minute Load: .1.3.6.1.4.1.2021.10.1.3.3<br><br>

CPU<br>
percentage of user CPU time: .1.3.6.1.4.1.2021.11.9.0<br>
raw user cpu time: .1.3.6.1.4.1.2021.11.50.0<br>
percentages of system CPU time: .1.3.6.1.4.1.2021.11.10.0<br>
raw system cpu time: .1.3.6.1.4.1.2021.11.52.0<br>
percentages of idle CPU time: .1.3.6.1.4.1.2021.11.11.0<br>
raw idle cpu time: .1.3.6.1.4.1.2021.11.53.0<br>
raw nice cpu time: .1.3.6.1.4.1.2021.11.51.0<br>

<h4>Memory Statistics</h4>

Total Swap Size: .1.3.6.1.4.1.2021.4.3.0<br>
Available Swap Space: .1.3.6.1.4.1.2021.4.4.0<br>
Total RAM in machine: .1.3.6.1.4.1.2021.4.5.0<br>
Total RAM Available: .1.3.6.1.4.1.2021.4.6.0<br>
Total RAM Free: .1.3.6.1.4.1.2021.4.11.0<br>
Total RAM Shared: .1.3.6.1.4.1.2021.4.13.0<br>
Total RAM Buffered: .1.3.6.1.4.1.2021.4.14.0<br>
Total Cached Memory: .1.3.6.1.4.1.2021.4.15.0<br>

<h4>Disk Statistics</h4>

The snmpd.conf needs to be edited. Add the following (assuming a machine with a single ‘/' partition):<br>

disk / 100000 (or)<br>

includeAllDisks 10% for all partitions and disks<br>

The OIDs are as follows<br><br>

Path where the disk is mounted: .1.3.6.1.4.1.2021.9.1.2.1<br>
Path of the device for the partition: .1.3.6.1.4.1.2021.9.1.3.1<br>
Total size of the disk/partion (kBytes): .1.3.6.1.4.1.2021.9.1.6.1<br>
Available space on the disk: .1.3.6.1.4.1.2021.9.1.7.1<br>
Used space on the disk: .1.3.6.1.4.1.2021.9.1.8.1<br>
Percentage of space used on disk: .1.3.6.1.4.1.2021.9.1.9.1<br>
Percentage of inodes used on disk: .1.3.6.1.4.1.2021.9.1.10.1<br><br>

System Uptime: .1.3.6.1.2.1.1.3.0<br>




<table border cols=1>
<th valign="top" colspan="4">Linux SNMP OID</th>
  <tr style="background-color:lightgrey;"> <th>Object Name  </th> <th>OID  </th><th> Comments </th></tr>
  
  <tr> <td valign="top">memTotalSwap.0</td>  <td valign="top">.1.3.6.1.4.1.2021.4.3.0</td>  <td valign="top">Total Swap Size</td>  </tr>
  <tr> <td>memTotalReal.0  </td>   	<td>.1.3.6.1.4.1.2021.4.5.0  </td>   	<td>Taille totale de la memoire RAM  </td>  </tr>
  <tr> <td>memAvailReal.0  </td> <td>.1.3.6.1.4.1.2021.4.6.0  </td><td>Total RAM disponible  </td></tr>
  <tr> <td>memTotalFree.0  </td> <td>.1.3.6.1.4.1.2021.4.11.0  </td><td>Free RAM  </td></tr>
  <tr> <td>  </td> <td>  </td> <td>  </td> <td>  </td>  </tr>
  
	<tr> <td valign="top"></td>  <td valign="top"></td>  <td valign="top"></td>  </tr>
	<tr> <td valign="top"></td>  <td valign="top"></td>  <td valign="top"></td>  </tr>
	<tr> <td valign="top"></td>  <td valign="top"></td>  <td valign="top"></td>  </tr>
  <tr> <td>  </td> <td>  </td> <td>  </td></tr>
  <tr> <td>  </td> <td>  </td> <td>  </td></tr>
  <tr> <td>  </td> <td>  </td> <td>  </td></tr>
</table>