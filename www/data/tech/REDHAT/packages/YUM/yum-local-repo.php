
<h3>Local Repository</h3>
<font color="blue">#createrepo  <i>directory</i></font> make a directory to be  packages repository<br>
NB: createrepo package must be installed and has dependencies with these packages (deltarpm , python-deltarpm)<br><br>

<font color="blue">yum repolist</font> list of repositories<br>

<h4>Repositories Configuration</h4>




<h4>Upgrading the System Off-line with ISO and Yum</h4>
<ol>
<li>mkdir <i>mount_dir</i><br>
<li>mount -o loop <i>iso_name</i> <i>mount_dir</i><br>
<li>cp <i>mount_dir</i>/media.repo   /etc/yum.repos.d/new.repo<br>
<li>Add the following line into the /etc/yum .repos.d/new.repo file:baseurl=file://mount_dir<br>
<li>yum update<br>
<li>umount <i>mount_dir</i><br>
<li>rmdir <i>mount_dir</i><br>
<li>rm /etc/yum.repos.d/new.repo<br><br>
</ol>
 
NB : the -o loop option is required to mount the file as a block device.<br><br>
