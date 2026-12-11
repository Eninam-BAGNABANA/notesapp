<h3>Exercise: Manipulating SELinux Modes</h3>

<p>1. Open a root console on your server and type getenforce . You’ll normally see
that SELinux is in enforcing mode.</p>

<p>2. Type setenforce 0 and type getenforce again. SELinux now switches to permissive
mode.</p>

<p>3. Open the file /etc/sysconfig/selinux with an editor and change the line
SELINUX= so that it reads SELINUX=disabled . Reboot your server.</p>

<p>4. After rebooting, log in to a root shell again and type getenforce . You’ll see that
SELinux is now in disabled mode.</p>

<p>5. Try using the command setenforce 1 . You’ll see the message “setenforce:
SELinux is disabled.” You cannot switch between disabled and enforcing mode
without rebooting your server.</p>

<p>6. Open the file /etc/sysconfig/selinux again and change the line
SELINUX=disabled back to SELINUX=enforcing . Reboot your system again.</p>

<p>7. After rebooting, type sestatus -v and read current status information about
SELinux.</p>