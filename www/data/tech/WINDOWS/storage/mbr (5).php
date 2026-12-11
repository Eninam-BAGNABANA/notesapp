<h3>Master Boot Record (MBR)</h3>

The Master Boot Record (MBR) is the information in the first sector of any hard disk or diskette that identifies how and where an operating system is located so that it can be boot (loaded) into the computer's main storage or random access memory.<br><br>


<b>MBR disks</b><br>
The MBR contains the partition table for a disk and a small amount of executable code called the master boot code. Partitioning a disk creates the MBR automatically on the first sector of the hard disk. The MBR contains a four-partition entry table that describes the size and location of a disk partition by using 32-bit logical block addressing (LBA) fields. Most Windows 10 editions, such as the 32-bit and 64-bit versions that run on motherboards with BIOS firmware, require an MBR-partitioned system disk and are not bootable with a larger capacity disk. Newer motherboards enabled with Unified Extensible Firmware Interface (UEFI) can read both MBR and the newer GPT disks.<br><br>


<b>Features of MBR disks</b><br>
The MBR partition scheme has been in use for a long time. It supports both current and older desktop operating systems, such as the MS-DOS and Microsoft Windows Server 4.0 operating systems.
Consequently, most operating systems today support the MBR partition scheme. However, the MBR partition scheme imposes certain restrictions, including:
 
<ul>
<li><font color="blue">Four partitions on each disk</font>. MBR-based disks are limited to four partitions. 
<li>All of these can be primary partitions, or one can be an extended partition with logical volumes inside. You can configure the extended partition to contain multiple volumes.
<li><font color="blue">A 2 TB-maximum partition size</font>. A partition cannot be larger than 2 TB.
<li><font color="blue">No redundancy provided</font>. The MBR is a single point of failure. If it is corrupt or suffers damage, it can render a computer incapable of starting. MBR disks can be either basic or dynamic disk types.
</ul> 