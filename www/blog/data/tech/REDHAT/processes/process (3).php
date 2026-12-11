<h2>Processes</h2>  

<b>Definition</b><BR>

Qu’est ce qu’un processus?  <BR>
Programme en cours d’execution en un point de la machine  <BR><BR>


<b>First process</b> <BR>

All processes are descendants of the first system process, which is systemd(1) on a Red Hat Enterprise Linux 7 system <BR>
An existing (parent) process duplicates its own address space (fork) to create a new (child) process <BR>
Every new process is assigned a unique process ID (PID) <BR> <BR>




<h3>Processes States</h3>  <BR>

<font color="green">
<ul>
<li>Running or Runnable 
<li>Sleeping or waiting
<li>Stopped
<li>Zombie
</ul>
</font>
<img src="/learning/notes/redhat/system/process-states.jpg"><br><br>


Process state (S) displays as:<br>
• D = Uninterruptable Sleeping<br>
• R = Running or Runnable<br>
· S = Sleeping<br>
• T = Stopped or Traced<br>
· z = Zombie<br><br>


<h4>Processes Functions</h4>  <BR>
<ul>
<li>fork
<li>exec
<li>wait
</ul>

<img src="/learning/notes/redhat/system/process-life-cycle.png"><br>

<b>Zombie</b> <BR>

Il s'agit d'un état de processus impossible à gérer car le parent du processus zombie a disparu et l'enfant existe toujours,  <BR>
mais ne peut plus être géré car le parent est nécessaire pour gérer ce processus.  <BR>
Un processus zombie est normalement le résultat d'une mauvaise programmation.  <BR> 
Heureusement, les processus de zombies disparaîtront d'eux-mêmes. Parfois ils ne le font pas, et cela peut être un ennui.  <BR>
Dans ce cas, la seule façon de nettoyer vos processus zombie actuels sont en redémarrant votre serveur. <BR> <BR>



<h4>Commands</h4>


<font color="blue">[root@serverX -]# top</font> show process <BR>
<font color="blue">[root@serverX -]# top –p <i>PID</i></font> show process details <BR>
<font color="blue">[root@serverX -]# ps</font> process status <BR>
<font color="blue">[root@serverX -]# ps aux</font> all executed process since system starting status <BR><br>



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

<img src="/learning/notes/redhat/processes/Process-Priority.png"><br><br>


<font color="red">Displaying nice levels with ps</font><br><br>
<font color="blue">[root@redhat ~]# ps axo pid,comm,nice --sort=-nice</font><br><br>


<h4>Launching processes with a different nice level</h4>
<p>Whenever a process is started, it will normally inherit the nice level from its parent. This means
that when a process is started from the command line, it will get the same nice level as the shell
process that it was started from. In most cases, this will result in new processes running with a
nice level of 0.</p>

<p>Unprivileged users are only allowed to set a positive nice level (0 to 19) . Only root can
set a negative nice level (-20 to -1).</p>

<font color="red">Syntax</font><br><br>

<font color="blue">[root@serverX -]# nice <i>cmd</i></font>  start process with nice level of 10<BR>
<font color="blue">[root@serverX -]# nice -n <i>nice-level</i> <i>cmd</i></font>  start process with a specific nice level<BR>
<font color="blue">[root@serverX -]# nice - <i>nice-level</i> <i>cmd</i></font>  start process and change priority to a nice level<BR><BR>

<font color="blue">[root@serverX -]# renice - <i>nice-level</i> <i>PID</i></font>  change running process priority to a nice level<BR>
<font color="blue">[root@serverX -]# renice -n <i>nice-level</i> <i>PID</i></font>  change running process priority to a nice level<BR><br>


<font color="red">Commands</font><br><br>
<font color="blue">[root@serverX -]# nohup <i>cmd</i></font> allow process to execute after terminal close<BR>
<font color="blue">[root@serverX -]# nice - -9 <i>cmd</i></font>  start process and change priority to -9<BR>
<font color="blue">[root@serverX -]# renice - -9 <i>cmd</i></font>  change running process priority to -9<BR>



