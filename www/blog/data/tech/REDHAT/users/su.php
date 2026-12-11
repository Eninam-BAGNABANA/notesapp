
<h3> The su Command </h3>

<h4>Commands</h4>

<font color="blue">[root@lab ~]# su </font> use root privilege <BR>
<font color="blue">[root@lab ~]# su <i>user</i></font> use an user privilege <BR>
<font color="blue">[root@lab ~]# su – <i>user</i></font> change user <BR>
<font color="blue">[user1@lab ~]# su –c <i>command</i> </font> use a command like root (You must know root password)<BR>
<font color="blue">[user1@lab ~]# su –c <i>command</i> <i>user</i> </font><br>
use a command like another user (You must know user password) <BR><br>


<h4>su command users</h4>
Add users to the special administrative group called wheel <BR>

<font color="blue">[root@lab ~]# usermod -G wheel <i>username</i></font> <BR><br>


NB: After you add the desired users to the wheel group, it is advisable to only allow these specific users to use the su command. <br>
To do this, you will need to edit the PAM configuration file for su: /etc/pam.d/su <BR><br>
Open this file in a text editor and remove the comment (#) from the following line: <BR>

<font color="blue">#auth required pam _wheel.so use_uid </font><BR>
This change means that only members of the administrative group wheel can switch to another user using the su command. <BR> <BR>
NB: The root user is part of the wheel group by default. <BR> <BR>

 
<h4>Files</h4>
<font color="blue">/etc/pam.d/su</font> su command principal Configuration File 
<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/Native-Files/etc.pam.d.su"> [+]</a><br><BR>


