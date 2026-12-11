<h3>Anycast</h3>


<h4>Anycast</h4>

<p><font color="red">Anycast</font> Like multicast addresses, an anycast address identifies multiple interfaces on multiple devices. 
But there’s a big difference: the anycast packet is delivered to only one device—actually, to the closest one it finds defined in terms of routing distance.</p> 

<p>This address is special because <font color="blue">you can apply a single address to more than one host</font>. 
These are referred to as “<font color="red">one-to-nearest</font>” addresses.</p>

<p><font color="blue">Anycast addresses are typically only configured on routers, never hosts, and a source address could never be an anycast address.</font>
Of note is that the IETF did reserve the top 128 addresses for each /64 for use with anycast addresses.
You’re probably wondering if there are any special, reserved addresses in IPv6 because you know they’re there in IPv4.</p>


<font color="blue">Anycast</font> communication allows the same address to be placed on more than one device so that when traffic is sent to the device service addressed <br>
in this way, it’s routed to the nearest host that shares the same address. And this is just the beginning—we’ll get into the various types of communication later in the section called, “Address Types.”<br><br>