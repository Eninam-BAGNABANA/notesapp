<h3>SMB Client</h3>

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
shows the result of the
smbclient -L command.</p>



<font color="blue">[root@localhost ~]# smbclient -L 192.168.122.201</font><br>
Enter root's password:<br>
Anonymous login successful<br>
Domain=[MYGROUP] OS=[Unix] Server=[Samba 4.1.1]<br>
Sharename Type Comment<br>
--------- ---- -------<br>
data Disk Demo data directory<br>
homedirs Disk LDAP user home directories<br>
IPC$ IPC IPC Service (Samba Server Version 4.1.1)<br>
Anonymous login successful<br>
Domain=[MYGROUP] OS=[Unix] Server=[Samba 4.1.1]<br><br>

Server Comment<br>
--------- -------<br>
LABIPA Samba Server Version 4.1.1<br>
Workgroup Master<br>
--------- -------<br>
MYGROUP LABIPA<br><br>




Listing Samba Shares with net share<br>
Server Comment<br>
--------- -------<br>
LABIPA Samba Server Version 4.1.1<br>
Workgroup Master<br>
--------- -------<br>
MYGROUP LABIPA<br>


<font color="blue">[root@server1 ~]# net share -l</font><br>
Enter root's password:<br>
Anonymous login successful<br>
Enumerating shared resources (exports) on remote server:<br>
Share name Type Description<br>
---------- ---- -----------<br>
sambashare Disk Sambashare<br>
IPC$ IPC IPC Service (Samba Server Version 4.1.12)<br>
textprinter Print textprinter<br>
DummyPrinter Print DummyPrinter<br>