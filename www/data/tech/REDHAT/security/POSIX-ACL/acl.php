<h3>POSIX Access list</h3>

ACLs configure file system to go beyond basics files  permissions ugo/rwx by exple autorise your file acces to another user<br>


Mount a file system with ACL configuration<br>
#mount –o remount –o acl /dev/sda3 /home<br>
Or<br>
Add in /etc/fstab<br>
/dev/sda3 on /home type ext4(rw,acl)<br>



<h4>Commands</h4>
<font color="blue">[root@lab ~]# getfacl <i>file</i></font> show configured ACL on a file<br><br>


Application<br>
<font color="blue">[root@lab ~]# mkdir /RH134/DIR1/File1</font><br>
<font color="blue">[root@lab ~]# getfacl /RH134/DIR1/File1</font><br><br>




<font color="green">setfacl Command</font><br>

<font color="blue">[root@lab ~]# setfacl <i>Options</i> <i>ugo</i>:<i>user</i>:<i>permissions</i> <i>file</i></font><br><br>


<font color="blue">[root@lab ~]#setfacl –m u:<i>user</i>:rwx <i>file</i></font> add rights for an user<br>
<font color="blue">[root@lab ~]#setfacl –m g:<i>group</i>:rwx <i>file</i></font> add rights for a group<br>
<font color="blue">[root@lab ~]#setfacl –m o:rwx <i>file</i></font> add rights for others. It’s equivalent to chmod o+rwx file<br><br>


<font color="red">Options</font><br>
<font color="blue">-R</font> apply recursively<br>
<font color="blue">-m</font> modify<br>
<font color="blue">-b</font> delete all acl<br>
<font color="blue">-x</font> delete a specific acl<br>



<h4>Examples</h4>
<text ID="cmd">  
[root@redhat SCRIPTS]# setfacl -m u:user1:x /root/SCRIPTS/table2<br>
[root@redhat SCRIPTS]# setfacl -b /root/SCRIPTS/table2<br>
[root@redhat SCRIPTS]# getfacl table2<br>
</text>


<p>Mask settings show the maximum permissions possible for all named users, the group-owner and named groups.</p>

<hr>
<font color="red">Application</font>
<p>Autoriser user1 a editer le fichier/root/LAB-DIR/file1. NB il faudrait qu il ait les permissions sur /root/ et /root/LAB-DIR/ </p>
<text ID="cmd">
[root@redhat ~]# setfacl -m u:user1:rwx /root/<br>
[root@redhat ~]# setfacl -m u:user1:rwx /root/LAB-DIR/<br>
[root@redhat ~]# setfacl -m u:user1:rw /root/LAB-DIR/file1<br>
 </text>

<p>Autoriser les membres du groupe INGENIEURS a editer le fichier/root/LAB-DIR/file1. NB il faudrait qu ils aient les permissions sur /root/ et /root/LAB-DIR/ </p>
<text ID="cmd">
[root@redhat ~]# setfacl -m g:INGENIEURS:rwx /root/<br>
[root@redhat ~]# setfacl -m g:INGENIEURS:rwx /root/LAB-DIR/<br>
[root@redhat ~]# setfacl -m g:INGENIEURS:rw /root/LAB-DIR/file1<br>
 </text>

<p>Delete all ACl on file2</p>
<text ID="cmd">
[root@redhat ~]# setfacl -b LAB-DIR/file2<br>
[root@redhat ~]# getfacl LAB-DIR/file2<br><br>
 </text>




<p>Delete specific ACL </p>
<text ID="cmd">
[root@redhat ~]# setfacl -x g:INGENIEURS /root/LAB-DIR/file3<br>
[root@redhat ~]# getfacl LAB-DIR/file3<br>
 </text>

<hr>


<fieldset ID="cli-1">
<pre>

<font color="blue">[root@redhat SCRIPTS]# ls -la</font>
total 20
drwxr-xr-x. 2 root root   55 Mar 26 11:33 .
dr-xr-x---. 7 root root 4096 Mar 21 22:29 ..
-rwxrwxrwx. 1 root root  182 Mar 21 22:55 table
-rwxrwxrwx<font color="red"><b>+</b></font> 1 root root  163 Mar 26 11:33 table2
-rw-r--r--. 1 root root    0 Mar 21 23:59 test
-rwxrwxrwx. 1 root root  102 Mar 22 00:16 testor

</pre>
</fieldset> <br><br> 

The "+" symbol indicates that there is an configured ACL