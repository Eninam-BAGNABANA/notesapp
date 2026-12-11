
<h3>Default Shell</h3>
<p>Be aware that there are two types of default shells. </p>
<font color="green">
<ol>
<li>The default interactive Shell
<li>The default system shell
</ol></font>



<p><b>■ The default interactive shell</b> is the
shell program a user uses to enter commands, run programs from the command line,
run shell scripts, and so on.</p>

<p><b>■ The default system shell</b> is used by the Linux system to run system shell scripts, typically at startup.</p>


<p>The file /bin/sh is a pointer to the system’s default system shell—normally /bin/bash
for Linux. However, be aware that, on some distributions, the /bin/sh points to a different
shell. For example, on Ubuntu, /bin/sh points to the dash shell, /bin/dash.</p>


<p>When looking at shells, it is important to understand the history and current use of the  /bin/sh file. Originally, this file was the location of the system’s shell. For example, on Unix systems, you would typically find the Bourne shell installed here. On Linux systems, the /bin/sh file is now a symbolic link to a shell. Typically the file points to the Bash shell (bash)  on a CentOS distribution via the readlink command. </p>


Showing to which shell /bin/sh points on a CentOS distribution<br>
<font color="blue">[user@centos ~]$ readlink /bin/sh</font><br>bash<br><br>

It is always a good idea to check which shell the file is linked to. you can see that the /bin/sh file is a symbolic link to the Dash shell (dash). <br><br>

Showing to which shell /bin/sh points on an Ubuntu distribution<br>
<font color="blue">[user@ubuntu ~]$ readlink /bin/sh</font><br>dash<br><br>