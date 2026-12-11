
<h3> Grand Unified Bootloader (GRUB) </h3>

GRUB Grand Unified Bootloader  Red Hat default boot manager<br>
Tape A on boot time to show grub options. <br>
Tape a to show grub settings <br>

<h4>Settings</h4>
crashkernel = values
values<br>
auto <br>
rhgb <br>
quiet     stop  system running information show<br>
single  enter in root mode without password but in this case you can execute only runlevel 1 scripts (/etc/rc1.d/)<br>

init =  /bin/sh  don’t charge init process files. Mount only file system root (/) in read-only mode<br>

<h4>Boot files</h4>
<font color="blue">/boot/grub/grub.conf</font> contains installed OS list and their boot order<br>
Settings<br>
<font color="red">default=<i>n</i></font> by default start the system number n+1 <br>
<font color="red">timeout=<i>n</i> </font>seconds which permit to choose an option at boot<br>
<font color="red">hiddenmenu</font> hide OS menu<br>
<font color="red">splashimage grub <i>background picture</i></font><br>
<font color="red">title <i>OS name</i></font><br>
<font color="red">root boot <i>partition</i></font> exple (hd0 , 0) hd0 first hard disk 0 first partition<br><br>


<font color="blue">/etc/inittab</font> lists the default runlevel to boot into and the system initialization<br><br>

<h4>commands</h4>
<font color="blue">grub-md5-crypt</font>
<font color="blue">grub-install</font>


<h4>protect boot configuration access</h4>
<font color="blue">#grub-md5-crypt</font>
tape password<br>
it generates password hash<br>
copy it  and add in the file just before the first title<br>
password - -md5 hash<br>


<h4>add an OS entry </h4>
<p>During the boot process, everything is logged to the <font color="blue">/var/log/dmesg</font> file.
You can also use the <font color="blue">dmesg</font> command to query information about the boot process after the system has booted. When the system’s drivers are in place, the kernel executes the /sbin/init program.</p>

<p>The init program is the first process created by the kernel. It is responsible for the rest of the boot process and setting up the environment for the user. First, it consults the /etc/inittab file, which defines how the rest of the boot process will go.
The /etc/inittab file lists the default runlevel to boot into and the system initialization script (/etc/rc.d/rc.sysinit). I describe what a runlevel is and how it is used later in this chapter. Let’s look at the /etc/inittab file to see what the init process goes through:</p><br><br>

In both versions of Red Hat, you can also edit the config file from within the GRUB command line as well. Using the c option to enter the GRUB command line, you can make changes to the config file, reinstall GRUB, or repair a broken config file.<br><br>

<h4>The GRUB Command Line</h4>
<font color="blue">grub –c</font> enter the GRUB command line<br>
<font color="blue">grub> find /grub/grub.conf</font> Load up the GRUB command line to find the disk and partition that contain the grub.conf file<br>
or<br>
<font color="blue">grub> root</font><br>
<font color="blue">grub> setup (hd0)</font> Install GRUB on the drive<br>


