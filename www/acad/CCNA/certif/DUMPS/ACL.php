<h3>Access Control Lists</h3>

<h4>Question <?php $i++; echo "$i"   ?></h4>

<p> item represents the standard IP ACL?</p>

A   access-list 50 deny 192.168.1.1 0.0.0.255<br>
B   access-list 110 permit ip any any<br>
C   access-list 2500 deny tcp any host 192.168.1.1 eq 22<br>
D   access-list 101 deny tcp any host 192.168.1.1<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer:A</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>



<p>A network administrator is configuring ACLs on a Cisco router, to allow traffic from hosts on networks 192.168.146.0, 192.168.147.0, 192.168.148.0, and 192.168.149.0 only. Which two ACL statements, when combined, would you use to accomplish this task? (Choose two)</p>

A   access-list 10 permit ip 192.168.146.0 0.0.1.255<br>
B   access-list 10 permit ip 192.168.147.0 0.0.255.255<br>
C   access-list 10 permit ip 192.168.148.0 0.0.1.255<br>
D   access-list 10 permit ip 192.168.149.0 0.0.255.255<br>
E   access-list 10 permit ip 192.168.146.0 0.0.0.255<br>
F   access-list 10 permit ip 192.168.146.0 255.255.255.0<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer:AC</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>



<p>On which options are standard access lists based?</p>

A   destination address and wildcard mask<br>
B   destination address and subnet mask<br>
C   source address and subnet mask<br>
D   source address and wildcard mask<br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer:D</font><br><br>';     }   ?>

