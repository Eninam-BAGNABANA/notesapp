<h1>Chapter 5 Booting, Initializing, and Virtualizing Linux</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Understanding the Boot Process
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Looking at Firmware
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Looking at Boot Loaders
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>The Initialization Process
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Using the systemd Initialization Process
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Using the SysV Initialization Process
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>Stopping the System
<li><a href="#8"><img src="/view/pics/eye.jpg"></a>Notifying the Users
<li><a href="#9"><img src="/view/pics/eye.jpg"></a>Virtualizing Linux
</ul>
</font>


<h2 id="1"></h2><hr><h2>Understanding the Boot Process</h2>
<hr><?php  include ($dbrh."boot/boot-process.php");  ?>


<h2 id="2"></h2><hr><h2>Looking at Firmware</h2>
<hr><?php  include ($dblinux."Devices/Firmware.php");  ?>
<hr><?php  include ($dblinux."Devices/BIOS.php");  ?>
<hr><?php  include ($dblinux."Devices/UEFI.php");  ?>

<h2 id="3"></h2><hr><h2>Looking at Boot Loaders</h2>
<hr><?php  include ($dblinux."BOOT/Bootloaders.php");  ?>
<hr><?php  include ($dblinux."BOOT/GRUB.php");  ?>
<hr><?php  include ($dblinux."BOOT/GRUB-Legacy.php");  ?>
<hr><?php  include ($dblinux."BOOT/GRUB-2.php");  ?>

<h2 id="4"></h2><hr><h2>The Initialization Process</h2>
<hr><?php  include ($dblinux."BOOT/Initialization.php");  ?>


<h2 id="5"></h2><hr><h2>Using the systemd Initialization Process</h2>
<hr><?php  include ($dblinux."BOOT/Systemd.php");  ?>
<hr><?php  include ($dbrh."Services/Systemctl.php");  ?>

<h2 id="6"></h2><hr><h2>Using the SysV Initialization Process</h2>
<hr><?php  include ($dblinux."BOOT/SysVinit.php");  ?>
<hr><?php  include ($dbrh."System/runlevels.php");  ?>


<h2 id="7"></h2><hr><h2>Stopping the System</h2>
<hr><?php  include ($dblinux."System/Stop.php");  ?>


<h2 id="8"></h2><hr><h2>Notifying the Users</h2>
<hr><?php  include ($dblinux."USERS/Notifications.php");  ?>

<h2 id="9"></h2><hr><h2>Virtualizing Linux</h2>
<hr><?php  include ($dbrh."Virtualization/Virtualization.php");  ?>
<hr><?php  include ($dbrh."Virtualization/KVM.php");  ?>