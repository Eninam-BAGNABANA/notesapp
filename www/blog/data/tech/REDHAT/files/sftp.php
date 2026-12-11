<h3>SFTP Utility</h3>

USING THE SFTP UTILITY
The sftp utility can be used to open a secure, interactive FTP session. In its design, it is similar to ftp except that it uses a secure, encrypted connection.
To connect to a remote system, use a command in the following form:<br><br>

<font color="blue">sftp username@hostname</font><br><br><br>

For example, to log in to a remote machine named penguin.example.com with john as a user name, type:<br>
~]$ sftp john@penguin.example.com<br>
john@penguin.example.com's password:<br>
Connected to penguin.example.com.<br>
sftp><br>
After you enter the correct password, you will be presented with a prompt. The sftp utility accepts a set of commands similar to those used by ftp .<br>


<h4>sftp Commands</h4>
<font color="blue">ls [directory]</font>	List the content of a remote directory. If none is supplied, a current working directory is used by default.<br>
<font color="blue">cd directory</font>	Change the remote working directory to directory.<br>
<font color="blue">mkdir directory</font>	Create a remote directory.<br>
<font color="blue">rmdir path</font>	Remove a remote directory.<br>
<font color="blue">put localfile [remotefile]</font>	Transfer localfile to a remote machine.<br>
<font color="blue">get remotefile [localfile]</font>	Transfer remotefile from a remote machine.<br><br>

For a complete list of available commands, see the sftp(1) manual page.