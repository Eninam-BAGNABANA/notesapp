<h1>Chapter 06:  Users and Groups Management</h1>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Managing Users
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Managing Passwords
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Users Files and Directories 
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Groups
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Gaining Privileges
</ul>
</font>


<hr><h2 id="1"></h2><hr><h2>Managing Users</h2>
<hr><?PHP include ($dbrh."users/users.php"); ?> <BR> <BR>

<hr><h2 id="2"></h2><hr><h2>Managing Passwords</h2>
<hr><?PHP include ($dbrh."users/passwords.php"); ?> <BR> <BR>


<hr><h2 id="3"></h2><hr><h2>Users Files and Directories </h2>
<hr><?PHP include ($dbrh."users/files.php"); ?>
<hr><?PHP include ($dbrh."users/Aliases.php"); ?>



<hr><h2 id="4"></h2><hr><h2>Groups</h2>
<hr><?PHP include ($dbrh."users/groups.php"); ?><BR> <BR>


<hr><h2 id="5"></h2><hr><h2>Gaining Privileges</h2>
<hr><?PHP include ($dbrh."users/su.php"); ?> <BR> <BR>
<hr><?PHP include ($dbrh."users/sudo.php"); ?>

