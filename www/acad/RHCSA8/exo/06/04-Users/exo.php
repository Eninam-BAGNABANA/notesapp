<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 01: Managing Users</h3>

On RHGUI-1


<ol>
<li>Create user "user2" with useradd command
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Create users "user3" "user4" with adduser command
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Remove user "user4" from the system
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Remove user "user3" from the system, along with his/her home directory and mail spool
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Remove user4 home directory
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Using one command line Add user "user3" with Full name (Your full name), password (user), expiration date (in 2 years), shell (bash) settings
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Set password "user" to user2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Change Passwords storing mode to Standard and display /etc/passwd and /etc/shadow Files
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Change Passwords storing mode to Shadow and display /etc/passwd and /etc/shadow Files
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Lock user3 account and completely logout from Gnome
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Try to login Gnome with user3 account
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Login Gnome with user1 Account and launch Terminal
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Unlock user3 account, logout Gnome and try to login Gnome with user3 account
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Change user2 default shell to sh, Logout Gnome, Login Gnome with user2 account, launch Terminal and observe the prompt
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Set Full Name (Martin KODJO) to user2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Create groups "ENGENEERS", "TECHNICIANS", "SELLERS"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Remove "SELLERS" group
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Add user1, user2 in "ENGENEERS" and user3 in "TECHNICIANS" group
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Add user2 also in "TECHNICIANS" group
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=06/04-Users/exo&mode=on">+ </a>Correction<BR>