<h3>PROTECTING GRUB 2 WITH A PASSWORD</h3>
GRUB 2 offers two types of password protection:
<ul>
<li>Password is required for modifying menu entries but not for booting existing menu entries;
<li>Password is required for modifying menu entries and for booting one, several, or all menu entries.
</ul>

<hr><h4>Configuring GRUB 2 to Require a Password only for Modifying Entries</h4>
<p>To require password authentication for modifying GRUB 2 entries, follow these steps:
Run the grub2-setpassword command as root:</p>

<font color="blue">[root@lab ~]# grub2-setpassword</font><br>
Enter and confirm the password:<br>
Enter password:<br>
Confirm password:<br>

<p>Following this procedure creates a /boot/grub2/user.cfg file that contains the hash of the password. The user for this password, root, is defined in the /boot/grub2/grub.cfg file. With this change, modifying a boot entry during booting requires you to specify the root user name and your password.</p>


