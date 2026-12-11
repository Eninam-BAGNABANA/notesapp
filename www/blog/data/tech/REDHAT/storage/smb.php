<h3>Server Message Block (SMB)</h3>


<p>You just learned how to use NFS for accessing fi le systems on remote computers. NFS is
fast and convenient, but it also has an major disadvantage: it works only between Linux
and UNIX machines. To offer access to other types of clients, you’ll need to use a fi lesharing
protocol that is available on those clients as well. The Common Internet File
System (CIFS) is such a protocol, and it is offered by the Linux Samba server. In this
chapter, you’ll learn how to set up a Samba server to offer fi le shares.
Samba is a very versatile service that you can use for different purposes on your
network. Apart from sharing fi les, it can share printers and also offer Windows domain
services such as directory services. You can even integrate Samba into an Active Directory
domain and make it a member server of Active Directory. This means that all users in
Active Directory get easy access to the resources you offer on the Samba server. The most popular use of Samba, however, is as a file server.</p>




<h4>Mounting SMB File Systems</h4>
<p>To ensure the best possible compatibility for file exchange between different operating
systems, Samba is a common solution. On Red Hat Enterprise Linux, you can
configure the Samba server to provide access to clients using the Server Message
Block (SMB) or Common Internet File System (CIFS) protocols to access these
shares. In Chapter 38 , “Setting up an SMTP Server,” you can read how to set up
such a Samba server. You can also set up Red Hat Enterprise Linux as a client to
servers that are offering SMB or CIFS shares, which allows Red Hat servers to
access Windows shares directly. In this section, you learn how to mount a remote
SMB file system. This procedure can be applied to mount SMB-compatible shares
that are offered from any platform, so it works on Windows shares and on Linux shares.</p>



<p>NOTE Different terminology is used when talking about SMB-based services.
The standard protocol that is offered by Windows servers is known as the Server
Message Block (SMB) protocol. This protocol on Linux is implemented by the Samba server. 
CIFS is a dialect of SMB, and it is rather common that SMB and CIFS are used interchangeably.</p>


<h4>Discovering SMB Shares</h4>
<p>Before an SMB share can be mounted, make sure that the cifs-utils and the sambaclient
RPM packages are installed on the client. Also, you need to add the sambaclient
service to the firewall configuration on the client by using firewall-cmd
--add-service samba-client --permanent; firewall-cmd --reload . After installing
this, you can use the smbclient -L command to discover available SMB shares.</p>

<p>The smbclient command asks for the password of the current user. This is because
smbclient is a very generic utility that allows you to list shares but also to log in
to Samba shares on remote servers and fetch files from the remote server. To list
shares, however, no credentials are required. So, when the command asks for the
password, you may just press Enter . Alternatively, you can use the -Uusername
option with smbclient , to authenticate using a valid Samba user account.
You’ll read more about this in Chapter 38 . Listing 23.1 shows the result of the
smbclient -L command.</p>



[root@localhost ~]# smbclient -L 192.168.122.201
Enter root's password:
Anonymous login successful
Domain=[MYGROUP] OS=[Unix] Server=[Samba 4.1.1]
Sharename Type Comment
--------- ---- -------
data Disk Demo data directory
homedirs Disk LDAP user home directories
IPC$ IPC IPC Service (Samba Server Version
4.1.1)
Anonymous login successful
Domain=[MYGROUP] OS=[Unix] Server=[Samba 4.1.1]

Server Comment
--------- -------
LABIPA Samba Server Version 4.1.1
Workgroup Master
--------- -------
MYGROUP LABIPA




Listing 23.2 Listing Samba Shares with net share
Server Comment
--------- -------
LABIPA Samba Server Version 4.1.1
Workgroup Master
--------- -------
MYGROUP LABIPA
[root@server1 ~]# net share -l
Enter root's password:
Anonymous login successful
Enumerating shared resources (exports) on remote server:
Share name Type Description
---------- ---- -----------
sambashare Disk Sambashare
IPC$ IPC IPC Service (Samba Server Version 4.1.12)
textprinter Print textprinter
DummyPrinter Print DummyPrinter

<hr>
<font color="blue">
[root@redhat ~]# man chmod<br>
[root@redhat ~]# mkdir /SAMBA-SHARE<br>

[root@redhat ~]# chmod 777 /SAMBA-SHARE/<br>
[root@redhat ~]# chown -R nobody:nobody /SAMBA-SHARE<br>
[root@redhat ~]# yum install *samba*<br>


[root@redhat ~]# vi /etc/samba/smb.conf</font><br><br>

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

Verify file on Wndows Desktop

<hr>
<h4>Mounting SMB Shares</h4>

mount -t cifs -o user=guest //192.168.122.200/data /mnt


<h4>Authenticating to SMB Shares</h4>

mount -o username=sambauser1 //server/share /somewhere

<hr>
Mounting SMB Shares Through fstab

When mounting SMB file systems through /etc/fstab, you need to consider a specific
challenge: You need to specify the user credentials that are needed to issue the
mount. On an NFS share, this is not necessary because the user who accesses the
shared file system by default does so using his own credentials. While mounting a
Samba share through /etc/fstab, these user credentials are normally specified with
the username= and password= mount options, but it is not a good idea to put these
in clear text in the /etc/fstab file.


As an alternative to specifying credentials in the /etc/fstab file directly, you can consider
using a credentials file. When using a credentials file, the credentials file itself
contains the username, password, and (optionally) the domain you want to connect
to. When using a credentials file, it is mandatory to secure the file. The best way
to secure it is by putting it in the home directory of the root user, set the owners to
root:root, and set the permission mode 600. The contents of the creds file can look
like Listing 23.3 .

Listing 23.3 Example of a Credentials File
username=linda
password=secret
domain=mydomain


To use a credentials file when mounting from the command line, you can include
the -o credentials= filename option, as in the following:
mount -t cifs -o credentials=/root/creds //server1/data /mnt/data
To do the same from the /etc/fstab file, the following line needs to be included in
/etc/fstab:
//server1/data /mnt/data cifs _netdev,, x-systemd. automount,credentials=/root/creds 0 0


