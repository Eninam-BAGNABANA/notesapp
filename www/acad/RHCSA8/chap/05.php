<h1>Chapter 05:  Connecting to Red Hat Enterprise Linux 8</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Access remote systems using SSH
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Log in and switch users in multiuser targets
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Boot, reboot, and shut down a system normally
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Securely transfer files between systems
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Configure key-based authentication for SSH
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Configure Web Console
</ul>
</font>


<h2 id="1"></h2><hr><h2>Access remote systems using SSH</h2>
<hr><?php include($dbrh."Access/ssh/ssh.php") ; ?>

<h2 id="2"></h2><hr><h2>Log in and switch users in multiuser targets</h2>
<hr><?php include($dbrh."Access/Login.php") ; ?>
<hr><?php include($dbrh."Shells/virtual-consoles.php") ; ?>

<h2 id="3"></h2><hr><h2>Boot, reboot, and shut down a system normally</h2>
<hr><?php  include ("DOC/05/04.php");  ?>

<h2 id="4"></h2><hr><h2>Securely transfer files between systems</h2>
<hr><h2 id="2"></h2><?php include($dbrh."files/scp.php"); ?>
<hr><h2 id="2"></h2><?php include($dbrh."files/sftp.php"); ?>


<h2 id="5"></h2><hr><h2>Configure key-based authentication for SSH</h2>
<hr><?php include($dbrh."Access/ssh/key-based-auth.php") ; ?>
<hr><?php include($dbrh."Access/ssh/security.php") ; ?>
<hr><?php include($dbrh."Access/ssh/config.php") ; ?>

<h2 id="6"></h2><hr><h2>Configure Web Console</h2>
<hr><?php include($dbrh."Access/Web-Console.php") ; ?>


