<h3>Grub</h3>

<h4>Files and Directories</h4>
/boot/grub2/<br>
/boot/grub2/grub.cfg<br>
/etc/default/grub<br>


<h4>Understanding GRUB 2</h4>
<p>The GRUB 2 boot loader makes sure that you can boot Linux. GRUB 2 is installed
in the boot sector of your server’s hard drive and is configured to load a Linux kernel
and the initramfs:</p>

<p>■ The kernel is the heart of the operating system, allowing users to interact with
the hardware that is installed in the server.</p>

<p>■ The initramfs contains drivers that are needed to start your server. It contains
a mini file system that is mounted during boot. In it are kernel modules that
are needed during the rest of the boot process (for example, the LVM modules
and SCSI modules for accessing disks that are not supported by default).</p>



<p>Normally, GRUB 2 works just fine and does not need much maintenance. In some
cases, though, you might have to change its configuration. To apply changes to the
GRUB 2 configuration, the starting point is the <b>/etc/default/grub</b> file. In this file,
you’ll find options that tell GRUB what to do and how to do it.</p>


<p>Apart from the configuration in <font color="red">/etc/default/grub</font>, there are a few configuration
files in /etc/grub.d. In these files, you’ll find rather complicated shell code that tells
GRUB what to load and how to load it. You typically do not have to modify it. You
also will not need to modify anything if you want to make it possible to select from
different kernels while booting. GRUB 2 picks up new kernels automatically and
adds them to the boot menu automatically, so nothing has to be added manually.</p>

<p>Based on the configuration files mentioned previously, the main configuration file <font color="red">/
boot/grub2/grub.cfg</font> is created. Even if this looks like a configuration file that can
be manually modified, you should never do that, because it will get overwritten at
some point. This will happen, for instance, after updating the kernel. The RPM
from which the kernel is updated will run a post-installation script that regenerates</p>



<h4>Modifying Default GRUB 2 Boot Options</h4>
<p>To apply modifications to the GRUB 2 boot loader, the file <font color="blue">/etc/default/grub</font> is
your entry point; do not change the contents of the <font color="blue">/boot/grub2/grub.cfg</font> configuration file directly.</p>

<p>The most important line in this file is <font color="red">GRUB_CMDLINE_LINUX</font>, 
which defines how the Linux kernel should be started.</p>

<p>In this line, you can apply permanent fixes to the GRUB 2 configuration. Some likely candidates for
removal are the options rhgb and quiet . These options tell the kernel to hide all
output while booting. That is nice to hide confusing messages for end users, but if
you are a server administrator, you probably just want to remove these options.</p>




