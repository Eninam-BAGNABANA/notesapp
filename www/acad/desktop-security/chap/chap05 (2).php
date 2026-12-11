<h1>Chap 05 Linux</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>About Linux
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Shells
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>File System
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Basic Commands and Configurations
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Permissions
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Access List
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>SSH
<li><a href="#8"><img src="/view/pics/eye.jpg"></a>Firewall
<li><a href="#9"><img src="/view/pics/eye.jpg"></a>SELINUX
<li><a href="#10"><img src="/view/pics/eye.jpg"></a>Secure and Troubleshoot Boot
<li><a href="#11"><img src="/view/pics/eye.jpg"></a>Open LDAP
</ul>
</font>



<h2 id="1"></h2><hr><h2>About Linux</h2>
<hr><?php include($dblinux."about/unix.php") ?>
<hr><?php include($dblinux."about/gnu.php") ?>
<hr><?php include($dblinux."about/about-linux.php") ?>

<h2 id="2"></h2><hr><h2>Shells</h2>
<?php include($dblinux."shells/shells.php") ?>
<?php include($dblinux."desktops.php") ?>

<h2 id="3"></h2><hr><h2>File System</h2>
<hr><?php include($dbrh."storage/file-system-org.php"); ?>

<h2 id="4"></h2><hr><h2>Basic Commands and Configurations</h2>
<hr><?php include($dblinux."shells/basic-commands.php") ?>
<hr><?php include($dblinux."files/files-editors.php") ?>
<hr><?php   include ($dbrh."users/users.php");?>
<hr><?php include ($dbrh."users/files.php");?>
<hr><?php include ($dbrh."users/passwords.php");?>
<hr><?php include ($dbrh."users/su.php");?>
<hr><?php include ($dbrh."files/vim.php");?>


<h2 id="5"></h2><hr><h2>Permissions</h2>
<hr><?php    
include ($dbrh."files/permissions.php");
include ($dbrh."files/umask.php");
include ($dbrh."files/owner.php");
?>

<h2 id="6"></h2><hr><h2>Access List</h2>
<hr><?php   include ($dbrh."security/acl.php"); ?>

<h2 id="7"></h2><hr><h2>SSH</h2>
<hr><?php include ($dbrh."servers/ssh/ssh.php"); ?>
<hr><?php include ($dbrh."servers/ssh/config.php"); ?>
<hr><?php include ($dbrh."servers/ssh/key-based-auth.php"); ?>
<hr><?php include ($dbrh."servers/ssh/security.php"); ?>


<h2 id="8"></h2><hr><h2>Firewall</h2>
<?php  include ($dbrh."security/firewall.php");  ?>

<h2 id="9"></h2><hr><h2>SELINUX</h2>
<hr><?php    
include ($dbrh."security/selinux/intro.php");
include ($dbrh."security/selinux/selinux.php");
include ($dbrh."security/selinux/context.php");
include ($dbrh."security/selinux/exo-1.php");
include ($dbrh."security/selinux/exo-2.php");
?>

<h2 id="10"></h2><hr><h2>Secure and Troubleshoot Boot</h2>
<hr><?php  include ($dbrh."tshoot/reset-root-password.php");  ?>
<hr><?php  include ($dbrh."boot/grub2-password.php");  ?>

<h2 id="11"></h2><hr><h2>Open LDAP</h2>




