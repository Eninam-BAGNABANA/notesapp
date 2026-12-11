<h3>Kickstart</h3>


<h4>Kickstart installation steps</h4>


An ordered process is required to automate the successful installation of Red Hat Enterprise Linux.<br>
Three steps must be taken to perform a Kickstart installation:<br><br>

<font color="green">
1. Create a Kickstart configuration file.<br>
2. Publish the Kickstart configuration file to the installer.<br>
3. Boot Anaconda and point it to the Kickstart configuration file.<br>
</font>



<h4>Create a Kickstart configuration file</h4>

There are two ways to create a Kickstart configuration file:<br><br>

<font color="green">
• Use the <b>system-config-kickstart</b> utility.<br>
• Use a text editor.<br>
</font>


<p>The system-config-kickstart utility presents a number of graphical dialog boxes, takes inputs from the user, then creates a text file with Kickstart directives that correspond to the user's choices. Each dialog box corresponds to a category of questions as ked by the Red Hat installer, Anaconda . Optionally, an existing configuration file can be passed as an argument and system-config-kickstart will use it to populate values for configuration options. system-config-kickstart is provided by the system-config-kickstart package.</p>


<p>Creating a Kickstart configuration file from scratch with a text editor is rare. The Anaconda installer creates a file called <b>/root/anaconda-ks.cfg</b> that contains the Kickstart directives that can be used to generate the freshly installed system . This file makes a good starting point when creating a Kickstart configuration file with a text editor.</p>


The following are some reasons for creating a Kickstart file manually instead of using system config-kickstart:<br><br>

<font color="green">
1. The GUI and/or system-config-kickstart is unavailable.<br>
2. Advanced disk partition configuration instructions are needed. system-config kickstart does not support LVM and software RAID.<br>
3. Individual packages need to be included or omitted (not just groups).<br>
4. More advanced scripting is needed in the %pre and %post sections.<br>
</font>


<p><b>ksvalidator</b> is a utility that checks for syntax errors in a Kickstart configuration file. It will ensure keywords and options are properly used, but it will not validate URL paths, individual packages, or groups, nor any part of <font color="red">%post</font> or <font color="red">%pre</font> scripts. For instance, if the firewall - - disabled directive is misspelled, ksvalidator could produce one of the following errors:</p>


<font color="blue">[student@desktop X] $ ksvalidator /tmp/anaconda-ks.cfg</font><br>
The following problem occurred on line 10 of the kickstart file:<br>
Unknown command : frewall<br><br>

<font color="blue">[student@desktop X] $ ksvalidator /tmp/anaconda-ks.cfg</font><br>
The following problem occurred on line 10 of the kickstart file:<br>
no such option: - - dsabled<br>


<h4>Publish the Kickstart configuration file to Anaconda</h4>
Make the Kickstart configuration file available to the installer:<br><br>

• Network servers: FTP, HTTP, NFS<br>
• DHCP/TFTP server<br>
• USB disk or CD-ROM<br>
• Local hard disk<br><br>

<p>The installer must be able to access the Kickstart file to begin an automated installation.
Although there are several methods to make the Kickstart configuration file available, the most common is through a network server such as an FTP server, a web server, or an NFS server.
Network servers facilitate Kickstart file maintenance because changes only need to be made once and take effect immediately.
Providing Kickstart files on USB or CD-ROM is a not her convenient way to publish configuration
files. The Kickstart configuration file is embedded on the boot media used to start the installation. When changes a remade , new installation media must be generated. It is possible to provide the Kickstart file on a local disk. This allows a quick way to rebuild a development server.</p>



<h4>Boot Anaconda and point it to the Kickstart</h4>
configuration file<br>
Once a Kickstart method is chosen, the installer must be told where the Kickstart file is located.<br>
This is done by passing a ks=LOCATION argument to the installation kernel. The following are some sample specifications:<br><br>

• ks=http://server/dir/file<br>
• ks=ftp://server/dir/file<br>
• ks=nfs:server:/dir/file<br>
• ks=hd:device:/dir/file<br>
• ks=cdrom:/dir/file<br>

<p>For virtual machine installations using the Virtual Machine Manager or virt-manager, the
Kickstart URL can be specified in a box under URL Options. </p>

When installing physical machines<br><br>

■ Boot using installation media and press the Tab key to interrupt the boot process. <br>
■ Enter one of the ks= entries above as a parameter to the installation kernel.<br>