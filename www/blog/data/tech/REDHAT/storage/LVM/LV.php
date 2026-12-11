<h3>Logical Volume</h3>
Creates a new logical volume<br><br>
<font color="red">Syntax</font><br>
<font color="blue">[root@redhat ~]# lvcreate <i>Options</i> <i>Volume-Group</i></font>
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/Storage/LVM/cmd-lvcreate"><button id="morebutton">lvcreate</button></a><br>
<br><br>



<font color="red">Example</font><br>
<font color="blue">[root@redhat ~]# lvcreate -L 50G -p rw -n LOG-VOL MON-VOLUME</font><br>
  Logical volume "LOG-VOL" created<br><br>


<font color="blue">[root@redhat ~]# lvcreate -l 100%FREE -p rw -n lv_my_log_vol vg_my_vol_group</font> use 100% of free space on volume group <br><br>

<font color="red">Commands</font><br>
<font color="blue">[root@redhat ~]# lvs</font> Displays logical volumes<br>
<font color="blue">[root@redhat ~]# lvdisplay</font> Displays detailed information on logical volumes<br><br>


<font color="blue">[root@rhel8 user1]# lvremove <i>Logical-Volume</i></font> Removes a logical volume<br><br>

<?php echo "<pre>" . htmlspecialchars(file_get_contents($dbdata."TECH/REDHAT/STORAGE/LVM/lvremove.dav")) . "</pre>"; ?>
