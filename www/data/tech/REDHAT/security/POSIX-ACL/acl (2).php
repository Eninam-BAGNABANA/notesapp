<h3>POSIX Access list</h3>

ACLs configure file system to go beyond basics files  permissions ugo/rwx by exple autorise your file acces to another user<br>


Mount a file system with ACL configuration<br>
#mount –o remount –o acl /dev/sda3 /home<br>
Or<br>
Add in /etc/fstab<br>
/dev/sda3 on /home type ext4(rw,acl)<br>



<h4>Commands</h4>
<font color="blue">#getfacl <i>file</i></font> show configured ACL on a file<br><br>


<font color="blue">#setfacl –m u:<i>user</i>:rwx <i>file</i></font> add rights for an user<br>
<font color="blue">#setfacl –m g:<i>group</i>:rwx <i>file</i></font> add rights for a group<br>
<font color="blue">#setfacl –m o:rwx <i>file</i></font> add rights for others. It’s equivalent to chmod o+rwx file<br><br>


<font color="red">Options</font><br>
<font color="blue">-R</font> apply recursively<br>
<font color="blue">-m</font> modify<br>
<font color="blue">-b</font> delete all acl<br>
<font color="blue">-x</font> delete a specific acl<br>


<h4>Examples</h4>

<font color="blue">[root@redhat SCRIPTS]# setfacl -m u:user1:x /root/SCRIPTS/table2</font><br>
<font color="blue">[root@redhat SCRIPTS]# getfacl table2</font><br>
# file: table2<br>
# owner: root<br>
# group: root<br>
user::rwx<br>
user:user1:--x<br>
group::rwx<br>
mask::rwx<br>
other::rwx<br>


<p>Mask settings show the maximum permissions possible for all named users, the group-owner and named groups.</p>


<font color="blue">[root@redhat SCRIPTS]# ls -la</font><br>
total 20<br>
drwxr-xr-x. 2 root root   55 Mar 26 11:33 .<br>
dr-xr-x---. 7 root root 4096 Mar 21 22:29 ..<br>
-rwxrwxrwx. 1 root root  182 Mar 21 22:55 table<br>
-rwxrwxrwx<b>+</b> 1 root root  163 Mar 26 11:33 table2<br>
-rw-r--r--. 1 root root    0 Mar 21 23:59 test<br>
-rwxrwxrwx. 1 root root  102 Mar 22 00:16 testor<br>