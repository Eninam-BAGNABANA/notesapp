<h1>Chapter 3 Configuring Hardware</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Configuring the Firmware and Core Hardware
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Storage Basics
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Storage Alternatives
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Partitioning Tools
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Understanding Filesystems
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Formatting Filesystems
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>Mounting Filesystems
<li><a href="#8"><img src="/view/pics/eye.jpg"></a>Managing Filesystems
</ul>
</font>


<h2 id="1"></h2><hr><h2>Configuring the Firmware and Core Hardware</h2>
<hr><?php  include ($dblinux."Devices/Firmware.php");  ?>
<hr><?php  include ($dblinux."Devices/BIOS.php");  ?>
<hr><?php  include ($dblinux."Devices/UEFI.php");  ?>
<hr><?php  include ($dblinux."Devices/Devices.php");  ?>
<hr><?php  include ($dbrh."Devices/Devices.php");  ?>
<hr><?php  include ($dblinux."Devices/Dev-Directory.php");  ?>
<hr><?php  include ($dbrh."System/KERNEL/kernel.php");  ?>

<h2 id="2"></h2><hr><h2>Storage Basics</h2>
<hr><?php  include ($dblinux."Storage/Storage.php");  ?>
<hr><?php  include ($dbrh."Storage/Disks.php");  ?>


<h2 id="3"></h2><hr><h2>Storage Alternatives</h2>
<hr><?php  include ("DOC/Storage-Alt.php");  ?>
<hr><?php  include ($dblinux."Storage/Multipath.php");  ?>
<hr><?php  include ($dbrh."Storage/LVM/lvm.php");  ?>
<hr><?php  include ($dbrh."Storage/LVM/Create.php");  ?>
<hr><?php  include ($dbrh."Storage/LVM/Operations.php");  ?>
<hr><?php  include ($dbit."RAID.php");  ?>

<h2 id="4"></h2><hr><h2>Partitioning Tools</h2>
<hr><?php  include ($dbrh."Storage/fdisk.php");  ?>
<hr><?php  include ($dblinux."Storage/Gdisk.php");  ?>
<hr><?php  include ($dblinux."Storage/GParted.php");  ?>


<h2 id="5"></h2><hr><h2>Understanding Filesystems</h2>
<hr><?php  include ($dblinux."Storage/fileSystems.php");  ?>
<hr><?php  include ($dbrh."Storage/file-system-org.php");  ?>


<h2 id="6"></h2><hr><h2>Formatting Filesystems</h2>
<hr><?php  include ($dbrh."Storage/Volumes.php");  ?>

<h2 id="7"></h2><hr><h2>Mounting Filesystems</h2>
<h2 id="8"></h2><hr><h2>Managing Filesystems</h2>
<hr><?php  include ($dblinux."Storage/FS-Tools.php");  ?>


