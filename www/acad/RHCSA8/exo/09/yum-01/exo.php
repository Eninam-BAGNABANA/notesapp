<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01 : RPM Local Repository</h3>

<ol>
<li>Create your local Repository Directory 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	[root@redhat ~]# mkdir /DATA/DVD/
	</font><br><br>';     }   ?>
<li>Mount your DVD on Repository Directory
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	[root@redhat ~]# mount -o loop /dev/sr0 /DATA/DVD
	</font><br><br>';     }   ?>

<li>Create repository Configuration Files
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    [root@redhat ~]# touch /etc/yum.repos.d/BaseOS.repo<br>
    [root@redhat ~]# touch /etc/yum.repos.d/AppStream.repo


	</font><br><br>';     }   ?>


<li>Configure repository by editing Configuration files
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

[root@redhat ~]# vi /etc/yum.repos.d/BaseOS.repo<br>
-----------------------------------------<br>
[BaseOS]<br>
name=BaseOS<br>
baseurl=file:///DATA/DVD/BaseOS<br>
gpgcheck=0<br>
-------------------------------------------<br><br>

[root@redhat ~]# vi /etc/yum.repos.d/AppStream.repo<br>
-----------------------------------------------<br>
[AppStream]<br>
name=AppStream<br>
baseurl=file:///DATA/DVD/AppStream<br>
gpgcheck=0<br>
------------------------------------------<br>

	</font><br><br>';     }   ?>

<li>Check local repository availability
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	[root@redhat ~]# yum repolist
	</font><br><br>';     }   ?>
<li>Search ftp service
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
     [root@redhat ~]# yum search vsftpd
	</font><br><br>';     }   ?>
<li>Install and Configure FTP Server
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
     [root@lab ~]# yum install *vsftpd*<br>
     edit /etc/vsftpd/vsftpd.conf file by setting YES to anonymous_enable<br>
     [root@lab ~]# firewall-cmd --add-service ftp --permanent
	</font><br><br>';     }   ?>
<li>Create a repository accessible via ftp server
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    [root@lab ~]# mkdir /var/ftp/DVD<br>
    [root@lab ~]# mount -o loop /dev/sr0 /var/ftp/DVD/<br>
    [root@lab ~]# systemctl start vsftpd.service<br>
	</font><br><br>';     }   ?>
<li>Update repository Configuration files
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

[BaseOS]<br>
name=BaseOS<br>
metadata_expire=-1<br>
baseurl=ftp://10.0.0.2/DVD/BaseOS<br>
gpgcheck=0<br><br>


[AppStream]<br>
name=AppStream<br>
metadata_expire=-1<br>
baseurl=ftp://10.0.0.2/DVD/AppStream<br>
gpgcheck=0<br><br>



	</font><br><br>';     }   ?>

<li>Set Security Authorizations
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    <font color="blue">[root@lab ~]# setenforce permissive</font><br>
    <font color="blue">[root@lab ~]# systemctl stop firewalld.service</font><br>
	</font><br><br>';     }   ?>



<li>Check ftp repository availability

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    [root@lab ~]# yum repolist
	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=09/yum-01/exo&mode=on">+ </a>Correction<BR>