<h3>Partitions</h3>

<h4>Partitions Creation</h4>

<ol>
<li>Open disk with fdisk Utility
<li>n command for new partition
<li>Choose the type of partition
<li>Choose The partition number
<li>Define first sector
<li>Define Last Sector
<li>w command to save configuration
</ol>

Example<br><br>

<img src="/DATA/OS/REDHAT/Storage/fdisk-01.jpg">
<img src="/DATA/OS/REDHAT/Storage/fdisk-02.jpg">
<img src="/DATA/OS/REDHAT/Storage/fdisk-03.jpg">


<h4>Commands</h4>

<font color="blue">[root@redhat ~]# lsblk</font> list disks details<br>
<font color="blue">[root@redhat ~]# lsblk -f</font> list disks details including filesystems<br>

<br><br>
<font color="blue">[root@redhat ~]# df</font> show mounted partitions usage<br>
<font color="blue">[root@redhat ~]# df -h</font> Human View of df Commmand<br><br><br>

<font color="blue">[root@redhat ~]# du</font> show disk usage of directories (du /root)<br>
<font color="blue">[root@redhat ~]# du -h</font> Human view<br>
<font color="blue">[root@redhat ~]# du -h /home/user1</font> Example<br><br>


<font color="blue">[root@redhat ~]# blkid</font> The blkid command gives an overview of existing partitions with a file system on them and the UUID of the filesystem, as well as the file system used to format the partition.<br><br>
<font color="blue">[root@redhat ~]# blkid <i>partition</i></font><br><br>



<h4>Mount an image on a device</h4>
<font color="blue">[root@redhat ~]# dd if=<i>image.iso</i> of=<i>special_file</i></font><br>
<font color="blue">[root@redhat ~]# dd if=<i>image.img</i> of=<i>special_file</i></font><br><br>


Removable Storage Devices<br>
/run/media/<i>user</i>/label<br>




<h4>Clone Device</h4>

<font color="blue">[root@lab ~]# cat /dev/sda > /dev/sdb!</font><br>
<font color="blue">[root@lab ~]# dd if=/dev/sda of=/dev/sdb</font> more efficient<br>

<hr>
<p>gdisk used for operating on GPT Partitions</p>
<font color="blue">[root@lab ~]# gdisk /dev/<i>disk</i></font> Operate on disk<br>
<font color="blue">[root@lab ~]# gdisk /dev/<i>partition</i></font> Operate on partition<br>
<hr>





