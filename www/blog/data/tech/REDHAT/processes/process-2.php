<h2>Processes</h2>  

<b>Definition</b><BR>

Qu’est ce qu’un processus?  <BR>
Programme en cours d’execution en un point de la machine  <BR><BR>


<b>First process</b> <BR>

All processes are descendants of the first system process, which is systemd(1) on a Red Hat Enterprise Linux 7 system <BR>
An existing (parent) process duplicates its own address space (fork) to create a new (child) process <BR>
Every new process is assigned a unique process ID (PID) <BR> <BR>



<h3>Processes States</h3>

<font color="green">
<ul>
<li>Running or Runnable 
<li>Sleeping or waiting
<li>Stopped
<li>Zombie
</ul>
</font>
<img src="/data/OS/redhat/system/process-states.jpg"><br><br>


Process state (S) displays as:<br>
D = Uninterruptable Sleeping<br>
R = Running or Runnable<br>
S = Sleeping<br>
T = Stopped or Traced<br>
z = Zombie<br><br>



<b>Zombie</b> <BR>

Il s'agit d'un état de processus impossible à gérer car le parent du processus zombie a disparu et l'enfant existe toujours,  <BR>
mais ne peut plus être géré car le parent est nécessaire pour gérer ce processus.  <BR>
Un processus zombie est normalement le résultat d'une mauvaise programmation.  <BR> 
Heureusement, les processus de zombies disparaîtront d'eux-mêmes. Parfois ils ne le font pas, et cela peut être un ennui.  <BR>
Dans ce cas, la seule façon de nettoyer vos processus zombie actuels sont en redémarrant votre serveur. <BR> <BR>



<h4>Processes Functions</h4>
<ul>
<li>fork
<li>exec
<li>wait
<li>exit
</ul>

<img src="/data/OS/redhat/system/process-life-cycle.png"><br>




<h4>Commands</h4>


<font color="blue">[root@serverX -]# top</font> show process <BR>
<font color="blue">[root@serverX -]# top –p <i>PID</i></font> show process details <BR>
<font color="blue">[root@serverX -]# top –p 1</font> show process details of PID 1 Process<BR>
<font color="blue">[root@serverX -]# ps</font> User manual process status <BR>
<font color="blue">[root@serverX -]# ps aux</font> all executed process since system starting status <BR>
<font color="blue">[root@serverX -]# ps -ef</font> See the Exact Command Used to Start Processes <BR><br>



<h4>Processes priorities</h4>
<p>There are exactly 40 different levels of niceness a process can have.

These nice levels range from -20 to 19. By default, processes will inherit their nice level from
their parent, which is usually 0. </p>  

<p>It is the CPU scheduling priority, higher vales (+19) mean lower priority, and lower values (-20) mean higher priority (inverse relationship).</p>


<font color="red">Displaying nice levels with top</font><br><br>

top NI field display nice levels of processes<br>

<p>The top command can be used to interactively view (and manage) processes. In a default
configuration, top will display two columns of interest to the nice level: NI with the actual nice
level, and PR, which displays the nice level as mapped to a larger priority queue, with a nice level
of -20 mapping to a priority of 0 and a nice level of +19 mapping to a priority of 39.</p>

<img src="/data/OS/redhat/processes/Process-Priority.png"><br><br>


<font color="red">Displaying nice levels with ps</font><br><br>
<font color="blue">[root@redhat ~]# ps axo pid,comm,nice --sort=-nice</font><br><br>


<h4>Launching processes with a different nice level</h4>
<p>Whenever a process is started, it will normally inherit the nice level from its parent. This means
that when a process is started from the command line, it will get the same nice level as the shell
process that it was started from. In most cases, this will result in new processes running with a nice level of 0.</p>

<p>Unprivileged users are only allowed to set a positive nice level (0 to 19) . Only root can
set a negative nice level (-20 to -1).</p>

<font color="red">Syntax</font><br><br>


<font color="red">nice Command</font><br><br>
<font color="blue">[root@serverX -]# nice <i>cmd</i></font>  start process with nice level of 10<BR>
<font color="blue">[root@serverX -]# nice firefox</font>  start firefox process with nice level of 10<BR><br>

<font color="blue">[root@serverX -]# nice -n <i>nice-level</i> <i>cmd</i></font>  start process with a specific nice level<BR>
<font color="blue">[root@serverX -]# nice -n 5 firefox</font>  start Firefox process with nice level 5<BR>
<font color="blue">[root@serverX -]# nice -n -15 firefox</font>  start Firefox process with nice level 15<BR>
<font color="blue">[root@serverX -]# nice - <i>nice-level</i> <i>cmd</i></font>  start process and change priority to a nice level<BR>
<font color="blue">[root@serverX -]# nice - -9 firefox</font>  start process and change priority to -9<BR><BR>


<font color="red">renice Command</font><br><br>
<font color="blue">[root@serverX -]# renice - <i>nice-level</i> <i>PID</i></font>  change running process priority to a nice level<BR>
<font color="blue">[root@serverX -]# renice -n <i>nice-level</i> <i>PID</i></font>  change running process priority to a nice level<BR>
<font color="blue">[root@serverX -]# renice - -9 38877</font>  change running process priority to -9<BR><br>



<font color="red">Commands</font><br><br>
<font color="blue">[root@serverX -]# nohup <i>cmd</i></font> allow process to execute after terminal close<BR>



Le système et les processus communiquent entre eux en utilisant des signaux (SIGTERM, SIGKILL,…) ces signaux ont des chiffres représentatifs qu’on peut aussi utiliser. La commande suivante montre la liste des signaux et leurs chiffres
kill –l  show signal and their numbers

top show process
top –p PID show process details

ps process status
ps aux all executed process since system starting status

kill -15 PID stop process and empty it in memory (SIGTERM)
kill -9 PID stop process but not empty it in memory (SIGKILL)
kill -1 PID stop process when terminal close (SIGKILL)

killall -SIGTERM hpptd would send the SIGTERM signal to all active httpd processes

nohup cmd allow process to execute after terminal close

nice - -9 cmd  start process and change priority to -9
renice - -9 cmd  change running process priority to -9
NB: the high priority is -19


Zombie 
 This is an unmanageable process state because the parent of the zombie process has disappeared and the child still exists but cannot no longer be managed because the parent is needed to manage that process
A zombie process normally is the result of bad programming. If you’re
lucky, zombie processes will go away by themselves. Sometimes they
don’t, and that can be an annoyance. In that case, the only way to clean up
your current zombie processes is by rebooting your server.


As an administrator, you can tell the kernel to free all memory in buffers
and cache immediately. However, make sure that you do this on test servers
only because, in some cases, it may lead to a crash of the server. To
free the memory in buffers and cache immediately, as root, use the command
echo 3 > /proc/sys/vm/drop_caches.


