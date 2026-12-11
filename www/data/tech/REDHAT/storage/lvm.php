<h3>Logical Volume Management (LVM)</h3>


<p>LVM is a tool for logical volume management which includes allocating disks, striping, mirroring and resizing logical volumes With LVM, a hard drive or set of hard drives is allocated to one or more physical volumes. LVM physical volumes can be placed on other block devices which might span two or more disks.</p>

<p>The physical volumes are combined into logical volumes, with the exception of the /boot/ partition. The /boot/ partition cannot be on a logical volume group because the boot loader cannot read it. If the root (/) partition is on a logical volume, create a separate /boot/ partition which is not a part of a volume group.</p>

<p>Since a physical volume cannot span over multiple drives, to span over more than one drive, create one or more physical volumes per drive.</p>


<p>You can then access the application by selecting from your menu panel System → Administration →Logical Volume Management. Alternatively you can start the Logical Volume Management utility by typing system -config-lvm from a terminal</p>


<h4>Basic configuration Steps when installing OS</h4>
1.	Create standard partition /boot<br>
2.	Create n physical volumes <br>
3.	Create volume group (add n physical volumes)<br>
4.	Create logical volume mounted on  /<br>
5.	Create logical volume swap<br>
6.	Create logical volume mounted on /home<br><br>

<img src="/DATA/OS/redhat/storage/lvm.jpg">

<h4>Commands</h4>
<font color="blue">[root@redhat ~]# system-config-lvm</font> LVM GUI administration tool<br>
<font color="blue">[root@redhat ~]# yum install system-config-lvm</font> install LVM GUI administration tool<br><br>



There are many commands and management utilities for working with LVM. Here is an overview of them<br><br>

<font color="blue">[root@redhat ~]# pvdisplay</font> Displays detailed information on physical volumes<br>
<font color="blue">[root@redhat ~]# vgdisplay</font> Displays detailed information on volume groups<br>



<hr><h4>Physical Volume</h4>

<font color="blue">[root@redhat ~]# pvcreate <i>special file</i></font> Creates a new physical volume<br><br>
Example<br>
<font color="red">[root@redhat ~]# pvcreate /dev/sdd</font><br>
  Physical volume "/dev/sdd" successfully created<br><br>

<font color="blue">pvs</font> Displays physical volumes<br><br>


<hr><h4>Volume Group</h4>
Creates a new volume group<br>
<font color="blue">[root@redhat ~]# vgcreate <i>group_name</i> <i>physical_volume1</i> <i>physical_volume2</i> … </font> <br><br>
Example<br>
<font color="red">[root@redhat ~]# vgcreate MON-VOLUME /dev/sdd /dev/sde /dev/sdf</font><br>
  Volume group "MON-VOLUME" successfully created<br><br>

Example<br>
<font color="blue">[root@localhost ~]# vgcreate MON-VOLUME /dev/sdb1 /dev/sdb2 /dev/sdb3</font><br>
  Volume group "MON-VOLUME" successfully created<br><br>


Displays volume groups<br>
<font color="blue">[root@redhat ~]# vgs</font><br>
<table>
<tr>  <td>VG           <td>#PV</td> <td>#LV</td> <td>#SN</td> <td>Attr</td>    <td>VSize</td>       <td>VFree</td><tr>
<tr>  <td>MON-VOLUME   <td>3</td>   <td>0 </td>  <td>0</td>   <td>wz--n-</td>  <td>119.99g</td>     <td>119.99g</td><tr>
<tr>  <td>rhel         <td>1</td>   <td>3</td>   <td>0</td>   <td>wz--n-</td>  <td>59.51g </td>     <td>0</td><tr>
</table>



<hr><h4>Logical Volume</h4>
Creates a new logical volume<br><br>
<font color="red">Syntax</font><br>
<font color="blue">[root@redhat ~]# lvcreate <i>Options</i> <i>Volume-Group</i></font><br><br>

<font color="red">Options</font><br>
-L (size) [M,G]<br>
-p (permissions) [r,rw]<br>
-n (name)<br><br>

<font color="red">Example</font><br>
<font color="blue">[root@redhat ~]# lvcreate -L 50G -p rw -n LOG-VOL MON-VOLUME</font><br>
  Logical volume "LOG-VOL" created<br><br>

<font color="red">Commands</font><br>
<font color="blue">[root@redhat ~]# lvs</font> Displays logical volumes<br>
<font color="blue">[root@redhat ~]# lvdisplay</font> Displays detailed information on logical volumes<br><br>

<hr>
<br><br>
<font color="blue">vgextend</font> Extends an existing volume group<br>
<font color="blue">lvextend</font> Extends a logical volume<br>
<font color="blue">lvresize</font> Resizes a logical volume<br>
<font color="blue">lvreduce</font> Reduces a logical volume<br>
<font color="blue">lvrename </font>Renames a logical volume<br>
<font color="blue">pvmove</font> Moves/migrates data from one physical volume to another<br>
<font color="blue">vgreduce</font> Reduces a volume group<br>
<font color="blue">pvremove</font> Removes a physical volume<br>
<font color="blue">vgremove</font> Removes a volume group<br>
<font color="blue">lvremove</font> Removes a logical volume<br><br><br>
<hr>





<h4>Migrating Data</h4>
<p>Suppose you have a drive that is old or dying and you’d like to remove it from the system. On a system with normal partitions, you would have to copy all the data from one disk to another while the disk is offline (because of file locks). Having LVM makes this easier because you can migrate your data from one disk to another, even while the disk is online! This capability is very useful when you need to replace a disk. If you want to replace /dev/hdb because it’s failing, you can use the pvmove command to migrate the physical extents (which is really your data) to another physical volume (/dev/hdc). Because you removed /dev/hdc from the volume group in the previous section, you need to add it back.</p>

<font color="blue"># pvmove /dev/hdb /dev/hdc</font>
