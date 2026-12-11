<h3>Resetting the Root Password</h3>
A common scenario for a Linux administrator is that the root password has gone
missing. If that happens, you need to reset it. The only way to do that is by booting
into minimal mode, which allows you to log in without entering a password. To do
so, follow these steps:

<p>1. On system boot, press e when the GRUB 2 boot menu is shown.</p>

<p>2. Enter <font color="red">rd.break</font> as boot argument to the line that loads the kernel and press
Ctrl+X to boot with this option.</p>

<p>3. You’ll now be dropped at the end of the boot stage where initramfs is loaded,
just before a mount of the root file system on the directory /.</p>

<p>4. Type <font color="blue">mount -o remount,rw /sysroot</font> to get read/write access to the system image.</p>

<p>5. At this point, make the contents of the /sysimage directory your new root directory by typing <font color="blue">chroot /sysroot</font> .</p>

<p>6. Now you can enter passwd and set the new password for the user root.</p>

<p>7. Because at this very early boot stage SELinux has not been activated yet, the
context type on /etc/shadow will be messed up. If you reboot at this point,
no one will be able to log in. So you must make sure that the context type is
set correctly. To do this, at this point you should load the SELinux policy by using <font color="blue">load_policy -i</font> .</p>

<p>8. Now you can manually set the correct context type to /etc/shadow. To do this, type <font color="blue">chcon -t shadow_t /etc/shadow</font> .</p>

<p>9. Reboot. You can now log in with the changed password for user root. <font color="blue">systemctl reboot</font></p>