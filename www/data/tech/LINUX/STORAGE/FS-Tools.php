<h3>FileSystems Tools</h3>

 <p>After you’ve created a fi lesystem and mounted it to the virtual directory, you may have to manage and maintain it to keep things running smoothly. This section walks through some of the Linux utilities available for managing the fi lesystems on your Linux system. </p>

 <h4>Retrieving Filesystem Stats </h4>

  <p>As you use your Linux system, there’s no doubt that at some point you’ll need to monitor disk performance and usage. A few different tools are available to help you do that: </p>
■ 	df : Displays disk usage by partition <br><br>
■ 	du : Displays disk usage by directory; good for finding users or applications that are taking up the most disk space <br><br>
■ 	iostat : Displays a real-time chart of disk statistics by partition <br><br>
■ 	lsblk : Displays current partition sizes and mount points <br><br>

<p>In addition to these tools, the  /proc and  /sys directories are special fi lesystems that the kernel uses for recording system statistics. Two fi les that can be useful when working with fi lesystems are the  /proc/partitions and  /proc/mounts fi les, which provide information on system partitions and mount points, respectively. Additionally, the  /sys/block directory contains separate directories for each mounted drive, showing partitions and kernel-level stats.</p> 

<p>Some filesystems, such as ext3 and ext4, allocate a specific number of inodes when created. An inode is an entry in the index table that tracks files stored on the filesystem. If the filesystem runs out of inode entries in the table, you can’t create any more files, even if space is available on the drive. Using the  -i option with the  df command will show you the percentage of inodes used on a filesystem and can be a lifesaver.</p> 


<h4>Filesystem Tools </h4>

 <p>Linux uses the e2fsprogs package of tools to provide utilities for working with ext fi lesystems (such as ext3 and ext4). The most popular tools in the e2fsprogs package are</p> 
■ blkid : Display information about block devices, such as storage drives <br><br>
■ chattr : Change file attributes on the filesystem <br><br>
■ debugfs : Manually view and modify the filesystem structure, such as undeleting a file or extracting a corrupted file <br><br>
■ dumpe2fs : Display block and superblock group information <br><br>
■ e2label : Change the label on the filesystem <br><br>
■ resize2fs : Expand or shrink a filesystem <br><br>
■ tune2fs : Modify filesystem parameters <br><br>


<p>These tools help you fine-tune parameters on an ext filesystem, but if corruption occurs on the filesystem, you’ll need the fsck program.
The XFS filesystem also has a set of tools available for tuning the filesystem. You’ll most likely use the following:</p>

■ xfs_admin: Display or change filesystem parameters such as the label or UUID assigned<br><br>
■ xfs_db: Examine and debug an XFS filesystem<br><br>
■ xfs_fsr: Improve the organization of mounted filesystems<br><br>
■ xfs_info: Display information about a mounted filesystem, including the block sizes and sector sizes, as well as label and UUID information<br><br>
■ xfs_repair: Repair corrupted or damaged XFS filesystems<br><br>

Although these ext and XFS tools are useful, they can’t help fix things if the filesystem itself has errors. For that, the fsck program is the tool to use:
$ sudo fsck -f /dev/sdb1 fsck from util-linux 2.31.1 e2fsck 1.44.1 (24-Mar-2018)
Pass 1: Checking inodes, blocks, and sizes
Pass 2: Checking directory structure
Pass 3: Checking directory connectivity
Pass 4: Checking reference counts
Pass 5: Checking group summary information
/dev/sdb1: 11/655360 files (0.0% non-contiguous), 66753/2621440 blocks
$


<p>The fsck program is a front end to several different programs that check the various filesystems to match the index against the actual files stored in the filesystem, such as the e2fsck program used in this example. If any discrepancies occur, run the fsck program in repair mode, and it will attempt to reconcile the discrepancies and fix the filesystem. If the fsck program is unable to repair the drive on the first run, try running it again a few times to fix any broken files and directory links. If running the fsck program multiple times doesn’t repair the drive, you may have to resort to reformatting the drive and losing any data on it.</p>
