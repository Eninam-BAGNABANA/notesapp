<h3>Unicast</h3>

<h4>Unicast Addresses</h4>
<p>Unicast Packets addressed to a unicast address are delivered to a single interface. <br>
For load balancing, multiple interfaces across several devices can use the same address, but we’ll call that an anycast address.</p>

There are a few different types of unicast addresses, but we don’t need to get further into that here.

<font color="green">
<ul>
<li>Global unicast addresses (2000::/3)
<li>Link-local addresses (FE80::/10)
<li>Unique local addresses (FC00::/7)
</ul></font>

<p><font color="red">Global unicast addresses (2000::/3)</font> These are your typical <font color="blue">publicly routable addresses</font>
and they’re the same as in IPv4. Global addresses start at 2000::/3.  The ISP can provide you with a minimum /48 network ID,
which in turn provides you 16-bits to create a unique 64-bit router interface address. The last 64-bits are the unique host ID.</p>


<p><font color="red">Link-local addresses (FE80::/10)</font> These are like the <font color="blue">Automatic Private IP Address (APIPA)</font>
addresses that Microsoft uses to automatically provide addresses in IPv4 in that they’re not
meant to be routed. In IPv6 they start with FE80::/10. 
Think of these addresses as handy tools that give you the ability to throw a temporary LAN together
for meetings or create a small LAN that’s not going to be routed but still needs to share and
access files and services locally.</p>

<p><font color="red">Unique local addresses (FC00::/7)</font> These addresses are also intended for nonrouting purposes
over the Internet, but they are nearly globally unique, so it’s unlikely you’ll ever have one of them overlap. 
Unique local addresses were designed to replace site-local addresses,
so they basically do almost exactly what <font color="blue">IPv4 private addresses</font> do: allow communication
throughout a site while being routable to multiple local networks. 
Site-local addresses were deprecated as of September 2004.</p>


<h4>Resume</h4>

<table border cols=1>
	<tr>
		<th valign="top" colspan="3">IPv6 Addresses</th>
	</tr>
	<tr> 
		<th valign="top">Type of Address</th>  
		<th valign="top">Address Range</th>  
		<th valign="top">Reference to IPv4</th>  
	</tr>
	<tr> <td valign="top">Global unicast addresses</td>  
		<td valign="top">2000::/3</td>  
		<td valign="top">Publicly routable addresses</td>  
	</tr>
	<tr> <td valign="top">Link-local addresses</td>  
		<td valign="top">FE80::/10</td>  
		<td valign="top">Automatic Private IP Address (APIPA)</td>  
	</tr>
	<tr> <td valign="top">Unique local addresses</td>  
		<td valign="top">FC00::/7</td>  
		<td valign="top">IPv4 private addresses</td>  
	</tr>
	
</table>
