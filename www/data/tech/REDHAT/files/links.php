<h3>Physical and Symbolic Links</h3>


<img src="/DATA/OS/REDHAT/Files/LINK-01.jpg"><br><br>

ls -l
second column of ls -l output : number of physical links


<h4>Liens symboliques</h4>
<font color="blue">[root@lab ~]# ln –s <i>source_file</i> <i>destination_file</i></font><br>


<h4>Liens physiques</h4>
<font color="blue">[root@lab ~]# ln  <i>source_file</i> <i>destination_file</i></font><br>


<p>NB: Use Absolute Paths</p>


<p>When you create a file, you give it a name. Basically, this name is a hard link. On a Linux file system, multiple hard links can be created to a file. This can be useful, because it enables you to access the file from multiple different locations. Some restrictions apply to hard links, though:</p>

<font color="green">
•	Hard links must exist all on the same device (partition, logical volume, etc).<br>
•	You cannot create hard links to directories.<br>
•	When the last name (hard link) to a file is removed, access to the file’s data is also removed.<br>
</font>


