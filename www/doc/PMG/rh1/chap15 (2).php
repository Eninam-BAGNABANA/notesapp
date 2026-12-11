<h1>Chapter 15 Using Virtualized Systems</h1>

<h2>Goal</h2>

To create and use Red Hat Enterprise Linux virtual machines with Kernel-based Virtual Machine (KVM) and libvirt.<br><br>

Red Hat’s default virtual machine (VM) solution,<br>
the Kernel-based Virtual Machine (KVM)<br><br>


Before installing Red Hat Enterprise Linux (RHEL), you need the right hardware.<br>
You’ll need to have a physical system with a 64-bit CPU capable of hardware Virtualization<br><br>


Qemu= virtualization emulator = red hat hypervisor<br>
KVM= software which use qemu<br><br>


If you want to know if your machine support virtualization open /proc/cpuinfo if you see flags:vmx,svm then your machine support virtualization
Vmx (intel) svm (AMD)<br><br>


<h4>Necessary Packages</h4>
<font color="blue">qemu-kvm</font> KVM principal package<br>
<font color="blue">python-virtinst</font> command line tools and libraries for VMs creation<br>
<font color="blue">virt-manager</font> GUI VM administration tool<br>
<font color="blue">virt-top</font> VMs statistics commands<br>
<font color="blue">virt-viewer</font> graphical connection to configured Vms<br>
<font color="blue">libvirt</font> C language tools with libvirtd service<br>
<font color="blue">libvirt-client</font> C language toolkit for VM clients<br><br>

<b>Principals Packages to install</b><br>
<font color="blue">qemu-kvm</font> modules de virtualization, hypervisor<br>
<font color="blue">virt-manager</font> VMs GUI manager<br>
<font color="blue">libvirt</font> libvirtd service package<br><br>

<h4>Important files and directories</h4>
<font color="blue">/var/lib/libvirt</font><br>
<font color="blue">/var/lib/libvirt/images/</font> default directory to save virtual OS images<br>
<font color="blue">/etc/init.d/libvirtd</font>  virtualisation service<br>
<font color="blue">/etc/libvirt/qemu</font><br>
<font color="blue">/etc/libvirt/qemu/networks/….xml</font> virtual network config file<br><br>


<h4>Commands</h4>
<font color="blue">virt-manager</font> open GUI VM manager<br>
<font color="blue">virt-install - -prompt</font> install OS in interactive style<br><br>
 
virt-install<br>
options <br>
-n machine name<br>
-r RAM capacity in MB<br>
- - disk path= image path<br>
size= size in Go<br>
-l OS source<br>
-x extra arguments file<br><br>


virsh<br>
Options<br>
list- - all show all machines status<br>
<font color="blue">autostart <i>machinename</i></font> start VM at host boot<br>
<font color="blue">autostart -disable <i>machinename</i></font> deactivate VM autostart at host boot<br>
<font color="blue">start <i>machinename</i></font> start VM<br>
<font color="blue">shutdown <i>machinename</i></font><br>
<font color="blue">destroy <i>machinename</i></font> force machine stop<br>


