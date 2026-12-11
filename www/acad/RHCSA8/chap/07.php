<h1>Chapter 07: Permissions Management</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Managing File Ownership
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Managing Basic Permissions
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Managing Advanced Permissions
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Managing ACLs
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Setting Default Permissions with umask
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Working with User-Extended Attributes
</ul>
</font>


<h2 id="1"></h2><hr><h2>Managing File Ownership</h2>
<hr><?php  include ($dbrh."files/owner.php");  ?>
<h2 id="2"></h2><hr><h2>Managing Basic Permissions</h2>
<hr><?php  include ($dbrh."files/permissions.php");  ?>
<h2 id="3"></h2><hr><h2>Managing Advanced Permissions</h2>
<hr><?php  include ($dbrh."files/permissions-advanced.php");  ?>
<h2 id="4"></h2><hr><h2>Managing ACLs</h2>
<hr><?php  include ($dbrh."security/POSIX-ACL/ACL.php");  ?>
<h2 id="5"></h2><hr><h2>Setting Default Permissions with umask</h2>
<hr><?php  include ($dbrh."files/umask.php");  ?>
<h2 id="6"></h2><hr><h2>Working with User-Extended Attributes</h2>
<hr><?php  include ($dbrh."files/Attributes.php");  ?>
<hr><?php  include ($dbrh."Security/Attributes.php");  ?>


