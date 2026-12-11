<h2>Managing Passwords </h2>


<font color="red">Commands</font> <BR>
<hr>
<table>
<tr> <td><text ID="cmd">[root@lab ~]# passwd</text>  </td> <td>Change current user password  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# passwd <i>username</i></text>  </td> <td>Change an user password  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# passwd –l <i>username</i></text>&nbsp; &nbsp; &nbsp;</td> <td>lock an user password (he can’t login)</td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# passwd –u <i>username</i></text>  </td> <td>unlock an user password   </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# passwd –S <i>username</i></text>  </td> <td>password infos  </td></tr>
</table>
<hr>
  
<br><br>

<font color="red">Saving Passwords</font><br>
we have two password saving modes <BR>
<font color="green">
<ul>
<li>Standard <BR>
<li>Shadow (default)
</ul>
</font>


Dans le mode standard les comptes utilisateurs et les mots de passe sont stockés dans un seul fichier /etc/passwd.<br>
Dans le mode shadow les comptes utilisateurs sont stockés dans le fichier /etc/passwd et les mots de passe dans le fichier /etc/shadow<br><br>

<img src="/DATA/Tech/REDHAT/Users/Password-01.jpg">



<p>In environments with multiple users, it is very important to use shadow passwords provided by 
the shadow-utils package to enhance the security of system authentication files.</p>

<p>For this reason, the installation program enables shadow passwords by default</p>

<font color="blue">[root@lab ~]# pwconv</font> conversion of passwords to shadow passwords <BR>
<font color="blue">[root@lab ~]# pwunconv</font> conversion of shadow passwords to standard passwords.(/etc/shadow doesn’t exist) <BR><BR>

<h4>Files</h4>

<font color="red">/etc/passwd</font> Main users accounts Configuration file<BR>
<font color="red">/etc/shadow</font> Main users accounts passwords Configuration file <BR> <BR>

<h4>Other Commands</h4>
<font color="blue">[root@lab ~]# chage -l <i>user</i></font> Display a user Password Expiration infos<br>
<font color="blue">[root@lab ~]# usermod --expiredate=2018-12-25 user1</font>  Set an expiration date to an user account



