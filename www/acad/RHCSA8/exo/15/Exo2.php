<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 03 : Managing Stratis Volumes</h3>


You need one dedicated disk with a size of 5 GiB to perform the steps in this exercise. In this exercise, the disk name /dev/sdd is used as an example. Replace this name with the disk device name that is presented on your hardware.

<ol>
<li>	Type <font color="blue">yum install stratisd stratis-cli</font> to install all the required packages.<br><br>
<li>	Type <font color="blue">systemctl enable --now stratisd</font> to enable the Stratis daemon.<br><br>
<li>	Type <font color="blue">stratis pool create mypool /dev/sdd</font> to add the entire disk /dev/sdd to the storage pool.<br><br>
<li>	Type <font color="blue">stratis pool list</font> to verify successful creation of the pool.<br><br>
<li>	Type <font color="blue">stratis fs create mypool stratis1</font> to create the first Stratis file system. Note that you don’t have to specify a file system size.<br><br>
<li>	Type <font color="blue">stratis fs list</font> to verify the creation of the file system.<br><br>
<li>	Type <font color="blue">mkdir /stratis1</font> to create a mount point for the Stratis file system.<br><br>
<li>	Type <font color="blue">blkid</font> to find the Stratis volume UUID.<br><br>
<li>	Add the following line to /etc/fstab to enable the volume to be mounted automatically. Make sure to use the UUID name that is used on your system.<br><br>
Click here to view code image
UUID=xxx /stratis1.  xfs.  defaults,x-systemd.requires=stratisd.
  service   0 0<br><br>
<li>	Type <font color="blue">mount -a</font> to mount the Stratis volume. Use the mount command to verify this worked successfully.<br><br>
<li>	Type <font color="blue">cp /etc/[a-f]* /stratis1</font> to copy some files to the Stratis volume.<br><br>
<li>	Type <font color="blue">stratis filesystem snapshot mypool stratis1 stratis1-snap</font> to create a snapshot of the volume you just created. Note that this command may take up to a minute to complete.<br><br>
<li>	Type <font color="blue">stratis filesystem list </font> to get statistics about current file system usage.<br><br>
<li>	Type <font color="blue">rm -f /stratis1/a*</font> to remove all files that have a name starting with a.<br><br>
<li>	Type <font color="blue">mount /dev/stratis/mypool/stratis1-snap /mnt</font> and verify that the files whose names start with a are still available in the /mnt directory.<br><br>
<li>	Reboot your server. After reboot, verify that the Stratis volume is still automatically mounted.<br><br>
</ol>




<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=124/15/Exo2&mode=on">+ </a>Correction<BR>