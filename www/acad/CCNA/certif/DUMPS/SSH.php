<h3>Secure Shell (SSH)</h3>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>A network administrator must to configure SSH for remote access to router R1. The requirement is to use a public and private key pair to encrypt management traffic to and from the connecting client. 
Which configuration, when applied, meets the requirements? </p>


A.  <br>
R1#enable <br>
R1#configure terminal <br>
R1(config)#ip domain-name cisco.com <br>
R1(config)#crypto key generate ec keysize 1024<br><br>

B.  <br>
R1#enable <br>
R1#configure terminal <br>
R1(config)#ip domain-name cisco.com <br>
R1(config)#crypto key generate rsa modulus 1024 <br><br>
C.  <br>
R1#enable <br>
R1#configure terminal <br>
R1(config)#ip domain-name cisco.com <br>
R1(config)#crypto key generate ec keysize 2048 <br><br>
D.  <br>
R1#enable <br>
R1#configure terminal <br>
R1(config)#ip domain-name cisco.com <br> 
R1(config)#crypto key encrypt rsa name myKey <br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">Answer: B </font><br><br>';     }   ?>