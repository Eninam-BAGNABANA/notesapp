<h3>Volume Group</h3>
Creates a new volume group<br>
<font color="blue">[root@redhat ~]# vgcreate <i>group_name</i> <i>physical_volume1</i> <i>physical_volume2</i> … </font> <br><br>
Example<br>
<font color="red">[root@redhat ~]# vgcreate MON-VOLUME /dev/sdd /dev/sde /dev/sdf</font><br>
  Volume group "MON-VOLUME" successfully created<br><br>

Example<br>
<font color="blue">[root@localhost ~]# vgcreate MON-VOLUME /dev/sdb1 /dev/sdb2 /dev/sdb3</font><br>
  Volume group "MON-VOLUME" successfully created<br><br>



<font color="blue">[root@redhat ~]# vgs</font> Displays volume groups<br><br>

<font color="blue">[root@redhat ~]# vgdisplay</font> Displays detailed information on volume groups<br><br>



<font color="blue">[root@redhat ~]# vgremove <i>volume_group_name</i></font> Removes a volume group<br><br>

<?php echo "<pre>" . htmlspecialchars(file_get_contents($dbdata."TECH/REDHAT/STORAGE/LVM/vgremove.dav")) . "</pre>"; ?>