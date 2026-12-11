<h1>Chapter 7: Managing storage</h1>

<hr>
<h2>Sommaire</h2>
<font color="green">
Lesson 1: Overview of storage options<br>
Lesson 2: Managing disks, partitions, and volumes<br>
Lesson 3: Maintaining disks and volumes<br>
Lesson 4: Managing Storage Spaces<br>
Lesson 5: Implementing and managing OneDrive<br>
Lesson 6: Working with virtual hard disks<br>
</font>

<hr>
<h2>Lesson 1: Overview of storage options</h2>

<b>Storage Options</b><br>
 
<li>Local and network storage options<br>
<li>Local hard disk<br>
<li>Virtual hard disk<br>
<li>Server-based storage<br><br>
 
<font color="green">Network storage options</font><br>
<li>NAS<br>
<li>SAN<br><br>
 
<font color="green">Cloud-based storage</font><br>
<li>OneDrive<br>
<li>Azure Storage<br><br>


<font color="green">Local hard disk</font><br>
 
The advantages of using local hard disks include:<br>
<li>Availability<br>
<li>Performance.<br> <br> 

The disadvantages of using local hard disks include:<br>
<li>Backup<br>
<li>Physical failures. <br><br>


<font color="green">Virtual hard disk</font><br>
Windows 10 fully supports virtual hard disks. The virtual hard disk (.vhd or .vhdx) file format specifies a virtual hard disk encapsulated in a single file. This disk is capable of hosting native file systems and supporting standard disk operations.<br><br>

 
The advantages of using virtual hard disks include:<br>
<li>Portability. Virtual hard disk files might be easier to move between systems, particularly when you use shared storage.<br>
<li>Backup. A .vhd file represents a single file for backup purposes.<br><br>


The disadvantages of using virtual hard disks include:<br>

<li>Performance. In high I/O scenarios, the additional overhead of using a virtual hard disk can affect performance.
<li>Physical failures. A .vhd file does not protect against cluster failure on the underlying physical disks.<br><br>


Supporting virtual disk formats<br>
Windows 10 supports both the .vhd and .vhdx virtual disk formats. The .vhdx format has a metadata structure that reduces data corruption and improves alignment on large sector disks. Virtual hard disks are limited to 2 TB of storage, whereas the new .vhdx format is suitable for virtual disks up to a supported maximum size of 64 TB.<br><br>


<font color="green">Server-based storage</font><br>
 
Using Windows Server 2016 as a file server gives you central access to your files. Although the file server contains local storage, larger organizations often acquire separate storage systems optimized for performance and security.  <br><br>


The advantages of using server-based storage include:<br>
<li>Redundancy. <br>
<li>Backup. <br>
<li>Performance. <br><br>


The disadvantages of using server-based storage include:<br>
<li>Availability. <br>
<li>Performance. <br><br>


<?php include("notes/windows/storage/nas.php") ?>
<?php include("notes/windows/storage/san.php") ?>
<?php include("notes/windows/storage/onedrive.php") ?>
<?php include("notes/windows/storage/azure-storage.php") ?>



<hr><h2>Lesson 2: Managing disks, partitions, and volumes</h2>


Before you can use a disk in Windows 10, you must prepare it for use. You must first partition the disk by using the master boot record (MBR) partitioning scheme or the globally unique identifier (GUID) partition table-partitioning scheme. After partitioning the disk, you must create and format one or more volumes before an operating system can use the disk. You can use disk management tools to perform disk-related tasks, such as creating and formatting partitions and volumes, assigning drive letters, and resizing disks.<br>


<b>MBR and GPT disks</b><br>
When you install a disk and initialize it for the first time, you must choose between two partitioning schemes, MBR or GPT. 
The following sections describe these partitioning schemes.<br><br>


<?php include("notes/windows/storage/mbr.php") ?>
<?php include("notes/windows/storage/gpt.php") ?>



<b>Disk Management tools</b><br>
You can use the following tools to manage Windows 10 disks and the volumes or partitions that they contain:<br><br>
 
<font color="blue">Disk Management</font>. A GUI for managing disks and volumes, both basic and dynamic, locally or on remote computers. After you select the remote computer that you want to manage, you can perform the same tasks that you typically perform when you use a local computer.<br><br>
 
<font color="blue">DiskPart.</font> A scriptable command-line tool with functionality that is similar to Disk Management, which also includes advanced features. You can create scripts to automate disk-related tasks, such as creating volumes or converting disks to dynamic disks. This tool always runs locally.<br><br>
 
<font color="blue">Windows PowerShell 5.0.</font> Windows PowerShell is a scripting language that accomplishes many tasks in the Windows environment. Starting with Windows PowerShell 3.0, disk management commands are available for use as stand-alone commands or as part of a script.<br><br>




<hr><h2>Lesson 3: Maintaining disks and volumes</h2>

<font color="blue">Disk fragmentation</font><br>
Fragmentation of a file system occurs over time as you save, change, and delete files. Initially, Windows saves files in contiguous areas on a given volume. This is efficient for the physical disk, as the read/write heads are able to access these contiguous blocks most quickly.<br><br>

<font color="blue">Disk Checking</font><br><br>


<font color="blue">File and folder compression</font><br>
Windows 10 supports file compression on an individual-file basis on NTFS-formatted volumes only. The file compression algorithm is a lossless compression algorithm, which means that compressing and decompressing a file results in no data loss. This is different from other types of compression algorithms, where compression and decompression always cause some data loss.<br><br>
 
<font color="blue">Configuring compression</font><br>
You set compression from the properties of a file or folder on the General tab. You click Advanced, and then set or clear the compression attribute.<br><br>


<font color="blue">What are disk quotas?</font><br>
You can use disk quotas to limit each user’s disk space usage. You configure disk quotas on a volume to conserve disk space. Disk quotas enable you to track and restrict disk consumption proactively. You can enable quotas on any NTFS formatted volumes.<br><br>

<?php include("notes/windows/storage/diskpart.php") ?>


<hr><h2>Lesson 4: Managing Storage Spaces</h2>

<?php include("notes/storage/raid.php") ?>
<?php include("notes/windows/storage/storage-spaces.php") ?>


<hr><h2>Lesson 5: Implementing and managing OneDrive</h2>

<?php include("notes/windows/storage/onedrive.php") ?>


<hr><h2>Lesson 6: Working with virtual hard disks</h2>

<?php include("notes/windows/storage/vhd.php") ?>



