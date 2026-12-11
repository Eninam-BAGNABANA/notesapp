<h3>Dynamic Host Configuration Protocol (DHCP)</h3>


<table><tr>
<td valign="top"><img src="/front/pics/network/dhcp-01.jpg"><br></td>

<td valign="top">
<p>Dynamic Host Configuration Protocol (DHCP) assigns IP addresses to hosts. It allows for easier administration and works well in small to very large network environments. Many types of hardware can be used as a DHCP server.</p>


<h4>DHCP Ports</h4>
UDP port number <font color="blue">67</font> is the destination port of a server.<br>
UDP port number <font color="blue">68</font> is used by the client. <br><br>
</td>

</tr></table>

<h4>DHCP Operations</h4>

<table><tr><td valign="top">

DHCP operations fall into four phases: 
<font color="green">
<ul>
<li>DHCP discovery
<li>DHCP offer
<li>DHCP request
<li>DHCP acknowledgement
</ul>
</font></td>

<td valign="top"><img src="/front/pics/network/dhcp-02.png"><br></td>

</tr></table>




<hr><?php  include ($dbnet."addressing/DHCP/dhcp-ops.php");  ?>