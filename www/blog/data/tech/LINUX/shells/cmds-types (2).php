<h3>Using Internal and External Commands</h3>

<p>Linux shell use is fairly straightforward for anybody who’s used a text-mode OS before:
You type a command, possibly including options to it, and the computer executes the
command. For the most part, Linux commands are external—that is, they’re programs
that are separate from the shell.</p>

<p>A few commands are internal to the shell, though, and knowing the distinction can be
important. You should also know some of the tricks that can make using the command
shell easier—how to have the computer complete a long command or filename, retrieve a
command you’ve recently run, or edit a command you’ve recently used (or haven’t yet fully entered).</p>




<p>Internal commands are, as you might expect, built into the shell program. Thus they are
also called <font color="blue">built-in commands</font>. Most shells offer a similar set of internal commands, but
shell-to-shell differences do exist. Internal commands that you’re likely to use enable you to
perform some common tasks:</p>


<h4>Determine built-in Commands</h4>
<p>You can quickly determine if a command is a built-in command by using the <font color="blue">type <i>command</i></font>.
Just enter the command type before the name of the command you wish to check:</p>

<font color="blue">[root@lab ~]# type pwd</font> <br>
pwd is a shell builtin<br>
<br>
<font color="blue">[root@lab ~]# type cd</font> <br>
cd is a shell builtin<br>
<br>
<font color="blue">[root@lab ~]# type bash</font> <br>
bash is /bin/bash<br>
<br>



<p>Some of these internal commands are duplicated by external commands that do the
same thing. But those external commands aren’t always installed on all systems. You can
see if there are internal commands with installed duplicate external commands by using the
-a option on the type command:</p>

<font color="blue">[root@lab ~]# type -a cd</font><br>
cd is a shell builtin<br>

<br>
<font color="blue">[root@lab ~]# type -a pwd</font> <br>
pwd is a shell builtin<br>
pwd is /bin/pwd<br>
<br>


<p>You can see that on this system, there is no external cd command installed. However, it
does have an external pwd command installed.
Keep in mind that even when external commands are installed, the internal command
takes precedence. To access the external command, you must provide the complete external
command path, as in typing /usr/bin/time rather than time.</p>


<h4>Confusion over Internal and External Commands</h4>
<p>When duplicate internal and external commands exist, they sometimes produce subtly
different results or accept different options. These differences may occasionally cause
problems if you are unaware of them. For example, the time built-in command returns
slightly different results than the /usr/bin/time external command:</p>
<font color="blue">$ time pwd</font><br>
/home/Christine<br>
real 0m0.002s<br>
user 0m0.002s<br>
sys 0m0.001s<br>
$<br>
<font color="blue">$ /usr/bin/time pwd</font><br>
/home/Christine<br>
0.00user 0.00system 0:00.04elapsed 24%CPU<br>
(0avgtext+0avgdata 2336maxresident)k<br>
56inputs+0outputs (1major+173minor)pagefaults 0swaps<br>

$<br>
<p>As you can see, bash’s internal time shows the time to execute the pwd command in a
very nice format, while the external time command /usr/bin/time is not only a little
sloppy in appearance, it also provides additional details. Be mindful of the potential
behavior differences between internal and external commands.</p>


<p>When you type a command that’s not recognized by the shell as one of its internal commands,
the shell checks its path to fi nd a program by that name to execute it. The path is a
list of directories in which commands can be found. It’s defined by the $PATH environment

variable, as described shortly in “Using Environment Variables.” A typical user account
has about half a dozen or so directories in its path. You can add and remove directories to
the shell’s path by changing the $PATH environment variable in a shell confi guration fi le, as
described in “Exploring Shell Confi guration” later in this chapter.
You can run programs that aren’t on the path by providing a complete path name on
the command line. For instance, typing ./myprog runs the myprog program in the current
directory. Typing /home/arthur/thisprog runs the thisprog program in the /home/
arthur directory.</p>