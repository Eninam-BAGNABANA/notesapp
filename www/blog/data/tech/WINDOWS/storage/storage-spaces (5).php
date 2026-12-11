<h3>Storage Spaces</h3><br>


<b>Storage layout</b><br>

Configure this feature to define the number of disks from the storage pool that you want to allocate to a virtual disk. Valid options include:<br><br>

<font color="blue">	Simple</font>. A simple space has data striping but no redundancy. In data striping, logically sequential data is segmented across all disks in such a way that it provides access for these sequential segments to different physical storage drives. Striping makes it possible to access multiple segments of data concurrently. Do not host important data on a simple volume, because it provides no failover capabilities when the disk that is storing the data fails. This is similar to the striped volumes discussed earlier.<br><br>

<font color="blue">	Two-way and three-way mirrors</font>. Mirror spaces maintain two or three copies of the data that they host (two data copies for two-way mirrors and three data copies for three-way mirrors). Data duplication happens with every write to ensure that all data copies are always current. Mirror spaces also stripe the data across multiple physical drives. Mirror spaces provide the benefit of greater data throughput and lower access latency. They also do not introduce a risk of corrupting at-rest data, and do not require the extra journaling stage when writing data. Two-way mirrors are similar to the mirrored volumes discussed earlier.<br><br>

<font color="blue">	Parity</font>. A parity space is similar to RAID 5. Storage Spaces stores data, along with parity information, striped across multiple physical drives. Parity enables Storage Spaces to continue servicing read and write requests even when a drive has failed. Parity always rotates across available disks to enable I/O optimization. Storage Spaces requires a minimum of three physical drives for parity spaces. Parity spaces have increased resiliency through journaling. There is no equivalent to parity in volumes on dynamic disks.<br><br>



<b>Windows Volumes</b>

<ul>
<li>Simple volume
<li>Spanned volume
<li>Striped volume
<li>Mirrored volume
<li>RAID 5 Volume
</ul>



<font color="blue">Simple Volume</font> - The equivalent of a partition on a basic disk. A simple volume must reside on a single disk and cannot be extended beyond the space available on that disk.<br><br>

<font color="blue">Spanned Volume</font> - A spanned volume can span multiple physical disk drives or be comprised of multiple, non-contiguous volumes on a single disk drive. Spanned volumes avoid many of the limitations inherent in simple volumes.<br><br>

<font color="blue">Striped Volume </font>- Also referred to as RAID 0, disk striping involves splitting data into multiple parts and writing each part to a different disk drive (a process which is reversed when the data is read back). The disks involved in this process are referred to as a stripe set. The key purpose of striping is to increase disk performance.<br><br>

<font color="blue">Mirrored Volume</font> - Also referred to as RAID 1, disk mirroring involves writing the same data to two drives such that if one drive fails an exact copy of the data is available on the second disk. The primary purpose of disk mirroring is data redundancy and disaster recovery.<br><br>

<font color="blue">RAID 5 Volume</font> - RAID 5 is a variation of volume striping. With RAID 5 striping is used in conjunction with parity error checking such that the data can continue to be used in the event that one of the drives fails. The parity information can also be used to restore data in the event of a failure using a technique known as regeneration. RAID 5 requires 3 or more disks and is designed to provide fault tolerance.<br><br>
