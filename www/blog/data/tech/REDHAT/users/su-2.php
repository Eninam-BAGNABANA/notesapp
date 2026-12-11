
<h2> The su Command </h2>

<b>Commands</b> <BR>


<font color="blue">[root@lab ~]# su <marK>user</marK></font> use an user privilege <BR>
<font color="blue">[root@lab ~]# su – <mark>user</mark></font> change user <BR>
<font color="blue">[user1@lab ~]# su –c <mark>command</mark> </font> use a command like root (You must know root password)<BR>
<font color="blue">[user1@lab ~]# su –c <mark>command</mark> <mark>user</mark> </font><br>
use a command like another user (You must know user password) <BR><br>


<b>su command users</b><br>
Add users to the special administrative group called wheel <BR>

<font color="blue">[root@lab ~]# usermod -G wheel <mark>username</mark></font> <BR><br>


NB: After you add the desired users to the wheel group, it is advisable to only allow these specific users to use the su command. <br>
To do this, you will need to edit the PAM configuration file for su: /etc/pam.d/su <BR><br>

Open this file in a text editor and remove the comment (#) from the following line: <BR>

<font color="blue">#auth required pam _wheel.so use_uid </font><BR>

This change means that only members of the administrative group wheel can switch to another user using the su command. <BR> <BR>


NB: The root user is part of the wheel group by default. <BR> <BR>



 
<b>Files</b> <BR>
/etc/pam.d/su <BR>

<font color="blue">auth required pam _wheel.so use_uid</font>  authorize only wheel group members to use su command <BR>
