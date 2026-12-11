<h3>Generic Routing Encapsulation (GRE)</h3>

<p>Generic Routing Encapsulation (GRE) is a tunneling protocol developed by Cisco Systems that can encapsulate a wide variety of network layer protocols inside virtual point-to-point links or point-to-multipoint links over an Internet Protocol network.</p>


<h4>GRE TUNNELS</h4>
<p>Generic Routing Encapsulation (GRE) is a tunneling protocol that can encapsulate many protocols inside IP tunnels. Some examples would be routing protocols such as EIGRP and OSPF and the routed protocol IPv6.</p>


<img src="/DATA/NETWORK/cisco/wan/gre-pic-1.png"><br><br>


A GRE tunnel interface supports a header for each of the following:<br>
<font color="green">
-	A passenger protocol or encapsulated protocols like IP or IPv6, which is the protocol being encapsulated by GRE<br>
-	GRE encapsulation protocol<br>
-	A transport delivery protocol, typically IP.<br><br>
</font>

GRE tunnels have the following characteristics:<br>
<font color="green">
-	GRE uses a protocol-type field in the GRE header so any layer 3 protocol can be used through the tunnel.<br>
-	GRE is stateless and has no flow control.<br>
-	GRE offers no security.<br>
-	GRE creates additional overhead for tunneled packets—at least 24 bytes.<br><br>
</font>

CONFIGURING GRE TUNNELS<br>
Let’s take a look at how to bring up a simple GRE tunnel.<br><br>

<img src="/DATA/NETWORK/cisco/wan/gre-pic-2.png"><br><br>



First, we need to make the logical tunnel with the interface tunnel number command<br><br>

Corp( config) #int s0/0/0<br>
Corp( config-if) #ip address 63.1.1.1 255.255.255.252<br>
Corp( config) #int tunnel 0<br><br>

Once we have configured our interface and created the logical tunnel, we need to configure the mode and then the transport protocol.<br><br>

Corp( config-if) #tunnel mode gre ip<br><br>

Now that we’ve created the tunnel interface, the type, and the transport protocol, we must configure our IP addresses for use inside of the tunnel.<br><br>

Corp( config-if) #ip address 192.168.10.1 255.255.255.0 <br>
Corp( config-if) #tunnel source 63.1.1.1<br>
Corp( config-if) #tunnel destination 63.1.1.2<br>
Corp#sho run interface tunnel 0<br><br>


Now let’s configure the other end of the serial link and watch the tunnel pop up!<br>
SF( config) #int s0/0/0<br>
SF( config-if) #ip address 63.1.1.2 255.255.255.252<br>
SF( config-if) #int tunnel 0<br>
SF( config-if) #ip address 192.168.10.2 255.255.255.0<br>
SF( config-if) #tunnel source 63.1.1.2<br>
SF( config-if) #tunnel destination 63.1.1.1<br><br>


VERIFYING GRP TUNNELS<br>
Corp#sh ip int brief<br>
Corp#sh int tun 0<br>
Corp#sh ip route<br><br>

R1(config)#int tunnel ?<br>
  <0-2147483647>  Tunnel interface number