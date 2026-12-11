<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h2>EXERCICE EXAM Sim</h2>


Refer to the topology below and answer the questions.<br>

<img src="/courses/ccna/exam-labs/exam-lab-01/1.jpg"><br>

For your reference, the configurations of these three routers are posted below (unnecessary lines are omitted)<br><br><br>
<hr>
<table>
<tr>
<td valign=top>

R1#show running-config<br>
!<br>
interface Loopback0<br>
 ip address 192.168.250.1 255.255.255.255<br>
!<br>
interface Ethernet0/0<br>
 description Link to ISP<br>
 ip address 209.165.200.225 255.255.255.224<br>
 ip nat inside<br>
 ip virtual-reassembly in<br>
!<br>
interface Ethernet0/1<br>
 description Link to Server 1<br>
 ip address 172.16.200.1 255.255.255.0<br>
 ip nat outside<br>
 ip virtual-reassembly in<br>
!<br>
interface Ethernet0/2<br>
 description Link to R2<br>
 ip address 192.168.10.1 255.255.255.252<br>
 ip nat outside<br>
 ip virtual-reassembly in<br>
!<br>
router rip<br>
 version 2<br>
 network 172.16.0.0<br>
 network 192.168.10.0<br>
 network 192.168.250.0<br>
 default-information originate<br>
 no auto-summary<br>
!<br>
ip nat inside source list LOCAL interface Ethernet0/0 overload<br>
ip route 0.0.0.0 0.0.0.0 209.165.200.226<br>
!<br>
ip access-list standard LOCAL<br>
 permit 10.0.0.0 0.255.255.255<br>
 permit 172.16.0.0 0.0.255.255<br>
 permit 192.168.0.0 0.0.255.255<br>
!<br>
ntp server 209.165.200.226<br>
!<br>
end<br>

</td>
<td valign=top>

R2#show running-config<br>
!<br>
ip dhcp excluded-address 192.168.20.1<br>
!<br>
ip dhcp pool DHCPASSIGN3<br>
 network 192.168.20.0 255.255.255.252<br>
!<br>
interface Loopback0<br>
 ip address 192.168.250.2 255.255.255.255<br>
!<br>
interface Ethernet0/0<br>
 description Link to R3<br>
 ip address 192.168.20.1 255.255.255.252<br>
!<br>
interface Ethernet0/2<br>
 description Link to R1<br>
 ip address 192.168.10.2 255.255.255.252<br>
 ip access-group SERVER1BLOCK in<br>
!<br>
interface Ethernet0/3<br>
 description Link to LAN<br>
 ip address 10.100.20.1 255.255.255.0<br>
!<br>
router rip<br>
 version 2<br>
 network 10.0.0.0<br>
 network 192.168.10.0<br>
 network 192.168.20.0<br>
 network 192.168.250.0<br>
!<br>
ip access-list standard SERVER1BLOCK<br>
 deny   172.16.200.0 0.0.0.255<br>
 permit any<br>
!<br>
ntp server 192.168.100.1<br>
!<br>
end<br>
</td>
<td valign=top>

R3#show running-config<br>
!<br>
interface Loopback0<br>
 ip address 192.168.250.3 255.255.255.255<br>
!<br>
interface Ethernet0/0<br>
 description Link to LAN<br>
 ip address 10.100.10.1 255.255.255.0<br>
!<br>
interface Ethernet0/1<br>
 description Link to R2<br>
 no ip address<br>
!<br>
interface Ethernet0/2<br>
 description Link to Server2<br>
 ip address 10.100.11.1 255.255.255.0<br>
!<br>
router rip<br>
 version 2<br>
 network 10.0.0.0<br>
 network 192.168.20.0<br>
 no auto-summary<br>
!<br>
end<br>
</td>
</tr>
</table>

<br><br>
<hr>
<b>Question 1</b><br>
Examine the DHCP configuration between R2 and R3, R2 is configured as the DHCP server and R3 as the client. What is the reason R3 is not receiving the IP address via DHCP?<br>
<font color="blue">
A. On R3, DHCP is not enabled on the interface that is connected to R2.<br>
B. On R3, the interface that is connected to R2 is in shutdown condition.<br>
C. On R2, the interface that is connected to R3 is in shutdown condition.<br>
D. On R2, the network statement in the DHCP pool configuration is incorrectly configured.<br><br>
</font>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Answer: A<br>
Explanation<br>
First we should check which interface on R3 that is connected to R2 via the “show run” command.
</font><br><br>';     }   ?>


<b>Question 2</b><br>
R1 router clock is synchronized with ISP router. R2 is supposed to receive NTP updates from R1. But you observe that R2 clock is not synchronized with R1. What is the reason R2 is not receiving NTP updates from R1?<br>
<font color="blue">
A. R1 router Ethernet interface that is connected to R2 is placed in shutdown condition.<br>
B. R2 router Ethernet interface that is connected to R1 is placed in shutdown condition.<br>
C. The NTP server command not configured on R2 router.<br>
D. The IP address that is used in the NTP configuration on R2 router is incorrect.<br><br>
</font>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Answer: D<br> 
Explanation<br> 
First we should verify if the ports connected between R1 and R2 is in “up/up” state with the “show ip interface brief” command on R1 & R2.


</font><br><br>';     }   ?>

<b>Question 3</b><br>
Why applications that are installed on PC’s in R2 LAN network 10.100.20.0/24 are unable to communicate with Server1?<br>
<font color="blue">
A. A standard ACL statement that is configured on R1 is blocking the traffic sourced from R2 LAN network.<br>
B. A standard ACL statement that is configured on R1 is blocking the traffic sourced from Server1 network.<br>
C. A standard ACL statement that is configured on R2 is blocking the traffic sourced from Server1 network.<br>
D. A standard ACL statement that is configured on R2 is blocking the traffic sourced from R2 LAN network.<br><br>
</font>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Answer: C<br>
Explanation<br>
We should check if we can ping from R1 to Server 1 or not:


</font><br><br>';     }   ?>


<b>Question 4</b><br>
Users complain that they are unable to reach internet sites. You are troubleshooting internet connectivity problem at main office. Which statement correctly identifies the problem on Router R1?<br>
<font color="blue">
A. NAT configurations on the interfaces are incorrectly configured.<br>
B. NAT translation statement incorrectly configured.<br>
C. Interesting traffic for NAT ACL is incorrectly configured.<br>
D. Only static NAT translation configured from the server, missing Dynamic NAT or Dynamic NAT overloading for internal networks.<br>
</font>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Answer: A<br>
Explanation<br>
If all users cannot access internet then R1 is most likely to cause the problem so we should check it first. From the “show running-config” command we will see:


</font><br><br>';     }   ?>


<hr><hr>
<a target="_blank" href ="index.php?exam=exam-lab-01/exo&mode=on">+ </a>Correction<BR>