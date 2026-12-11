<h3>Redirections</h3>

<p>redirection sends the output of a command to a file. This file doesn’t necessarily need to be a regular file, but it can also be a device file</p>


<h4>Redirections</h4>
<font color="blue">command > file</font> redirect command result in a file<br>
<font color="blue">command >> file</font> don’t overwrite file content but add result at the end<br>
<font color="blue">command < file</font> change standard input of command to a file content<br>
<font color="blue">command << file</font><br>
<font color="blue">command 2> file</font> errors redirection<br>
<font color="blue">command 2> /dev/null</font> discard stderr error messages by redirecting to /dev/null<br>
<font color="blue">command >& file</font> Redirect STDOUT and STDERR to specified file. If file exists, overwrite it. If it does not exist, create it.<br><br>
<font color="blue">command &> file</font> Redirect STDOUT and STDERR to specified file. If file exists, overwrite it. If it does not exist, create it.<br><br>

<font color="blue">command &>> <i>file</i></font> Redirect STDOUT and STDERR to specified file. If file exists, append to it. If it does not exist, create it.<br><br>




[root@redhat ~]# cat /home 2> red2<br>
[root@redhat ~]# cat /home 2>> red2<br><br>


[root@redhat ~]# head < /etc/passwd<br>

<fieldset><legend><font color="red">Examples</font></legend>

<font color="blue">[root@lab ~]# mkdir RH</font><br>
<font color="blue">[root@lab ~]# touch RH/File1</font><br>
<font color="blue">[root@lab ~]# echo "LINUX OS" > RH/File1</font> Redirect "LINUX 0S" to File1<br>
<font color="blue">[root@lab ~]# cat RH/File1</font><br>
<font color="blue">[root@lab ~]# echo "WELCOME" > RH/File1</font><br>
<font color="blue">[root@lab ~]# cat RH/File1</font> "WELCOME" overwrite "LINUX OS"<br>
<font color="blue">[root@lab ~]# echo "LINUX" >> RH/File1</font><br>
<font color="blue">[root@lab ~]# cat RH/File1</font><br>
<font color="blue">[root@lab ~]# touch RH/File2</font><br>
<font color="blue">[root@lab ~]# ls -la 2> RH/File2</font><br>
<font color="blue">[root@lab ~]# cat RH/File2</font> Empty<br>
<font color="blue">[root@lab ~]# cat /home/ 2> RH/File2</font><br>
<font color="blue">[root@lab ~]# cat RH/File2</font><br>
<font color="blue">[root@lab ~]# touch RH/File3</font><br>
<font color="blue">[root@lab ~]# ls -la >& RH/File3</font><br>
<font color="blue">[root@lab ~]# cat RH/File3</font><br>
<font color="blue">[root@lab ~]# cat /home/ >& RH/File3</font><br>
<font color="blue">[root@lab ~]# cat RH/File3</font><br>
<font color="blue">[root@lab ~]# ls -la &> RH/File3</font><br>
<font color="blue">[root@lab ~]# cat RH/File3</font><br>
<font color="blue">[root@lab ~]# cat /home/ &> RH/File3</font><br>
<font color="blue">[root@lab ~]# cat RH/File3</font><br>
<font color="blue">[root@lab ~]# </font><br>



[user1@redhat ~]$ head < /etc/passwd | nl
</fieldset>