<h3>Virtualization</h3>

<h4>Goal</h4>

To create and use Red Hat Enterprise Linux virtual machines with Kernel-based Virtual Machine (KVM) and libvirt.<br><br>

Red Hat’s default virtual machine (VM) solution,<br>
the Kernel-based Virtual Machine (KVM)<br><br>


Before installing Red Hat Enterprise Linux (RHEL), you need the right hardware.<br>
You’ll need to have a physical system with a 64-bit CPU capable of hardware Virtualization<br><br>


Qemu= virtualization emulator = red hat hypervisor<br>
KVM= software which use qemu<br><br>


If you want to know if your machine support virtualization open /proc/cpuinfo if you see flags:vmx,svm then your machine support virtualization
Vmx (intel) svm (AMD)<br><br>




<h4>Files and directories</h4>
/var/lib/libvirt<br>
/var/lib/libvirt/images/ default directory to save virtual OS images<br>
/etc/init.d/libvirtd  virtualisation service<br>
/etc/libvirt/qemu<br>
/etc/libvirt/qemu/networks/….xml virtual network config file<br><br>


<h4>Managing VMs</h4>
virt-manager open GUI VM manager<br>
virt-install <br><br>

virt-install<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/Virtualization/cmd-virt-install"> [+]</a><br>

virsh <a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/Virtualization/cmd-virsh"> [+]</a><br>



