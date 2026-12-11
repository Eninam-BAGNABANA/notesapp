<h3>Multilink PPP (MLP)</h3>

There are many load-balancing mechanisms available, but this one is free for use on serial
WAN links! It provides multivendor support and is specified in RFC 1990, which details the fragmentation and packet sequencing specifications.<br><br>

You can use MLP to connect your home network to an Internet service provider using two traditional modems or to connect a company via two leased lines.<br><br>

<p>The MLP feature provides a load-balancing functionality over multiple WAN links while
allowing for multivendor interoperability. It offers support for packet fragmentation, proper
sequencing, and load calculation on both inbound and outbound traffic.</p>

<p><font color="blue">MLP allows packets to be fragmented and then sent simultaneously over multiple point-topoint
links to the same remote address. It can work over synchronous and asynchronous serial types.</font></p>

<p>MLP combines multiple physical links into a logical link called an MLP bundle, which is
essentially a single, virtual interface that connects to the remote router. None of the links
inside the bundle have any knowledge about the traffic on the other links</p>




The MLP over serial interfaces feature provides us with the following benefits:<br>

<p>Load balancing MLP provides bandwidth on demand, utilizing load balancing on up to 10
links and can even calculate the load on traffic between specific sites. You don’t actually need
to make all links the same bandwidth, but doing so is recommended. Another key MLP
advantage is that it splits packets and fragments across all links, which reduces latency across
the WAN.</p>

Increased redundancy This one is pretty straightforward… If a link fails, the others will
still transmit and receive.<br><br>

<p>Link fragmentation and interleaving The fragmentation mechanism in MLP works by
fragmenting large packets, then sending the packet fragments over the multiple point-topoint
links. Smaller real-time packets are not fragmented. So interleaving basically means
real-time packets can be sent in between sending the fragmented, non-real-time packets,
which helps reduce delay on the lines. So let’s configure MLP now to get a good feel for how
it actually works now.</p>


<h4>Configuring MLP</h4>

<p>But first, I want you to study the configuration of the two serial interfaces on the Corp router that we’re going to use for making our bundle:</p>

<font color="blue">Corp#show interfaces Serial0/0</font><br>
Serial0/0 is up, line protocol is up<br>
Hardware is M4T<br>
Internet address is 172.16.10.1/30<br>
MTU 1500 bytes, BW 1544 Kbit/sec, DLY 20000 usec,<br>
reliability 255/255, txload 1/255, rxload 1/255<br>
Encapsulation PPP, LCP Open<br>
Open: IPCP, CDPCP, crc 16, loopback not set<br><br>

<font color="blue">Corp#show interfaces Serial1/1</font><br>
Serial1/1 is up, line protocol is up<br>
Hardware is M4T<br>
Internet address is 172.16.10.9/30<br>
MTU 1500 bytes, BW 1544 Kbit/sec, DLY 20000 usec,<br>
reliability 255/255, txload 1/255, rxload 1/255<br>
Encapsulation PPP, LCP Open<br>
Open: IPCP, CDPCP, crc 16, loopback not set<br><br>


<p>Did you notice that each serial connection is on a different subnet (they have to be) and that the encapsulation is PPP?<br>
When you configure MLP, you must first remove your IP addresses off your physical
interface. Then, you configure a multilink bundle by creating a multilink interface on both
sides of the link. After that, you assign an IP address to this multilink interface, which
effectively restricts a physical link so that it can only join the designated multilink group interface.<br>
So first I’m going to remove the IP addresses from the physical interfaces that I’m going to include in my PPP bundle.</p>

<font color="blue">
Corp#config t<br>
Corp(config)#int Serial0/0<br>
Corp(config-if)#no ip address<br>
Corp(config-if)#int Serial1/1<br>
Corp(config-if)#no ip address<br>
Corp(config-if)#end<br>
Corp#<br>
SF#config t<br>
SF(config)#int Serial0/0<br>
SF(config-if)#no ip address<br>
SF(config-if)#int Serial0/1<br>
SF(config-if)#no ip address<br>
SF(config-if)#end<br>
SF#<br>
</font>
Now we create the multilink interface on each side of the link and the MLP commands to enable the bundle.<br><br>

<font color="blue">
Corp#config t<br>
Corp(config)#interface Multilink1<br>
Corp(config-if)#ip address 10.1.1.1 255.255.255.0<br>
Corp(config-if)#ppp multilink<br>
Corp(config-if)#ppp multilink group 1<br>
Corp(config-if)#end<br>
SF#config t<br>
SF(config)#interface Multilink1<br>
SF(config-if)#ip address 10.1.1.2 255.255.255.0<br>
SF(config-if)#ppp multilink<br>
SF(config-if)#ppp multilink group 1<br>
SF(config-if)#exit<br>
</font>

<p>We can see that a link joins an MLP bundle only if it negotiates to use the bundle when a
connection is established and the identification information that has been exchanged matches the info for an existing bundle.<br>
When you configure the ppp multilink group command on a link, that link won’t be allowed to join any bundle other than the indicated group interface.</p>



<h4>Verifying MLP</h4>
To verify that your bundle is up and running, just use the show ppp multilink and show interfaces multilink1 commands:<br>

<font color="blue">Corp#show ppp multilink</font><br>
Multilink1<br>
Bundle name: Corp<br>
Remote Endpoint Discriminator: [1] SF<br>
Local Endpoint Discriminator: [1] Corp<br>
Bundle up for 02:12:05, total bandwidth 4188, load 1/255<br>
Receive buffer limit 24000 bytes, frag timeout 1000 ms<br>
0/0 fragments/bytes in reassembly list<br>
0 lost fragments, 53 reordered<br>
0/0 discarded fragments/bytes, 0 lost received<br>
0x56E received sequence, 0x572 sent sequence<br>
Member links: 2 active, 0 inactive (max 255, min not set)<br>
Se0/1, since 01:32:05<br>
Se1/2, since 01:31:31<br>
No inactive multilink interfaces<br>

<p>We can see that the physical interfaces, Se0/1 and Se1/1, are members of the logical interface
bundle Multilink 1. So now we’ll verify the status of the interface Multilink1 on the Corp router:</p>

<font color="blue">Corp#show int Multilink1</font><br>
Multilink1 is up, line protocol is up<br>
Hardware is multilink group interface<br>
Internet address is 10.1.1.1/24<br>
MTU 1500 bytes, BW 1544 Kbit/sec, DLY 20000 usec,<br>
reliability 255/255, txload 1/255, rxload 1/255<br>
Encapsulation PPP, LCP Open, multilink Open<br>
Open: IPCP, CDPCP, loopback not set<br>
Keepalive set (10 sec)<br>
[output cut]<br>