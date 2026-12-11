<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>EXAM LAB : ACL 01 - CCNA Access List Sim </h3>

http://www.9tut.com/70-ccna-access-list-sim <br><br>

<a href="/courses/ccna/exam-labs/acl-01/9tut.com_CCNA_Access_List_Sim.rar">TELECHARGER LA TOPOLOGIE</a><br><br>
<a href="/courses/ccna/exam-labs/acl-01/EXO.pdf">TELECHARGER L EXERCICE</a><br><br>
<img src="/courses/ccna/exam-labs/acl-01/topo.png" height="420" width="500"><br><br>

<h4>Questions</h4>

 
An administrator is trying to ping and telnet from Switch to Router with the results shown below: <br><br>
Switch> <br>
Switch> ping 10.4.4.3 <br>
Type escape sequence to abort.<br> 
Sending 5, 100-byte ICMP Echos to 10.4.4.3,timeout is 2 seconds: <br>
.U.U.U <br>
Success rate is 0 percent (0/5)  <br>
Switch> <br>
Switch> telnet 10.4.4.3  <br>
Trying 10.4.4.3 … <br>
% Destination unreachable; gateway or host down <br>
Switch> <br>
Click the console connected to Router and issue the appropriate commands to answer the questions. <br><br>




<font color="red">Question 1</font><br>
How can we fix the problem but only allow ping to work while disabling telnet?<br><br>
A – Correctly assign an IP address to interface fa0/1<br>
B – Change the ip access-group command on fa0/0 from “in” to “out”<br>
C – Remove access-group 106 in from interface fa0/0 and add access-group 115 in.<br> 
D – Remove access-group 102 out from interface s0/0/0 and add access-group 114 in <br>
E – Remove access-group 106 in from interface fa0/0 and add access-group 104 in<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer E</font><br><br>';     }   ?>


<font color="red">Question 2</font><br>
What will happen after issuing the command “ip access-group 114 in” to the fa0/0 interface?<br><br>
A – Attempts to telnet to the router would fail<br>
B – All traffic from the 10.4.4.0 network would be allow to go through<br>
C – TCP and UDP traffic are not allowed to pass<br>
D – Routing protocol updates for the 10.4.4.0 network would not be accepted from the fa0/0 interface<br><br>
 
<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer B</font><br><br>';     }   ?>


<font color="red">Question 3</font><br>
What will happen after issuing the command “access-group 115 in” on the s0/0/1 interface?<br><br>
A – Hosts cannot connect to Router through s0/0/1<br>
B – Telnet and ping would work but routing updates would fail.<br> 
C – FTP, FTP-DATA, echo, and HTTP traffic would work but telnet would fail<br>
D – Only traffic from the 10.4.4.0 network would pass through the interface<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer A</font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=ACL-01/exo&mode=on">+ </a>Correction<BR>