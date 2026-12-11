<h3>mkfs Command</h3>

<h4>Syntax</h4>
[root@redhat ~]# mkfs.<i>file-system</i> <i>options</i> <i>device</i><br>
[root@redhat ~]# mkfs <i>options</i> <i>device</i><br>
[root@redhat ~]# mkfs [options] [-t type] [fs-options] device [size]<br>


<h4>Options</h4>
-t (--type) <i>File-system</i>  Specify File System<br>
-b <i>blocksize</i> -b 2048<br>


<h4>Examples</h4>
[root@redhat ~]# mkfs.xfs /dev/sdg1<br>
[root@redhat ~]# mkfs.ext4 /dev/sdg2<br>
[root@redhat ~]# mkfs.xfs /dev/MON-VOLUME/LOG-VOL<br>

<font color="blue">[root@redhat ~]# mkfs -t ext4 /dev/sdf1</font>  Format partition in ext4<br><br>

NB:
Lorsque le type de système de fichiers n'est pas spécifié mkfs prend par défaut le ext2