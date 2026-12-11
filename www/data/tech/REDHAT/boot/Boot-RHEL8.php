

<p>To fix boot issues, it is essential to have a good understanding of the boot procedure. If an issue occurs during boot, you need to be able to judge in which phase of the boot procedure the issue occurs so that you can select the appropriate tool to fix the issue.</p>


<p>1.	<font color="blue">Performing POST:</font> The machine is powered on. From the system firmware, which can be the modern Universal Extended Firmware Interface (UEFI) or the classical Basic Input Output System (BIOS), the Power-On Self-Test (POST) is executed, and the hardware that is required to start the system is initialized.</p>

<p>2.	<font color="blue">Selecting the bootable device:</font> Either from the UEFI boot firmware or from the BIOS, a bootable device is located.</p>

<p>3.	<font color="blue">Loading the boot loader:</font> From the bootable device, a boot loader is located. On RHEL, this is usually GRUB 2.</p>

<p>4.	<font color="blue">Loading the kernel:</font> The boot loader may present a boot menu to the user or can be configured to automatically start a default operating system. To load Linux, the kernel is loaded together with the initramfs. The initramfs contains kernel modules for all hardware that is required to boot, as well as the initial scripts required to proceed to the next stage of booting. On RHEL 8, the initramfs contains a complete operational system (which may be used for troubleshooting purposes).</p>

<p>5.	<font color="blue">Starting /sbin/init:</font> Once the kernel is loaded into memory, the first of all processes is loaded, but still from the initramfs. This is the /sbin/init process, which on RHEL is linked to Systemd. The udev daemon is loaded as well to take care of further hardware initialization. All this is still happening from the initramfs image.</p>

<p>6.	<font color="blue">Processing initrd.target:</font> The Systemd process executes all units from the initrd.target, which prepares a minimal operating environment, where the root file system on disk is mounted on the /sysroot directory. At this point, enough is loaded to pass to the system installation that was written to the hard drive.</p>

<p>7.	<font color="blue">Switching to the root file system:</font> The system switches to the root file system that is on disk and at this point can load the Systemd process from disk as well.</p>

<p>8.	<font color="blue">Running the default target:</font> Systemd looks for the default target to execute and runs all of its units. In this process, a login screen is presented, and the user can authenticate. Note that the login prompt can be prompted before all Systemd unit files have been loaded successfully. So, seeing a login prompt does not necessarily mean that your server is fully operational yet.</p>
