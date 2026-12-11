
<H3>The sudo Command </h3>

The sudo command offers another approach to giving users administrative access. <br>
When trusted users precede an administrative command with sudo, they are prompted for their own password. <br>
Then, when they have been authenticated and assuming that the command is permitted, <br>
the administrative command is executed as if they were the root user. <BR>
The basic format of the sudo command is as follows: <font color="blue">sudo <mark>command</mark> </font><BR>

only users listed in the /etc/sudoers configuration file are allowed to use <br>
the sudo command and the command is executed in the user's shell, not a root shell <BR><BR>

By default, sudo stores the sudoer's password for a five minute timeout period. <br>
Any subsequent uses of the command during this period will not prompt the user for a password. <BR>
This could be exploited by an attacker if the user leaves his workstation unattended and <BR>
unlocked while still being logged in. This behavior can be changed by adding the following line <BR>
to the /etc/sudoers file:
<font color="blue">Defaults timestamp_timeout=<mark>value</mark></font> <BR>
where <value> is the desired timeout length in minutes. Setting the value to 0 causes <BR>
sudo to require a password every time <BR> <BR>

<h4>Concept</h4>
configure users to use privileged commands without root password <BR> <BR>

<h4>Files</h4>
<font color="red">/etc/sudoers</font> <BR>
<font color="blue">user ALL=<mark>authorized commands list or authorized alias list</mark> </font><BR>
<font color="blue">Defaults timestamp_timeout=<mark>value</mark></font> <BR>

<h4>Editing /etc/sudoers File</h4>
<font color="blue">[root@redhat ~]# visudo</font>



