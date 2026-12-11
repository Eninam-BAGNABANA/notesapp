<h3>Secure Copy (SCP)</h3>

Based on SSH , scp can be used to transfer files between machines over a secure, encrypted connection. In its
design, it is very similar to rcp.<br><br><br>


<b>transfer a local file to a remote system</b><br>

To transfer a local file to a remote system, use a command in the following form:<br>

<font color="blue">scp <i>localfile</i> <i>username</i>@<i>hostname</i>:<i>remotefile</i></font><br><br>



For example, if you want to transfer taglist.vim to a remote machine named
penguin.example.com, type the following at a shell prompt:<br><br>

~]$ scp taglist.vim USER@penguin.example.com: .vim/plugin/taglist.vim<br><br>

USER@penguin.example.com's password:<br>
taglist.vim 100% 144KB 144.5KB/s<br>
00:00<br><br>


<b>transfer a remote file to the local system</b><br>
To transfer a remote file to the local system, use the following syntax:<br>
<font color="blue">scp <i>username</i>@<i>hostname</i>:<i>remotefile</i> <i>localfile</i></font><br>


For instance, to download the .vimrc configuration file from the remote machine, type:<br><br>

~]$ scp USER@penguin.example.com: .vimrc .vimrc<br>
USER@penguin.example.com's password:<br>
.vimrc 100% 2233 2.2KB/s<br>
00:00<br>