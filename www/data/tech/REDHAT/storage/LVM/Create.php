<h3>Creating Volumes</h3>

<h4>Steps</h4>

<font color="green">
<ol>
<li>Create n Physical Volumes
<li>Create Volume Group: add n Physical Volumes in a volume Group
<li>Create m Logical Volumes
<li>Make an Filesystem on Logical Volume
<li>Mount Filesystem  
</ol></font>

<hr><h4>Physical Volume</h4>

Create a new physical volume<br>
<text ID="cmd">[root@redhat ~]# pvcreate <i>special file</i></text> <br><br>
Example<br>

<fieldset ID="cli-1">
<pre>
<font color="red">[root@redhat ~]# pvcreate /dev/sdd</font>
  Physical volume "/dev/sdd" successfully created
</pre>
</fieldset>  <br><br>


Displays physical volumes<br>
<text ID="cmd">[root@redhat ~]# pvs</text> <br><br>


Displays detailed information on physical volumes<br>
<text ID="cmd">[root@redhat ~]# pvdisplay</text> <br>


