
<h1>Chap 03 Implementing networking</h1>

<hr><h2>Sommaire</h2>
<font color="green">
Lesson 1: Homegroups, workgroups, and domains<br>
Lesson 2: Configuring IPv4 network connectivity<br>
Lesson 3: Configuring IPv6 network connectivity<br>
Lesson 4: Implementing network connection<br>
Lesson 5: Troubleshooting network connectivity<br>
Lesson 6: Implementing wireless network connectivity<br>
</font>


<hr><h2>Lesson 1: Homegroups, workgroups, and domains</h2><br>

<b>Homegroups, workgroups, and domains</b>
When you have several Windows 10 computers or devices, you can join them together on a network to share resources and peripherals. 
You can use homegroups, workgroups, and domains to join your computers.<br><br>


<b>Computer names</b><br>
Before you can join your computers together in a homegroup, workgroup, or domain, you must configure the computer with a unique name.
You can change your computer name from Settings. Click System, and then click About. 
In the details pane, click Rename PC. Enter the new name, and then click Next. You are prompted to restart your computer.<br><br>

<b>Configure a homegroup</b><br>
A homegroup is a simple password-protected filesharing and resource-sharing group of computers. <br>
When you create or join a homegroup, you can share the following:<br>
Pictures<br>
Videos<br>
Music<br>
Documents<br>
Printers & Devices<br><br>


To create a homegroup, in Network and Sharing Center, click HomeGroup, and then click Create a homegroup. You are then provided with a password.
You must use this password when you want to access the shared resources on other homegroup computers. 
Therefore, security in a homegroup is based on a shared password, which is convenient, but not very secure.<br><br>
 
Note: <br>
To create or join a homegroup, you must set your network location profile to private.
A computer running Windows 10 Enterprise cannot create a homegroup. However, you can configure it to join a homegroup.<br><br>

<b>What is a workgroup?</b><br>
A workgroup is a small collection of computer devices that can share resources. However, setup and sharing resources in a workgroup requires significantly more administrative effort than in a homegroup. Unlike a domain, there is no centralization of user accounts and related security policies and settings.
You can also describe a workgroup as a peer-to-peer network, in which each device has its own set of user and group accounts, its own security policy, and its own resources that you can share with others.<br><br>
 
To establish a workgroup, you must define the workgroup name. You must do this on each computer that will be part of the workgroup. To define the workgroup, you must use the following procedure:
1. Open Control Panel.
2. Click System and Security, and then click System.
3. Click Change settings.
4. Click Change, in the Computer Name/Domain Changes dialog box, in the Workgroup text box, type the name of the workgroup, and then click OK.
5. When prompted, restart your computer.<br><br>



Note: A computer can belong to either a workgroup or a domain, but not to both.<br>
However, a computer can belong to a workgroup and a homegroup simultaneously.<br><br>


After you have defined the workgroup name, you must configure all your other devices to use the same workgroup name. 
This makes browsing for network resources easy. Next, you must set up user accounts on each computer. 
This step is necessary because there is no centralization of user accounts in a workgroup. 
When users map a network drive to a folder that you have shared on your computer, they must provide credentials to connect to the resource; the sharing computer stores these credentials.<br><br>


<b>What is a domain?</b><br>
An AD DS domain is also a collection of resource sharing computers with some characteristics<br>

You can add a computer to an AD DS domain. The computer can belong to one AD DS domain only.
When you add the computer to the domain, it no longer belongs to a workgroup.<br><br>
 
Note: If your Windows 10 computer belongs to a domain, you cannot create or join a homegroup.<br>



<hr><h2>Lesson 2: Configuring IPv4 network connectivity</h2><br>

Configuring IPv4 network connectivity
 
<?php include("notes/network/addressing/ipv4.php") ?>


<hr><h2>Lesson 3: Configuring IPv6 network connectivity</h2><br>
<hr><h2>Lesson 4: Implementing network connection</h2><br><br>

<b>Static configuration</b><br>
You can configure static IPv4 configuration manually for each of your network’s computers. 
When you perform IPv4 configuration, you must configure:<br>
<ul>
<li>The IPv4 address<br>
<li>The subnet mask<br>
<li>The default gateway<br>
<li>The Domain Name System (DNS) server<br><br>
</ul>
 
Static configuration requires that you visit each computer and input the IPv4 configuration. 
This method of computer management is time-consuming if your network has more than 10 to 12 computers. 
Additionally, making many manual configurations heightens the risk of mistakes.<br><br>


<b>DHCPv4</b><br>
DHCPv4 enables you to assign IPv4 configurations automatically for a large number of computers without having to assign each one individually. 
The DHCP service receives requests for IPv4 configuration from computers that you configure to obtain an IPv4 address automatically. <br><br>



<b>Implementing name resolution</b><br>
 
Windows 10 devices communicate over a network by using names in place of IP addresses. 
Devices use name resolution to find an IP address that corresponds to a name, such as a host name. 
This lesson focuses on different types of computer names and the methods to resolve them.<br><br>


Domain Name System<br>
 
Local file for name resolution<br>
<font color="blue">%systemroot%\System32\drivers\etc\hosts</font><br>



<hr><h2>Lesson 5: Troubleshooting network connectivity</h2><br>

Tools for troubleshooting network settings<br>

<?php include ("notes/network/commands.php"); ?>


Explore<br>
Network and Sharing Center<br>



<hr><h2>Lesson 6: Implementing wireless network connectivity</h2><br>

<?php include("notes/network/wireless/norm.php"); ?>