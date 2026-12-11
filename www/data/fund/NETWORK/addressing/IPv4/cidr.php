<h3>Classless Inter-Domain Routing (CIDR) </h3>

<p>It’s basically the method that Internet service providers (ISPs) use to allocate a number of addresses to a company, a home—their customers</p>


<p>CIDR is the short for Classless Inter-Domain Routing, an IP addressing scheme that replaces the older system based on classes A, B, and C. A single IP address can be used to designate many unique IP addresses with CIDR. A CIDR IP address looks like a normal IP address except that it ends with a slash followed by a number, called the IP network prefix. CIDR addresses reduce the size of routing tables and make more IP addresses available within organizations.</p>



<h4>CIDR notation of Subnet mask</h4>

Example:<br>
Subnet mask: 255.0.0.0<br>
CIDR Valiue: /8<br>


CIDR to IP Range
CIDR 192.168.3.56/8
Result
<ul>
<li>CIDR Range	192.168.3.56/8
<li>Netmask	255.0.0.0
<li>Widlcard Bits	0.255.255.255
<li>First IP	192.0.0.0
<li>Last IP	192.255.255.255
<li>Total Host	16777216
</ul>


CIDR 
192.168.3.56/13
Result
<ul>
<li>CIDR Range	192.168.3.56/13
<li>Netmask	255.248.0.0
<li>Widlcard Bits	0.7.255.255
<li>First IP	192.168.0.0
<li>Last IP	192.175.255.255
<li>Total Host	524288
</ul>

CIDR 
192.168.3.56/12
Result
<ul>
<li>CIDR Range	192.168.3.56/12
<li>Netmask	255.240.0.0
<li>Widlcard Bits	0.15.255.255
<li>First IP	192.160.0.0
<li>Last IP	192.175.255.255
<li>Total Host	1048576
</ul>



