<h2>Ownership</h2>
<h4>chown Command <a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/cmd/chown"> [+]</a></h4>

<font color="blue">
<font color="blue">[root@lab ~]# chown -<i>option</i> <i>user</i>:<i>group</i> <i>fichier</i></font><BR>
<font color="blue">[root@lab ~]# chown -<i>option</i> <i>user</i>:<i>group</i> <i>répertoire/</i></font><BR>
</font>
<br>


<font color="blue">[root@lab ~]# chown lisa myfile</font> Sets user lisa as the owner of myfile<br>
<font color="blue">[root@lab ~]# chown lisa.sales myfile</font> Sets user lisa as user owner and group sales as group owner of myfile<br>
<font color="blue">[root@lab ~]# chown lisa:sales myfile</font> Sets user lisa as user owner and group sales as group owner of myfile<br>
<font color="blue">[root@lab ~]# chown .sales myfile</font> Sets group sales as group owner of myfile without changing the user owner<br>
<font color="blue">[root@lab ~]# chown :sales myfile</font> Sets group sales as group owner of myfile without changing the user owner<br>
