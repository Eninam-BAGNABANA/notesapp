<h1>Chapter 06:  User and Group Management</h1>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>MANAGING USERS
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>MANAGING PASSWORDS
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Users Files and Directories 
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Groups
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>GAINING PRIVILEGES
</ul>
</font>


<hr><h2 id="1"></h2><hr><h2>MANAGING USERS</h2>
<hr><?PHP include ($dbrh."users/users.php"); ?> <BR> <BR>

<hr><h2 id="2"></h2><hr><h2>MANAGING PASSWORDS</h2>
<hr><?PHP include ($dbrh."users/passwords.php"); ?> <BR> <BR>


<hr><h2 id="3"></h2><hr><h2>Users Files and Directories </h2>
<hr><?PHP include ($dbrh."users/files.php"); ?><BR> <BR>



<hr><h2 id="4"></h2><hr><h2>Groups</h2>
<hr><?PHP include ($dbrh."users/groups.php"); ?><BR> <BR>


<hr><h2 id="5"></h2><hr><h2>GAINING PRIVILEGES</h2>
<hr><?PHP include ($dbrh."users/su.php"); ?> <BR> <BR>
<hr><?PHP include ($dbrh."users/sudo.php"); ?>