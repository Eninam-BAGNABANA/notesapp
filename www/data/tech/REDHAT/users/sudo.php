
<H3>The sudo Command </h3>

<p>The sudo command offers another approach to giving users administrative access. 
When trusted users precede an administrative command with sudo, they are prompted for their own password. 
Then, when they have been authenticated and assuming that the command is permitted, 
the administrative command is executed as if they were the root user. 
The basic format of the sudo command is as follows: <font color="blue">sudo <i>command</i> </font></p>

<p>Only users listed in the /etc/sudoers configuration file are allowed to use 
the sudo command and the command is executed in the user's shell, not a root shell</p>


<h4>Timeout</h4>
<p>By default, sudo stores the sudoer's password for a five minute timeout period. 
Any subsequent uses of the command during this period will not prompt the user for a password. 
This could be exploited by an attacker if the user leaves his workstation unattended and 
unlocked while still being logged in. This behavior can be changed by adding the following line to the /etc/sudoers file:</p>

<font color="blue">Defaults timestamp_timeout=<i>value</i></font> <BR>
where value is the desired timeout length in minutes. Setting the value to 0 causes 
sudo to require a password every time <BR> <BR>

<h4>Concept</h4>
configure users to use privileged commands without root password <BR> <BR>

<h4>Files</h4>
 sudo default Configuration file is <font color="red">/etc/sudoers</font>
<a target="_blank" href="index.php?fdoc=/DATA/TECH/redhat/Users/file.etc.sudoers"> [+]</a><br><BR>

<h4>Editing /etc/sudoers File</h4>
<text ID="cmd">  [root@redhat ~]# visudo</text>


<h4>Editing Steps</h4>
<font color="green">
<ol>
<li>Host Aliases
<li>User Aliases
<li>Command Aliases
<li>Define which users can run what software on which machines
</ol></font>


<font color="red">Host Aliases</font><br><br>
Host_Alias  <i>host-alias-name</i> = <i>hostname-1</i> ... <i>hostname-n</i><br><br>


<font color="red">User Aliases</font><br><br>
User_Alias <i>user-alias-name</i> = <i>username-1</i> ... <i>username-n</i><br><br>


<font color="red">Command Aliases</font><br><br>
Cmnd_Alias <i>command-alias-name</i> = <i>command-1</i> ... <i>command-n</i><br><br>



<font color="red">Define which users can run what software on which machines</font><br><br>
The sudoers file can be shared between multiple systems<br>
Syntax: <i>user</i>    <i>MACHINE</i>=<i>COMMANDS</i><br>


<h4>Commands</h4>
Switch to root user<br>
<text ID="cmd">[user@redhat ~]$ sudo -i</text> <br><br>


Check an user sudo configuration<br>
<text ID="cmd">[root@redhat ~]# sudo -l -U <i>username</i></text> <br><br>