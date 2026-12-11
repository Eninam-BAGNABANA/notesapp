<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 1 : RHEL 8.1 Installation</h3>

RHEL 8 First Installation<br>


<h4>Settings</h4>

VM name: RH-GUI-1<br>
HDD: 60 GB <br>
RAM: 2 GB<br><br>

Installation languague: English<br>
Keybord language: put your keyboard language<br>
Installation type: server with GUI<br>
root password: lab<br>
First user: user1<br>
First user full name : put your full name<br>
First user password : user<br>

<ol>
<li>On your VMWare Workstation Hypervisor install RHEL8.1 OS 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>