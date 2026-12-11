<h3> Managing Users </h3>


<h4>Adding New User process</h4>

New User Adding process : exemple of Juan  <BR> <BR> 

<hr>
<table>
  <tr> <td>1. A new line for juan is created in /etc/passwd:  </td> <td><font color="blue">juan:x:1001:1001::/home/juan:/bin/bash</font>  </td></tr>
  <tr> <td>2. A new line for juan is created in /etc/shadow:  </td> <td><font color="blue">juan:!!:14798:0:99999:7:::</font>  </td></tr>
  <tr> <td>3. A new line for a group named juan is created in /etc/group:  </td> <td><font color="blue">juan:x:1001:</font>  </td></tr>
  <tr> <td>4. A new line for a group named juan is created in /etc/gshadow:  </td> <td><font color="blue">juan:!::</font>  </td></tr>
  <tr> <td>5. A directory for user juan is created in the /home/directory  </td> <td>  </td></tr>
  <tr> <td colspan="2">6. The files within the /etc/skel/ directory (which contain default user settings) are copied into the new /home/juan/ directory  </td> </tr>
</table>
<hr>

 
<h4>Commands</h4>
<text ID="bluelink">
<a target="_blank" href="index.php?txt=/tech/redhat/users/cmd_adduser" >adduser</a> &nbsp; &nbsp; | &nbsp; &nbsp;
<a target="_blank" href="index.php?fdoc=/DATA/TECH/REDHAT/Users/cmd-openssl">openssl</a>
</text>

<br><br><hr>
<table>
  <tr> <td><text ID="cmd">[root@lab ~]# useradd <i>user_name</i></text>  </td> <td>&nbsp; &nbsp; &nbsp; add new user  </td></tr>
  
  <tr> <td><text ID="cmd">[root@lab ~]# adduser <i>user_name</i></text>  </td> <td>&nbsp; &nbsp; &nbsp; add new user  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# userdel <i>user_name</i></text>  </td> <td>&nbsp; &nbsp; &nbsp; Remove an user  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# userdel -r <i>user_name</i></text>  </td> <td>&nbsp; &nbsp; &nbsp;
Remove user_name from the system, along with his/her home directory and mail spool  </td></tr>
  <tr> <td><text ID="cmd">[root@redhat ~]# id</text>  </td> <td>Display information about the current logged - in user  </td></tr>
  <tr> <td><text ID="cmd">[root@redhat ~]# who</text>  </td> <td>Display connected users including used TTYs  </td></tr>
    <tr> <td><text ID="cmd">[root@redhat ~]# w</text>  </td> <td>Know actives users  </td></tr>
  <tr> <td><text ID="cmd">[root@redhat ~]# users</text>  </td> <td>Dispay Connected users  </td></tr>
</table>
<hr>

 <br><br>




<h4>User Settings</h4>
<b>UID (User Identifier) : </b>
New user created on RHEL 8 has a UID above 1000. UID 0 to 999 are reserved for System Users<br>







<h4>Generate Encrypted Password</h4>

openssl command use DES Encryption<br><br>

<font color="blue">[root@redhat ~]# openssl passwd -crypt</font> Standard Unix password algorithm (default)<br>
<font color="blue">[root@redhat ~]# openssl passwd -6</font> SHA512-based password algorithm<br><br>



<h4>Application</h4>
pass=user<br><br>

[root@redhat ~]# openssl passwd -crypt <br><br>
Password:<br>
Verifying - Password:<br>
uyOvQmy1a9v/.<br><br>


[root@redhat ~]# adduser user6 -p uyOvQmy1a9v/.<br>
[root@redhat ~]# cat /etc/shadow<br><br>



<font color="blue">
[root@lab ~]# adduser user3 -c "Eninam BAGNABANA" -e 2023-07-01 -p uyOvQmy1a9v/. -s /bin/bash<br><br>
[root@lab ~]# adduser user4 --comment "Eninam BAGNABANA" --expiredate 2024-07-01 --password uyOvQmy1a9v/. --shell /bin/sh<br><br>
</font>

<h4>Files</h4>

<p><font color="blue">/etc/default/useradd</font> : adduser command default settings File</p>
