<h3>/etc/fstab File</h3>

<h4>Columns description</h4>

<ol>
<li> device file
<li> mount point
<li> file system type
<li> mount option
<li> fsck order
<li> dump (1= backup, 0=don't backup)
</ol>


device file value can be special filename, label or UUID<br><br>

LABEL=MY_BACKUP /mount/point           ext4    defaults        0       2