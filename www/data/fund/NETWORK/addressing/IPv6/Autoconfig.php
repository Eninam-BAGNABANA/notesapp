
<h3>Stateless Autoconfiguration (eui-64)</h3>

<p>Autoconfiguration is an especially useful solution because it allows devices on a network to
address themselves with a <font color="blue">link-local unicast address</font> as well as with a <font color="blue">global unicast address</font>.
This process happens through first learning the prefix information from the router and then
appending the device’s own interface address as the interface ID. But where does it get that
interface ID? Well, you know every device on an Ethernet network has a physical MAC
address, which is exactly what’s used for the interface ID. But since the interface ID in an
IPv6 address is 64 bits in length and a MAC address is only 48 bits, where do the extra 16 bits
come from? The MAC address is padded in the middle with the extra bits—it’s padded with FFFE.</p>

For example, let’s say I have a device with a MAC address that looks like this:<br>
0060:d673:1987. After it’s been padded, it would look like this: 0260:d6FF:FE73:1987<br><br>

<h4>Steps</h4>
<font color="green">
<ol>
<li>Identify mac address (Form 8 bits x 6)
<li>Rewrite mac address in second form (16 bits x 3)
<li>Insert FF:FE in the middle
<li>Convert 16 First bits in binary
<li>Invert 7<sup>th</sup> bit (0 to 1 or 1 to 0)
<li>Rewrite address in Hexadecimal
</ol></font>


Example<br>

ab:cd:ef:gh:kl:xy (mac address)<br>
abcd.efgh.klxy (mac address: other form of writing)<br>
abcd:ef<b>FF:FE</b>gh:klxy <br>
convert abcd in binary and invert 7<sup>th</sup> bit <br><br>


<p>So where did that 2 in the beginning of the address come from? Another good question. 
You see that part of the process of padding, called modified EUI-64 format, changes a bit to
specify if the address is locally unique or globally unique. And the bit that gets changed is the 7th bit in the address.</p>


<p>The reason for modifying the U/L bit is that, when using manually assigned addresses on an
interface, it means you can simply assign the address 2001:db8:1:9::1/64 instead of the much
longer 2001:db8:1:9:0200::1/64. Also, if you are going to manually assign a link-local address,
you can assign the short address fe80::1 instead of the long fe80::0200:0:0:1 or
fe80:0:0:0:0200::1. So, even though at first glance it seems the IETF made this harder for
you to simply understand IPv6 addressing by flipping the 7th bit, in reality this made
addressing much simpler. Also, since most people don’t typically override the burned-in
address, the U/L bit is a 0, which means that you’ll see this inverted to a 1 most of the time.
But because you’re studying the Cisco exam objectives, you’ll need to look at inverting it both ways.</p>




Here are a few examples:<br>
MAC address <font color="blue">0090:2716:fd0f</font><br>
IPv6 EUI-64 address: <font color="red">2001:0db8:0:1:</font><font color="blue">0290:27ff:fe16:fd0f</font><br><br>

MAC address <font color="blue">aa12:bcbc:1234</font><br>
IPv6 EUI-64 address: <font color="red">2001:0db8:0:1:</font><font color="blue">a812:bcff:febc:1234</font><br>
10101010 represents the first 8 bits of the MAC address (aa), which when inverting the
7th bit becomes 10101000. The answer becomes A8. <br><br>

MAC address <font color="blue">0c0c:dede:1234</font><br>
IPv6 EUI-64 address: <font color="red">2001:0db8:0:1:</font><font color="blue">0e0c:deff:fede:1234</font><br>
0c is 00001100 in the first 8 bits of the MAC address, which then becomes 00001110
when flipping the 7th bit. The answer is then 0e. <br><br>

MAC address <font color="blue">0b34:ba12:1234</font><br>
IPv6 EUI-64 address: <font color="red">2001:0db8:0:1:</font><font color="blue">0934:baff:fe12:1234</font><br>
0b in binary is 00001011, the first 8 bits of the MAC address, which then becomes
00001001. The answer is 09.<br>









