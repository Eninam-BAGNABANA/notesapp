<h3>Storage</h3>


<p>The most common way to persistently store data on computer systems is using a hard disk drive (HDD). Hard disk drives are physical devices that store data using a set of disk platters that spin around, storing data magnetically on the platters with a movable read/write head that writes and retrieves magnetic images on the platters.</p>

<p>These days another popular type of persistent storage is called a solid-state drive (SSD). These drives use integrated circuits to store data electronically. There are no moving parts contained in SSDs, making them faster and more resilient than HDDs. While currently SSDs are more expensive than HDDs, technology is quickly changing that, and it may not be long before HDDs are a thing of the past.</p>


<p>Linux handles both HDD and SSD storage devices the same way. It mostly depends on the connection method used to connect the drives to the Linux system. This section describes the different methods that Linux uses in connecting and using both HDD and SSD devices.</p>


<h4>Types of Drives</h4>

<p>While HDDs and SSDs differ in the way they store data, they both interface with the Linux system using the same methods. There are three main types of drive connections that you’ll run into with Linux systems:</p>


<p>■ 	Parallel Advanced Technology Attachment (PATA) connects drives using a parallel interface, which requires a wide cable. PATA supports two devices per adapter.</p>
<p>■ 	Serial Advanced Technology Attachment (SATA) connects drives using a serial interface, but at a much faster speed than PATA. SATA supports up to four devices per adapter.</p>
<p>■ 	Small Computer System Interface (SCSI) connects drives using a parallel interface, but with the speed of SATA. SCSI supports up to eight devices per adapter.</p>


<p>When you connect a drive to a Linux system, the Linux kernel assigns the drive device a file in the /dev directory. That file is called a raw device, as it provides a path directly to the drive from the Linux system. Any data written to the file is written to the drive, and reading the file reads data directly from the drive.</p>


<p>For PATA devices, this file is named /dev/hdx, where x is a letter representing the individual drive, starting with a. For SATA and SCSI devices, Linux uses /dev/sdx, where x is a letter representing the individual drive, again, starting with a. Thus, to reference the first SATA device on the system, you’d use /dev/sda, then for the second device /dev/sdb, and so on.</p>


old floppy drive will be identified as /dev/fdO, /dev/fd1,


<p>From Linux kernel version 2.4 onwards, most storage devices are now identified as if they were SCSI
devices, regardless of their hardware type. IDE, SSD and USB block devices will be prefixed by sd.
For IDE disks, the sd prefix will be used, but the third letter will be chosen depending on whether
the drive is a master or slave (in the first IDE channel, master will be sda and slave will be sdb).
Partitions are listed numerically. Paths /dev/sda1, /dev/sda2, etc. are used for the first and second
partitions of the block device identified first and /dev/sdb1, /dev/sdb2, etc. used to identify the first
and second partitions of the block device identified second. The exception to this pattern occurs with
memory cards (SD cards) and NVMe devices (SSD connected to the PCI Express bus). For SD cards,
the paths /dev/mmcblk0p1, /dev/mmcblk0p2, etc. are used for the first and second partitions of the
device identified first and /dev/mmcblk1p1, /dev/mmcblk1p2, etc. used to identify the first and second
partitions of the device identified second. NVMe devices receive the prefix nvme, as in
/dev/nvme0n1p1 and /dev/nvme0n1p2.</p>



<p>In Linux, storage devices are generically referred as block devices, because data is read to and from
these devices in blocks of buffered data with different sizes and positions. Every block device is
identified by a file in the /dev directory, with the name of the file depending on the device type (IDE,
SATA, SCSI, etc.) and its partitions. CD/DVD and floppy devices, for example, will have their names
given accordingly in /dev: a CD/DVD drive connected to the second IDE channel will be identified
as /dev/hdc (/dev/hda and /dev/hdb are reserved for the master and slave devices on the first IDE
channel) and an old floppy drive will be identified as /dev/fdO, /dev/fd1, etc.</p>



<p>From Linux kernel version 2.4 onwards, most storage devices are now identified as if they were SCSI
devices, regardless of their hardware type. IDE, SSD and USB block devices will be prefixed by sd.
For IDE disks, the sd prefix will be used, but the third letter will be chosen depending on whether
the drive is a master or slave (in the first IDE channel, master will be sda and slave will be sdb).
Partitions are listed numerically. Paths /dev/sda1, /dev/sda2, etc. are used for the first and second
partitions of the block device identified first and /dev/sdb1, /dev/sdb2, etc. used to identify the first
and second partitions of the block device identified second. The exception to this pattern occurs with
memory cards (SD cards) and NVMe devices (SSD connected to the PCI Express bus). For SD cards,
the paths /dev/mmcblk0p1, /dev/mmcblk0p2, etc. are used for the first and second partitions of the
device identified first and /dev/mmcblk1p1, /dev/mmcblk1p2, etc. used to identify the first and second
partitions of the device identified second. NVMe devices receive the prefix nvme, as in
/dev/nvme0n1p1 and /dev/nvme0n1p2.</p>



