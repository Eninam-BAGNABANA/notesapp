<h3>Logical Volume Management (LVM)</h3>


<p>LVM is a tool for logical volume management which includes allocating disks, striping, mirroring and resizing logical volumes With LVM, a hard drive or set of hard drives is allocated to one or more physical volumes. LVM physical volumes can be placed on other block devices which might span two or more disks.</p>

<p>The physical volumes are combined into logical volumes, with the exception of the /boot/ partition. The /boot/ partition cannot be on a logical volume group because the boot loader cannot read it. If the root (/) partition is on a logical volume, create a separate /boot/ partition which is not a part of a volume group.</p>

<p>Since a physical volume cannot span over multiple drives, to span over more than one drive, create one or more physical volumes per drive.</p>


<p>You can then access the application by selecting from your menu panel System → Administration →Logical Volume Management. Alternatively you can start the Logical Volume Management utility by typing system -config-lvm from a terminal</p>

<table><tr>
<td width="50%">
<h4>Basic configuration Steps when installing OS</h4>
1.	Create standard partition /boot<br>
2.	Create n physical volumes <br>
3.	Create volume group (add n physical volumes)<br>
4.	Create logical volume mounted on  /<br>
5.	Create logical volume swap<br>
6.	Create logical volume mounted on /home<br><br>
</td>
<td><img src="/data/tech/redhat/storage/LVM/lvm.jpg"></td>
</tr></table>



<h4>Commands</h4>
<font color="blue">[root@redhat ~]# system-config-lvm</font> LVM GUI administration tool<br>
<font color="blue">[root@redhat ~]# yum install system-config-lvm</font> install LVM GUI administration tool<br><br>



There are many commands and management utilities for working with LVM. Here is an overview of them<br><br>

<font color="blue">[root@redhat ~]# pvdisplay</font> Displays detailed information on physical volumes<br>
<font color="blue">[root@redhat ~]# vgdisplay</font> Displays detailed information on volume groups<br>



<h4>Migrating Data</h4>
<p>Suppose you have a drive that is old or dying and you’d like to remove it from the system. On a system with normal partitions, you would have to copy all the data from one disk to another while the disk is offline (because of file locks). Having LVM makes this easier because you can migrate your data from one disk to another, even while the disk is online! This capability is very useful when you need to replace a disk. If you want to replace /dev/hdb because it’s failing, you can use the pvmove command to migrate the physical extents (which is really your data) to another physical volume (/dev/hdc). Because you removed /dev/hdc from the volume group in the previous section, you need to add it back.</p>

<font color="blue"># pvmove /dev/hdb /dev/hdc</font>
