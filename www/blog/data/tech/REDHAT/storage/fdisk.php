<h3>fdisk</h3>
Disks Partitions Tool<br><br>


<h4>Syntax</h4>
<font color="blue">[root@redhat ~]# fdisk –l</font> mounted and unmounted partitions list<br>
<font color="blue">[root@redhat ~]# fdisk <i>partition</i></font>  disk partition command options list<br>
<font color="blue">[root@redhat ~]# fdisk <i>options</i> <i>device-special-file</i></font><br>

<h4>Options</h4>
<b>-cu</b> open fdisk console to operate on device<br>
<b>-b</b> Specifies the sector size of the disk<br>
<b>-h</b> Specifies the number of heads on the disk<br>
<b>-l</b> Lists current partition tables<br><br>


Example <br>
<font color="blue">
[root@redhat ~]# fdisk -l /dev/sdb<br>
[root@redhat ~]# fdisk -cu /dev/sdb<br>
[root@redhat ~]# fdisk -s /dev/sdb</font>  //give partition size(s) in blocks<br>
31457280<br><br>

fdisk /dev/sdb  Open fdisk utility to operate on disk<br><br>



[root@redhat ~]# fdisk /dev/sdb<br>
Welcome to fdisk (util-linux 2.23.2).<br><br>

Changes will remain in memory only, until you decide to write them.<br>
Be careful before using the write command.<br><br>

Device does not contain a recognized partition table<br>
Building a new DOS disklabel with disk identifier 0x52224ffc.<br><br>




<h4>fdisk Utility Internal Commands</h4>
m : for Help<br><br>


a   toggle a bootable flag<br>
   b   edit bsd disklabel<br>
   c   toggle the dos compatibility flag<br>
   d   delete a partition<br>
   g   create a new empty GPT partition table<br>
   G   create an IRIX (SGI) partition table<br>
   l   list known partition types<br>
   m   print this menu<br>
   n   add a new partition<br>
   o   create a new empty DOS partition table<br>
   p   print the partition table<br>
   q   quit without saving changes<br>
   s   create a new empty Sun disklabel<br>
   t   change a partition's system id<br>
   u   change display/entry units<br>
   v   verify the partition table<br>
   w   write table to disk and exit<br>
   x   extra functionality (experts only)<br><br>

<hr>
Create MBR Partitions<br>
Create GPT Partitions<br>

