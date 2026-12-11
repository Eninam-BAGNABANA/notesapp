<h3>SMB Server</h3>


<hr>

<h4>Application</h4>

<font color="blue">
[root@redhat ~]# mkdir /SAMBA-SHARE<br>
[root@redhat ~]# chmod 777 /SAMBA-SHARE/<br>
[root@redhat ~]# chown -R nobody:nobody /SAMBA-SHARE<br>
[root@redhat ~]# yum install *samba*<br>


[root@redhat ~]# vi /etc/samba/smb.conf</font><br><br>

<hr>
<fieldset><legend><font color="red">/etc/samba/smb.conf Configuration Example</font></legend>
[homes]<br>
browseable = yes<br><br>


[global]<br>
	workgroup = WORKGROUP<br>
	netbios name = redhat<br>
	security = user<br><br>

[Anonymous]<br>
	comment = Anonymous File Server Share<br>
	path = /SAMBA-SHARE<br>
	browsable =yes<br>
	writable = yes<br>
	guest ok = yes<br>
	read only = no<br>
	force user = nobody<br><br>


Go to the bottom of the configuration file, and add the following share configuration:<br><br>
[sambafiles]<br>
comment = samba files<br>
path = /SAMBA-SHARE<br>
writable = yes<br>
valid user = root, user1, user2<br><br>


</fieldset>
<hr>


<font color="blue">[root@redhat ~]# smbpasswd -a user1</font><br>
New SMB password:<br>
Retype new SMB password:<br>
Added user user1.<br><br>

<font color="blue">[root@redhat ~]# smbpasswd -a nobody</font><br>

<font color="blue">
[root@redhat ~]# systemctl start smb.service<br>
[root@redhat ~]# systemctl enable smb.service<br><br>

[root@redhat ~]# systemctl start nmb.service<br>
[root@redhat ~]# systemctl enable nmb.service<br><br>

[root@redhat ~]# firewall-cmd --permanent --add-service=samba<br>
[root@redhat ~]# firewall-cmd --reload<br></font>




 <p>Browse mapping Network on Windows Desktop</p>


<font color="blue">[root@redhat ~]# touch /SAMBA-SHARE/SAMBA-TEST</font><br>

Verify file on Windows Desktop


