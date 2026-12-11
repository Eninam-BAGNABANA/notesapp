<h3>Logical Volume</h3>
Creates a new logical volume<br><br>
<font color="red">Syntax</font><br>
<font color="blue">[root@redhat ~]# lvcreate <i>Options</i> <i>Volume-Group</i></font>
<br>
<br><br>



<font color="red">Example</font><br>

<fieldset ID="cli-1">
<pre>
<font color="blue">[root@redhat ~]# lvcreate -L 50G -p rw -n LOG-VOL MON-VOLUME</font>
  Logical volume "LOG-VOL" created
</pre>
</fieldset><br><br>

Use 100% of free space on volume group<br>
<font color="blue">[root@redhat ~]# lvcreate -l 100%FREE -p rw -n lv_my_log_vol vg_my_vol_group</font>  <br><br>


Displays logical volumes<br>
<font color="blue">[root@redhat ~]# lvs</font> <br><br>

Displays detailed information on logical volumes<br>
<font color="blue">[root@redhat ~]# lvdisplay</font> <br><br>



Removes a logical volume<br>
<font color="blue">[root@rhel8 user1]# lvremove <i>Logical-Volume</i></font> <br><br>

<fieldset ID="cli-1">
<pre>
[root@redhat user1]# lvremove /dev/mapper/STORE-SPACE
Do you really want to remove active logical volume STORE/SPACE? [y/n]: y
  Logical volume "SPACE" successfully removed
</pre>
</fieldset>