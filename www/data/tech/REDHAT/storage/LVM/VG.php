<h3>Volume Group</h3>
Creates a new volume group<br>
<text ID="cmd">[root@redhat ~]# vgcreate <i>group_name</i> <i>physical_volume1</i> <i>physical_volume2</i> … </text> <br><br>
Example<br>

<fieldset ID="cli-1">
<pre>
<font color="red">[root@redhat ~]# vgcreate MON-VOLUME /dev/sdd /dev/sde /dev/sdf</font>
  Volume group "MON-VOLUME" successfully created
</pre>
</fieldset><br><br>


Example<br>

<fieldset ID="cli-1">
<pre>
<font color="blue">[root@localhost ~]# vgcreate MON-VOLUME /dev/sdb1 /dev/sdb2 /dev/sdb3</font>
  Volume group "MON-VOLUME" successfully created
</pre>
</fieldset><br><br>


Display volume groups<br>
<text ID="cmd">[root@redhat ~]# vgs</text> <br><br>


Display detailed information on volume groups<br>
<text ID="cmd">[root@redhat ~]# vgdisplay</text> <br><br>



<font color="blue">[root@redhat ~]# vgremove <i>volume_group_name</i></font> Removes a volume group<br><br>


<fieldset ID="cli-1">
<pre>
[root@redhat user1]# vgremove STORE
  Volume group "STORE" successfully removed
</pre>
</fieldset><br><br>