<h2>Groups</h2>

<h4>Files</h4>
<font color="blue">/etc/group</font>  groups file <BR> <BR>


<h4>Commands</h4>
<font color="blue">[root@lab ~]# groupadd <i>groupname</i></font> create a group <BR>
<font color="blue">[root@lab ~]# groupdel <i>groupname</i></font> delete a group <BR>
<font color="blue">[root@lab ~]# groupadd –p <i>password</i> <i>groupname</i></font> create a group with password <BR> <BR> <BR>



<h4>Managing Group Users</h4>
<font color="blue">[root@lab ~]# usermod <i>option</i> <i>groupname</i> <i>username</i> </font> <BR>
Options <BR>
–aG add an user in a group <BR>
-G change user group <BR><br>






<br>
<font color="blue">[root@lab ~]# id <i>username</i></font> show user groups <BR>
<p><font color="blue">[root@lab ~]# chgrp <i>group</i> <i>file-name</i></font>  Change File group Ownership (New Group Owner)</p><BR>

<font color="blue">[root@redhat ~]# gpasswd --delete <i>username</i> <i>groupname</i></font> remove an user from a group<br><br>