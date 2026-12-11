<h3>Processes</h3>  

<h4>Definition</h4>

Qu’est ce qu’un processus?  <BR>
Programme en cours d’execution en un point de la machine  <BR><BR>


<h4>First process</h4>

■ All processes are descendants of the first system process, which is systemd(1) on a Red Hat Enterprise Linux 7 system <BR>
■ An existing (parent) process duplicates its own address space (fork) to create a new (child) process <BR>
■ Every new process is assigned a unique process ID (PID) <BR> <BR>




A major distinction can be made between two process types:

<p>■ <font color="red">Shell jobs are commands started from the command line.</font> They are associated with the shell that was current when the process was started. Shell jobs are also referred to as interactive processes.</p>

<p>■ <font color="red">Daemons are processes that provide services.</font> They normally are started when a computer is booted and often (but certainly not in all cases) they are running with root privileges.</p>



<p>When a process is started, it can use multiple threads. A thread is a task started by a process and that a dedicated CPU can service. The Linux shell offers tools to manage individual threads. Thread management should be taken care of from within the command.</p>



<h3>Processes States</h3>

<font color="green">
<ul>
<li>Running or Runnable 
<li>Sleeping or waiting
<li>Stopped
<li>Zombie
</ul>
</font>
<img src="/data/tech/redhat/system/process-states.jpg"><br><br>


Process state (S) displays as:<br><br>
D = Uninterruptable Sleeping<br>
R = Running or Runnable<br>
S = Sleeping<br>
T = Stopped or Traced<br>
z = Zombie<br><br>



<h4>Zombie</h4>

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

<img src="/data/tech/redhat/system/process-life-cycle.png"><br>




<h4>Commands</h4>


<font color="blue">[root@serverX -]# top</font> show process 
<a target="_blank" href="index.php?fdoc=/DATA/OS/LINUX/PROCESS/cmd-top"> [+]</a><br>
<font color="blue">[root@serverX -]# top –p <i>PID</i></font> show process details <BR>
<font color="blue">[root@serverX -]# top –p 1</font> show process details of PID 1 Process<BR>
<font color="blue">[root@serverX -]# ps</font> User manual process status <BR>
<font color="blue">[root@serverX -]# ps aux</font> all executed process since system starting status <BR>
<font color="blue">[root@serverX -]# ps -ef</font> See the Exact Command Used to Start Processes <BR><br>
<font color="blue">[root@redhat -]# nohup <i>cmd</i></font> allow process to execute after terminal close<BR>
<font color="blue">[root@redhat -]# pstree</font> Display Processes tree<BR>
<font color="blue">[root@redhat -]# pidof <i>Command</i></font> Display The command PID<BR>





