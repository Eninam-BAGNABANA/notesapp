<h3>Volumes</h3>

Volume is a disk partition formated with a filesystem .
Before using a disk partition to store files, we must :

<ol>
<li>format it (filesystem)
<li>mount it in a directory
</ol>



<h4>Format Partition</h4>
<font color="red">Syntax</font><br>
<font color="blue">[root@lab ~]# mkfs.<i>filesystem</i> –b <i>blocksize</i> <i>partition</i></font> format a partition 
<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/storage/cmd/mkfs">[+]</a><br><br>


exple: <font color="blue">[root@lab ~]# mkfs.ext2 –b 2048 /dev/sda3</font><br><br>


<h4>Mount a Volume</h4>


<font color="blue">[root@redhat ~]# mount</font> show mounted devices<br>
<font color="blue">[root@redhat ~]# mount <i>specialfile</i>  <i>mountdirectory</i></font><br>
<font color="blue">[root@redhat ~]# mount –o loop <i>ISOfile</i>  <i>mountdirectory</i></font><br>
<font color="blue">[root@redhat ~]# umount <i>mountdirectory</i></font><br><br>
<font color="blue">[root@redhat ~]# mount -av </font> monte tous les volumes specifies dans /etc/fstab<br><br>


<h4>Volume Settings</h4>
UUID<br>
LABEL<br><br>

<font color="blue">[root@redhat ~]# e2label <i>partition</i> <i>label</i></font> : Make label for an EXT Volume<br><br>
<img src="/DATA/OS/REDHAT/Storage/e2label.png"><br><br>


<font color="blue">[root@redhat ~]# xfs_admin -L <i>label</i> <i>partition-file</i></font> : Make label for an XFS Volume<br><br>
<img src="/DATA/OS/REDHAT/Storage/xfsadmin.png"><br><br>


<h4>Volumes Automounting</h4>

We need to configure /etc/fstab file to automount a Volume (Automatically mount when System boots)



<h4>Check Disk Partition</h4>
<font color="blue">[root@redhat ~]# fsck <i>specialfile</i></font> brief check of disk<br>
<font color="blue">[root@redhat ~]# fsck /dev/sdg1</font> brief check of disk<br>
<font color="blue">[root@redhat ~]# xfs_repair <i>partition</i></font> brief check of xfs partition<br>
<font color="blue">[root@redhat ~]# xfs_repair /dev/sdg1</font> brief check of xfs partition<br>

<h4>Files</h4>
<font color="blue">/mnt/</font> : System Default mountpoint directory<br>