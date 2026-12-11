<h3>Secure Copy (SCP)</h3>

Based on SSH , scp can be used to transfer files between machines over a secure, encrypted connection. In its
design, it is very similar to rcp.<br><br><br>


<b>transfer a local file to a remote system</b><br>

To transfer a local file to a remote system, use a command in the following form:<br>

<text ID="cmd">scp <i>localfile</i> <i>username</i>@<i>hostname</i>:<i>remotefile</i></text><br><br>



For example, if you want to transfer taglist.vim to a remote machine named
penguin.example.com, type the following at a shell prompt:<br><br>

<pre>
~]$ scp taglist.vim USER@penguin.example.com: .vim/plugin/taglist.vim

USER@penguin.example.com's password:
taglist.vim 100% 144KB 144.5KB/s
00:00
</pre>

<b>transfer a remote file to the local system</b><br>
To transfer a remote file to the local system, use the following syntax:<br>
<text ID="cmd">scp <i>username</i>@<i>hostname</i>:<i>remotefile</i> <i>localfile</i></text><br>


For instance, to download the .vimrc configuration file from the remote machine, type:<br><br>

<pre>
~]$ scp USER@penguin.example.com: .vimrc .vimrc
USER@penguin.example.com's password:
.vimrc 100% 2233 2.2KB/s
00:00
</pre>