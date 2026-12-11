<h3>Disks</h3>

<p><font color="blue">/dev/sda</font> A hard disk that uses the SCSI driver. Used for SCSI and SATA disk
devices. Common on physical servers but also in VMware virtual machines.</p>

<p><font color="blue">/dev/hda</font> The (legacy) IDE disk device type. You will seldom see this device type on
modern computers.</p>

<p><font color="blue">/dev/vda</font> A disk in a KVM virtual machine that uses the virtio disk driver. This is the
common disk device type for KVM virtual machines.</p>

<p><font color="blue">/dev/xvda</font> A disk in a Xen virtual machine that uses the Xen virtual disk driver. You
see this when installing RHEL as a virtual machine in Xen. RHEL 7
cannot be used as a Xen hypervisor, but you might see RHEL 7 virtual
machines on top of the Xen hypervisor using these disk types.</p>


<p><font color="blue">/dev/nvme</font> </p>


<p>As you can see, all disk device names end with the letter a. That is
because it is the first disk that was found in your server. The second SCSI disk, for
instance, would have the name /dev/sdb. If many disks are installed in a server, you
can have up to /dev/sdz and even beyond. After /dev/sdz, the kernel continues creating
devices with names like /dev/sdaa and /dev/sdab.</p>

