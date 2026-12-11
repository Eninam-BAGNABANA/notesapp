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
<img src="/data/TECH/redhat/system/process-states.jpg"><br><br>


Process state (S) displays as:<br>
D = Uninterruptable Sleeping<br>
R = Running or Runnable<br>
S = Sleeping<br>
T = Stopped or Traced<br>
z = Zombie<br><br>



<b>Zombie</b> <BR>

<p>Il s'agit d'un état de processus impossible à gérer car le parent du processus zombie a disparu et l'enfant existe toujours,
mais ne peut plus être géré car le parent est nécessaire pour gérer ce processus.</p>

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

<img src="/data/TECH/redhat/system/process-life-cycle.png"><br>


<h4>Commands</h4>

<font color="blue">[root@serverX -]# pstree</font> Display Processes Family Tree <BR>
<font color="blue">[root@serverX -]# top</font> show process <BR>
<font color="blue">[root@serverX -]# top –p <i>PID</i></font> show process details <BR>
<font color="blue">[root@serverX -]# top –p 1</font> show process details of PID 1 Process<BR>
<font color="blue">[root@serverX -]# ps</font> User manual process status <BR>
<font color="blue">[root@serverX -]# ps aux</font> all executed process since system starting status <BR>
<font color="blue">[root@serverX -]# ps -ef</font> See the Exact Command Used to Start Processes <BR><br>


<font color="red">Commands</font><br><br>
<font color="blue">[root@serverX -]# nohup <i>cmd</i></font> allow process to execute after terminal close<BR>





