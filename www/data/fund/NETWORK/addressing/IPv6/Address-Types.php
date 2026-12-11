<h3>Types of IPv6 Addresses</h3>

Il exsite 3 catégories d' adresses

<font color="green">
<ul>
<li>Unicast
<li>Multicast
<li>Anycast
</ul></font>

<h4>Particularities</h4>

■  There’s no such thing as a broadcast in IPv6 because it uses multicast traffic instead.<br><br> 

■ And there are two other types of communications as well:  unicast,which is the same as it is in IPv4, and a new type called anycast.<br><br>

<p>We’re all familiar with IPv4’s unicast, broadcast, and multicast addresses that basically
define who or at least how many other devices we’re talking to. But as I mentioned, IPv6
modifies that trio and introduces the anycast. Broadcasts, as we know them, have been
eliminated in IPv6 because of their cumbersome inefficiency and basic tendency to drive us insane!</p>

So let’s find out what each of these types of IPv6 addressing and communication methods do for us:<br>




<h3>Special IPv6 addresses</h3>

<font color="blue">0:0:0:0:0:0:0:0</font> Equals "::" . This is the equivalent of IPv4’s 0.0.0.0 and is typically<br>
the source address of a host before the host receives an IP address when you’re using DHCP-driven stateful configuration.<br><br>
<font color="blue">0:0:0:0:0:0:0:1</font> Equals "::1" . The equivalent of 127.0.0.1 in IPv4.<br>
<font color="blue">0:0:0:0:0:0:192.168.100.1</font> This is how an IPv4 address would be written in a mixed IPv6/IPv4 network environment.<br><br><br>


<font color="blue">2000::/3</font> The global unicast address range.<br>
<font color="blue">2001:0DB8::/32</font> Also reserved for examples and documentation.<br>
<font color="blue">2002::/16</font> Used with 6-to-4 tunneling, which is an IPv4-to-IPv6 transition system. <br>
The structure allows IPv6 packets to be transmitted over an IPv4 network without the need to configure explicit tunnels.<br><br>


<font color="blue">FC00::/7</font> The unique local unicast range.<br>
<font color="blue">FE80::/10</font> The link-local unicast range.<br>
<font color="blue">FF00::/8</font> The multicast range.<br>
<font color="blue">3FFF:FFFF::/32</font> Reserved for examples and documentation.<br>

