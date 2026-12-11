<h3>Server Message Block (SMB)</h3>


<p>You just learned how to use NFS for accessing file systems on remote computers. NFS is
fast and convenient, but it also has an major disadvantage: it works only between Linux
and UNIX machines. To offer access to other types of clients, you’ll need to use a filesharing
protocol that is available on those clients as well. The Common Internet File
System (CIFS) is such a protocol, and it is offered by the Linux Samba server. You’ll learn how to set up a Samba server to offer file shares.<br><br>

- Samba is a very versatile service that you can use for different purposes on your
network. Apart from sharing files, it can share printers and also offer Windows domain
services such as directory services. <br><br>

- You can even integrate Samba into an Active Directory
domain and make it a member server of Active Directory. This means that all users in
Active Directory get easy access to the resources you offer on the Samba server. The most popular use of Samba, however, is as a file server.</p>




<h4>Mounting SMB File Systems</h4>
<p>To ensure the best possible compatibility for file exchange between different operating
systems, Samba is a common solution. On Red Hat Enterprise Linux, you can
configure the Samba server to provide access to clients using the Server Message
Block (SMB) or Common Internet File System (CIFS) protocols to access these
shares. You can also set up Red Hat Enterprise Linux as a client to
servers that are offering SMB or CIFS shares, which allows Red Hat servers to
access Windows shares directly. This procedure can be applied to mount SMB-compatible shares
that are offered from any platform, so it works on Windows shares and on Linux shares.</p>



<p>NOTE Different terminology is used when talking about SMB-based services.
The standard protocol that is offered by Windows servers is known as the Server
Message Block (SMB) protocol. This protocol on Linux is implemented by the Samba server. 
CIFS is a dialect of SMB, and it is rather common that SMB and CIFS are used interchangeably.</p>



<hr>
<h4>Mounting SMB Shares</h4>

<font color="blue">[root@redhat ~]# mount -t cifs -o user=guest //192.168.122.200/data /mnt</font>


<h4>Authenticating to SMB Shares</h4>

<font color="blue">[root@redhat ~]# mount -o username=sambauser1 //server/share /somewhere</font>

<hr>
<h4>Mounting SMB Shares Through fstab</h4>

<p>When mounting SMB file systems through /etc/fstab, you need to consider a specific
challenge: You need to specify the user credentials that are needed to issue the
mount. On an NFS share, this is not necessary because the user who accesses the
shared file system by default does so using his own credentials. While mounting a
Samba share through /etc/fstab, these user credentials are normally specified with
the username= and password= mount options, but it is not a good idea to put these
in clear text in the /etc/fstab file.</p>


<p>As an alternative to specifying credentials in the /etc/fstab file directly, you can consider
using a credentials file. When using a credentials file, the credentials file itself
contains the username, password, and (optionally) the domain you want to connect
to. When using a credentials file, it is mandatory to secure the file. The best way
to secure it is by putting it in the home directory of the root user, set the owners to
root:root, and set the permission mode 600. The contents of the creds file can look like</p>

Example of a Credentials File<br><br>

username=linda<br>
password=secret<br>
domain=mydomain<br>


<p>To use a credentials file when mounting from the command line, you can include
the -o credentials= filename option, as in the following:<br><br>

<font color="blue">[root@redhat ~]# mount -t cifs -o credentials=/root/creds //server1/data /mnt/data</font><br><br>

To do the same from the /etc/fstab file, the following line needs to be included in
/etc/fstab:<br><br>
//server1/data /mnt/data cifs _netdev,, x-systemd. automount,credentials=/root/creds 0 0</p>


