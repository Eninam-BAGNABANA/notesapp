<h3>Linux Basics Commands</h3>



<hr><h4>Change the Working Directory</h4>
<p> Whenever you’re running a shell, you’re working in a
specific directory. The cd command changes the current working directory. For instance,

You can use shortcut characters with the cd command as well. </p>

<font color="red">Syntax</font><br>
<font color="blue">[root@lab ~]# cd <i>directory</i></font><br><br>

<font color="red">Example</font><br>
typing <font color="blue">[root@lab ~]# cd /home/sally</font> changes the current working directory to the /home/sally directory.<br><br>




<p><font color="blue">[root@linux ~]# pwd </font>Display the Working Directory. The pwd command displays (“prints” to the screen) the
current working directory. This command is helpful, especially after you have changed
your working directory, to ensure you ended up in the right place.<br><br></p>




<p><font color="blue">[root@linux ~]# echo "<i>Text</i>"</font>Display a Line of Text. The echo command displays the text you enter. For instance,
typing echo Hello causes the system to display the string Hello. This may seem pointless,
but it’s useful in scripts , and it can also be a good way to review the contents of environment
variables.<br><br></p>



<p><font color="blue">[root@linux ~]# time <i>command</i></font>Time an Operation The time command times how long subsequent commands take to
execute. For instance, typing time pwd tells you how long the system took to execute the
pwd command. The time is displayed after the full command terminates. Three times are
displayed: total execution time (aka real time), user CPU time, and system CPU time. The
fi nal two values tell you about CPU time consumed, which is likely to be much less than the
total execution time.<br><br></p>



<p><font color="blue">[root@linux ~]# set</font> : Bash All Settings. Set Options In its most basic form, the set command displays a wide variety of options
relating to bash shell operation. These options are formatted much like environment variables,
but they aren’t the same things. You can pass various options to set to have it affect
a wide range of shell operations.<br><br></p>


<hr><h4>Terminate the Shell</h4>
<p> The <font color="blue">exit</font> and <font color="blue">logout</font> commands both terminate the shell. The exit
command terminates any shell, but the logout command terminates only login shells.
Login shells are shell programs that are launched automatically when you initiate a textmode
login as opposed to those that run in xterm windows or other terminal emulators.</p>


