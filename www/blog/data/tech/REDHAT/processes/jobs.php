<h3>Jobs</h3>


<h4>Managing Shell Jobs</h4>
<p>When a user types a command, a shell job is started. If no particular measures have
been taken, the job is started as a foreground process, occupying the terminal it was
started from until it has finished its work. As a Linux administrator, you need to
know how to start shell jobs in the foreground or background and what can be done to manage shell jobs.</p>




<p>Job control is a command shell feature allowing a single shell instance to run and manage multiple commands. Without job control, apparent shell forks a child process to run a command, sleeping until the child process exits. When the shell prompt redisplays, the parent shell has returned. With job control, commands can be selectively suspended, resumed, and run asynchronously, allowing the shell to return for additional commands while child processes run.</p>


■ Any command can be started in the background by appending an ampersand (&) to the command line.<BR>
■ The bash shell displays a job number (unique to the session) and the PID of the new child process.<BR>
■ The command shell does not wait for the child process and redisplays the shell prompt. <BR> <BR>


Background jobs can reconnect to the controlling terminal by being brought to the foreground<BR>
Using the fg command with the job ID(%job number).<BR><BR>

<font color="red">Syntax</font><BR>
<font color="blue">[user1@redhat ~]$ fg %<i>Job-ID</i> </font><BR><BR>

<font color="red">Example</font><BR>
<font color="blue">
[student@localhost ~]$ fg %2 <BR>
[student@localhost ~]$ fg %1 </font><BR><BR>

The ps option j displays job information, including the initial command shell of each session. <BR>
<font color="blue">[student@localhost ~]$ ps j </font><BR><BR>


To restart the process in the background, use the bg command with the same job ID.<BR>
<font color="blue">[student@localhost ~]$ bg %2</font> <BR>


<table><tr> <td>     



<fieldset><legend><font color="red"><h4>Application 1</h4></font></legend>

<font color="blue">
[student@localhost ~]$ ls -l & <BR>
[student@localhost ~]$ top & <BR>
[student@localhost ~]$ sleep 100000 & <BR>
[student@localhost ~]$ sleep 200000 & <BR>
[student@localhost ~]$ jobs <BR><BR>


[student@localhost ~]$ fg %2 <BR>
[student@localhost ~]$ fg %1 </font><BR><BR>

</fieldset></td>

<td valign="top"><fieldset><legend><font color="red"><h4>Application 2</h4></font></legend>

<font color="blue">
[student@localhost ~]$ firefox & <BR>
[student@localhost ~]$ sleep 100000 & <BR>
[student@localhost ~]$ sleep 200000 & <BR>
[student@localhost ~]$ jobs <BR><BR>


[student@localhost ~]$ fg %2 <BR>
[student@localhost ~]$ fg %1 </font><BR><BR>

</fieldset></td>

</tr></table>

