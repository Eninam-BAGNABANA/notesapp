<h1>Chapter 7 Administering the System</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Managing Users and Groups
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Managing Email
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Using Log and Journal Files
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Maintaining the System Time
</ul>
</font>


<h2 id="1"></h2><hr><h2>Managing Users and Groups</h2>
<hr><?php  include ($dbrh."Users/Users.php");  ?>
<hr><?php  include ($dbrh."Users/Passwords.php");  ?>
<hr><?php  include ($dbrh."Users/Aliases.php");  ?>
<hr><?php  include ($dbrh."Users/Su.php");  ?>
<hr><?php  include ($dbrh."Users/Sudo.php");  ?>
<hr><?php  include ($dbrh."Users/Groups.php");  ?>
<hr><?php  include ($dbrh."Users/Files.php");  ?>

<h2 id="2"></h2><hr><h2>Managing Email</h2>
<h2 id="3"></h2><hr><h2>Using Log and Journal Files</h2>
<hr><?php  include ($dbrh."Monitoring/LOGS/Logs.php");  ?>
<hr><?php  include ($dbrh."Monitoring/LOGS/Logsrotate.php");  ?>
<hr><?php  include ($dbrh."Monitoring/LOGS/SysLog.php");  ?>
<hr><?php  include ($dbrh."Monitoring/LOGS/Journalctl.php");  ?>


<h2 id="4"></h2><hr><h2>Maintaining the System Time</h2>
<hr><?php  include ($dbrh."TIME/01.php");  ?>
<hr><?php  include ($dbrh."TIME/02.php");  ?>
<hr><?php  include ($dbrh."TIME/03.php");  ?>
<hr><?php  include ($dbrh."TIME/NTP/NTP.php");  ?>


