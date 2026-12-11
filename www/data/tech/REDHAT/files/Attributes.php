<h3>Attributes</h3>

<p>When you work with permissions, a relationship always exists between a user or group object and the permissions these user or group objects have on a file or directory. An alternative method of securing files on a Linux server is by working with attributes. Attributes do their work regardless of the user who accesses the file.</p>

<p>As is the case for ACLs, for file attributes a mount option, user_xattr, may have to be enabled. If you are getting an “operation not supported” message while working with user-extended attributes, make sure to set this mount option in the /etc/fstab file.</p>

<p>Many attributes are documented. Some attributes are available but not yet implemented. Do not use them; they bring you nothing. Following are the most useful attributes that you can apply:</p>

•	A This attribute ensures that the file access time of the file is not modified. Normally, every time a file is opened, the file access time must be written to the file’s metadata. This affects performance in a negative way; therefore, on files that are accessed on a regular basis, the A attribute can be used to disable this feature.<br><br>
•	a This attribute allows a file to be added to but not to be removed.<br><br>
•	c If you are using a file system where volume level compression is supported, this file attribute makes sure that the file is compressed the first time the compression engine becomes active.<br><br>
•	D This attribute makes sure that changes to files are written to disk immediately, and not to cache first. This is a useful attribute on important database files to make sure that they do not get lost between file cache and hard disk.<br><br>
•	d This attribute makes sure the file is not backed up in backups where the dump utility is used.<br><br>
•	I This attribute enables indexing for the directory where it is enabled. This allows faster file access for primitive file systems like Ext3 that do not use a B-tree database for fast access to files.<br><br>
•	i This attribute makes the file immutable. Therefore, no changes can be made to the file at all, which is useful for files that need a bit of extra protection.<br><br>
•	j This attribute ensures that on an Ext3 file system the file is first written to the journal and only after that to the data blocks on the hard disk.<br><br>
•	<font color="blue">s</font> This attribute overwrites the blocks where the file was stored with 0s after the file has been deleted. This makes sure that recovery of the file is not possible after it has been deleted.<br><br>
•	u This attribute saves undelete information. This allows a utility to be developed that works with that information to salvage deleted files.<br><br>


Note
<p>Although there are quite a few attributes that can be used, be aware that most attributes are rather experimental and are only of any use if an application is used that can work with the given attribute. For example, it does not make sense to apply the u attribute if no application has been developed that can use this attribute to recover deleted files.</p>


<p>If you want to apply attributes, you can use the chattr command. For example, use chattr +s somefile to apply the attributes to somefile. Need to remove the attribute again? Then use chattr -s somefile and it will be removed. To get an overview of all attributes that are currently applied, use the lsattr command.</p>

