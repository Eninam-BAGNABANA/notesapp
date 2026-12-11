<h1>Chapter 21: Wide Area Networks</h1>


<hr>
<h3>Sommaire</h3>
<font color="green">
<ul>
<li>Introduction
<li>WAN Topologies
<li>WAN Terms
<li>WAN Connection Bandwidth
<li>WAN Connection Types
<li>WAN Support
<li>Multilink PPP (MLP)
<li>Cisco Intelligent WAN (IWAN)
<li>Virtual Private Network (VPN)
<li>Generic Routing Encapsulation (GRE)
<li>Border Gateway Protocol (BGP)
</ul>
</font>

<hr><h2>Introduction</h2>

The Cisco IOS supports a ton of different wide area network (WAN) protocols that help you extend your local LANs to other LANs at remote sites.<br><br>


We’ll also delve into how to implement and configure High-Level Data-Link Control (HDLC),
and Point-to-Point Protocol (PPP). I’ll describe 
Point-to-Point Protocol over Ethernet (PPPoE), cable, 
digital subscriber line (DSL), 
MultiProtocol Label Switching (MPLS), and
Metro Ethernet plus last mile and long-range WAN technologies. 

I’ll also introduce you to
WAN security concepts, tunneling, virtual private networks (VPNs) and how to create a
tunnel using GRE (Generic Routing Encapsulation). Finally, I’ll close the chapter with a
discussion on Border Gateway Protocol (BGP) and how to configure External BGP.<br><br>


Let’s begin exploring WAN basics by asking, what’s the difference between a wide area
network (WAN) and a local area network (LAN)? Clearly there’s the distance factor, but
modern wireless LANs can cover some serious turf, so there’s more to it than that. What
about bandwidth? Here again, some really big pipes can be had for a price in many places, so that’s not it either. What’s the answer we’re looking for?<br><br>


A major distinction between a WAN and a LAN is that while you generally own a LAN
infrastructure, you usually lease a WAN infrastructure from a service provider. And to be
honest, modern technologies even blur this characteristic somewhat, but it still fits neatly into the context of Cisco’s exam objectives!<br><br>


There are several reasons why WANs are necessary in corporate environments today.
LAN technologies provide amazing speeds (10/40/100 Gbps is now common) and at a great bang for your buck! But these type of solutions can only work well in relatively small geographic areas. 
You still need WANs in a communications environment because some business needs require connections to remote sites for many reasons, including the following:

<ul>
<li>People in the regional or branch offices of an organization need to be able to communicate and share data.
<li>Organizations often want to share information with other organizations across large distances.
<li>Employees who travel on company business frequently need to access information that resides on their corporate networks.
</ul>


Here are three major characteristics of WANs:
<ul>
<li>WANs generally connect devices that are separated by a broader geographic area than a LAN can serve.
<li>WANs use the services of carriers such as telcos, cable companies, satellite systems, and network providers.
<li>WANs use serial connections of various types to provide access to bandwidth over large geographic areas.
</ul>



<hr><?php include($fsrootnotes."notes/network/wan/topologies.php"); ?>
<hr><?php include($fsrootnotes."notes/network/wan/terms.php"); ?>
<hr><?php include($fsrootnotes."notes/network/wan/connection-bandwidth.php"); ?>
<hr><?php include($fsrootnotes."notes/network/wan/connection-types.php"); ?>
<hr><?php include($fsrootnotes."notes/cisco/wan/support.php"); ?>
<hr><?php include($fsrootnotes."notes/cisco/wan/mlp.php"); ?>
<hr><?php include($fsrootnotes."notes/cisco/wan/iwan.php"); ?>
<hr><?php include($fsrootnotes."notes/cisco/wan/vpn.php"); ?>
<hr><?php include($fsrootnotes."cisco/wan/gre.php"); ?>
<hr><?php include($fsrootnotes."notes/cisco/wan/bgp.php"); ?>



