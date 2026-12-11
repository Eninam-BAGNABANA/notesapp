<h3>Devices</h3>


<h4>Commands</h4>

<font color="blue">[root@redhat ~]# lspci –<i>options</i></font> Shows all devices currently connected to the PCI (Peripheral Component Interconnect) bus. <a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-lspci"> [+]</a><br><br>


<font color="blue">[root@redhat ~]# lsusb</font> Lists USB (Universal Serial Bus) devices currently connected to the machine.<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-lsusb"> [+]</a><br><br>


<font color="blue">[root@redhat ~]# lsgpio</font> Lists Purpose Input/Output (GPIO) devices currently connected to the machine.<br><br>



<p>Hotplug is the term used to refer to the detection and configuration of a device
while the system is running, such as when a USB device is inserted. The Linux
kernel has supported hotplug features since version 2.6, allowing most system
buses (PCI, USB, etc.) to trigger hotplug events when a device is connected or
disconnected.</p>


<p>As new devices are detected, udev searches for a matching rule in the pre-defined rules stored in the
directory /etc/udev/rules.d/. The most important rules are provided by the distribution, but new
ones can be added for specific cases.</p>




<h4>Information Files</h4>

<p>This kind of information is kept in special files in the directories /proc and /sys.</p>

<p>These directories are mount points to filesystems not present in a device partition, but only in RAM
space used by the kernel to store runtime configuration and information on running processes. Such
filesystems are not intended for conventional file storage, so they are called pseudo-filesystems and
only exist while the system is running.</p>

<p>The /proc directory contains files with information
regarding running processes and hardware resources. Some of the important files in /proc for
inspecting hardware are:</p>

<font color="blue">/proc/cpuinfo</font> : Lists detailed information about the CPU(s) found by the operating system.<br>
<font color="blue">/proc/meminfo</font> : Lists detailed information about the Memory found by the operating system.<br>
<font color="blue">/proc/interrupts</font> : A list of numbers of the interrupts per IO device for each CPU.<br>
<font color="blue">/proc/ioports</font> : Lists currently registered Input/Output port regions in use.<br>
<font color="blue">/proc/dma</font> : Lists the registered DMA (direct memory access) channels in use.<br>


<p>Files inside the /sys directory have similar roles to those in /proc. However, the /sys directory has
the specific purpose of storing device information and kernel data related to hardware, whilst /proc
also contains information about various kernel data structures, including running processes and
configuration.</p>


<p>Another directory directly related to devices in a standard Linux system is /dev. Every file inside
/dev is associated with a system device, particularly storage devices. A legacy IDE hard drive, for
example, when connected to the motherboard’s first IDE channel, is represented by the file /dev/hda.
Every partition in this disk will be identified by /dev/hda1, /dev/hda2 up to the last partition found.</p>

<p>Removable devices are handled by the udev subsystem, which creates the corresponding devices in
/dev. The Linux kernel captures the hardware detection event and passes it to the udev process,
which then identifies the device and dynamically creates corresponding files in /dev, using predefined
rules.</p>

<p>In current Linux distributions, udev is responsible for the identification and configuration of the
devices already present during machine power-up (coldplug detection) and the devices identified
while the system is running (hotplug detection). Udev relies on SysFS, the pseudo filesystem for
hardware related information mounted in /sys.</p>

