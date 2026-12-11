<h3>Creating Volumes</h3>

<h4>Steps</h4>

<font color="green">
<ol>
<li>Create n Physical Volumes
<li>Create Volume Group: add n Physical Volumes in a volume Group
<li>Create m Logical Volumes
<li>Make an Filesystem on Logical Volume
<li>Mount Filesystem  
</ol></font>

<hr><h4>Physical Volume</h4>

<font color="blue">[root@redhat ~]# pvcreate <i>special file</i></font> Creates a new physical volume<br><br>
Example<br>
<font color="red">[root@redhat ~]# pvcreate /dev/sdd</font><br>
  Physical volume "/dev/sdd" successfully created<br><br>

<font color="blue">[root@redhat ~]# pvs</font> Displays physical volumes<br><br>
<font color="blue">[root@redhat ~]# pvdisplay</font> Displays detailed information on physical volumes<br>


