<h3> File System Organization </h3>
Directory Structure

<p>On a Windows system, the top level of the directory structure is called My Computer. Physical devices, such as hard drives, USB drives, network drives, show up under My Computer and are each assigned a drive letter, such as C: or D:.
The directory structures shown below are provided as examples only. These directories may not be present within the virtual machine environment of this course.</p>
A visual representation of a Windows directory structure:<br>

<img src="/data/OS/redhat/storage/Windows-org.png">


<p>Like Windows, the Linux directory structure, typically called a filesystem, also has a top level. However instead of My Computer, it is called the root directory, and it is symbolized by the slash / character. Additionally, there are no drives in Linux; each physical device is accessible under a directory, as opposed to a drive letter.</p>
The following image shows a visual representation of a typical Linux filesystem:<br>

<img src="/data/OS/redhat/storage/linux-org.png">


<p><font color="blue">/</font> Root Directory</p>


<p><font color="blue">/boot/</font> directory contains static files required to boot the system, for example, the Linux kernel.
These files are essential for the system to boot properly.</p>

<p><font color="blue">/dev/</font> contains device nodes that represent the following device types: devices attached to the system;virtual devices provided by the kernel. These device nodes are essential for the system to function properly </p>

<p><font color="blue">/etc/</font> directory is reserved for configuration files that are local to the machine. It should contain no binaries; any binaries should be moved to /bin/ or /sbin/. The /etc/ directory contains configuration files that are needed while your server boots. Putting /etc on a dedicated device would make your server unbootable.</p>


<p><font color="blue">/etc/sysconfig/network-scripts/</font>  explores various interface configuration files, interface control scripts, and network function files</p>

<p><font color="blue">/lib/</font> directory should only contain libraries needed to execute the binaries in /bin/ and /sbin/.
These shared library images are used to boot the system or execute commands within the root file system.</p>

<p><font color="blue">/media/</font>  contains removable devices directories. directory contains subdirectories used as mount points for removable media such as USB storage media, DVDs, CD-ROMs, and Zip disks.</p>

<p><font color="blue">/run/media/<i>username</i>/<i>mount-name</i></font> contains removable devices directories. directory contains subdirectories used as mount points for removable media such as USB storage media, DVDs, CD-ROMs, and Zip disks.</p>


<p><font color="blue">/home/</font> Home directories where regular users</p>

<p><font color="blue">/var/</font> Variable data specific to this system (ex: website content)</p>

<p><font color="blue">/root/</font>  Home directory for the super user, root.</p>

<p><font color="blue">/bin/</font> Applications binaries</p>

<p><font color="blue">/sbin/</font> System Applications binaries</p>

<p><font color="blue">/tmp/</font>	Contains temporary files that may be deleted without any warning during boot.</p>

<p><font color="blue">/usr/</font>	Contains subdirectories with program files, libraries for these program files, and documentation about them.</p>

<p><font color="blue">/srv/</font>	May be used for data by services like NFS, FTP, and HTTP.</p>

<p><font color="blue">/sys/</font>	Used as an interface to different hardware devices that is managed by the Linux kernel and associated processes.</p>

<p><font color="blue">/proc/</font> Processes Infos Files</p>