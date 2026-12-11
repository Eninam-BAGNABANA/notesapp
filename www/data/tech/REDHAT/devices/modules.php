<h3>Modules</h3>

<p>Les Modules (Généralement apelés Pilotes sous Windows) sont des firmwares qui assurent la communication entre le Kernel  et les périphériques.</p>


<p>Every hardware part requires a software component to control the corresponding device. This software component is
called a kernel module and it can be part of the official Linux kernel or added separately from other sources.</p>


<p>Linux kernel modules related to hardware devices are also called drivers, as in other operating
systems. Drivers for Linux, however, are not always supplied by the device’s manufacturer. Whilst
some manufacturers provide their own binary drivers to be installed separately, many drivers are
written by independent developers. Historically, parts that work on Windows, for example, may not
have a counterpart kernel module for Linux. Nowadays, Linux-based operating systems have strong
hardware support and most devices work effortlessly.</p>


<font color="blue">[root@redhat ~]# lsmod</font>  show all currently loaded modules 
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-lsmod"> [+]</a><br><br>

<font color="blue">[root@redhat ~]# modprobe –l</font>  Available modules (installed or not)<br>
<font color="blue">[root@redhat ~]# modprobe <i>module</i></font> Load and Unload modules
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-modprobe"> [+]</a><br>

<font color="blue">[root@redhat ~]# modinfo <i>module-name</i></font> Display module detailed description
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-modinfo"> [+]</a><br><br>


<h4>Settings Files and Directories</h4>

<font color="blue">/etc/modprobe.d/</font>  : Directory for Customized parameters files for modules<br>
<font color="blue">/etc/modprobe.conf</font> : Customized parameters for modules (May not present on some Systems)<br>
<font color="blue">/etc/modprobe.d/<i>module-name</i>.conf</font> : Module settings File<br><br>
<font color="blue">/etc/modprobe.d/blacklist.conf</font> : can be used to block the loading of the module.For example, to prevent the automatic loading of the module nouveau, the line
"blacklist nouveau" must be added to the file (May not present by default on some Systems)

<p>You can modify the /etc/modprobe.d/blacklist.conf file that already exists on
the system by default. However, the preferred method is to create a separate
configuration file, /etc/modprobe.d/<i>module-name</i>.conf, that will contain settings
specific only to the given kernel module.</p>



<p>Customized parameters for a module can be made persistent by including them in the file
/etc/modprobe.conf or in individual files with the extension .conf in the directory /etc/modprobe.d/.</p>