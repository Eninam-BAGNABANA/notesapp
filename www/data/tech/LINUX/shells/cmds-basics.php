<h3>Linux Basics Commands</h3>



<hr><h4>Change the Working Directory</h4>
<p> Whenever you’re running a shell, you’re working in a
specific directory. The cd command changes the current working directory. For instance,

You can use shortcut characters with the cd command as well. </p>

<font color="red">Syntax</font><br>
<font color="blue">[root@lab ~]# cd <i>directory</i></font><br><br>

<font color="red">Example</font><br>
typing <font color="blue">[root@lab ~]# cd /home/sally</font> changes the current working directory to the /home/sally directory.<br><br>



<hr><h4>Display the Working Directory</h4>

<p> The pwd command displays (“prints” to the screen) the
current working directory. This command is helpful, especially after you have changed
your working directory, to ensure you ended up in the right place.</p>



<hr><h4>Display a Line of Text</h4>

<p>Display a Line of Text The echo command displays the text you enter. For instance,
typing echo Hello causes the system to display the string Hello. This may seem pointless,
but it’s useful in scripts (described in Chapter 9, “Writing Scripts, Configuring Email, and
Using Databases”), and it can also be a good way to review the contents of environment
variables (described later in this chapter, in the section “Using Environment Variables”).</p>


<hr><h4>Time an Operation</h4>

<font color="blue">[root@lab ~]# time <i>Command</i></font><br>

<p>Time an Operation The time command times how long subsequent commands take to
execute. For instance, typing time pwd tells you how long the system took to execute the
pwd command. The time is displayed after the full command terminates. Three times are
displayed: total execution time (aka real time), user CPU time, and system CPU time. The
final two values tell you about CPU time consumed, which is likely to be much less than the
total execution time.</p>



<p>Set Options In its most basic form, the set command displays a wide variety of options
relating to bash shell operation. These options are formatted much like environment variables,
but they aren’t the same things. You can pass various options to set to have it affect
a wide range of shell operations.</p>


<hr><h4>Terminate the Shell</h4>
<font color="blue">[root@lab ~]# exit</font> :terminates any shell<br>
<font color="blue">[root@lab ~]# logout</font> :terminates only login shells<br>


<p> The <font color="blue">exit</font> and <font color="blue">logout</font> commands both terminate the shell. The exit
command terminates any shell, but the logout command terminates only login shells.
Login shells are shell programs that are launched automatically when you initiate a textmode
login as opposed to those that run in xterm windows or other terminal emulators.</p>

<hr>
<font color="blue">[root@lab ~]# cal</font> : Display Current Month Calendar<br>
<font color="blue">[root@lab ~]# cal <i>month</i> <i>year</i> </font> : Display month of year<br>
<font color="blue">[root@lab ~]# cal 5 2030 </font> : Display 5th month of 2030<br><br>


<font color="blue">[root@lab ~]# history <i>n</i></font> : Display n last History Commands<br>
<font color="blue">[root@lab ~]# history 3 </font> : Display 3 last History Commands<br><br>



<font color="blue">[root@linux ~]# nl <i>filename</i></font> :the nl command is used to number the lines of the output<br><br><br>

