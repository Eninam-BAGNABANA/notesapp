
<h3>Processes Priorities</h3>

<h4>Nice Priority</h4>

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

PR = NI + 20<br><br>

<img src="/data/tech/redhat/processes/Process-Priority.png"><br><br>


<font color="red">Displaying nice levels with ps</font><br><br>
<font color="blue">[root@redhat ~]# ps axo pid,comm,nice --sort=-nice</font><br><br>


<h4>Launching processes with a different nice level</h4>
<p>Whenever a process is started, it will normally inherit the nice level from its parent. This means
that when a process is started from the command line, it will get the same nice level as the shell
process that it was started from. In most cases, this will result in new processes running with a nice level of 0.</p>

<p>Unprivileged users are only allowed to set a positive nice level (0 to 19) . Only root can
set a negative nice level (-20 to -1).</p>


<h4>nice Command</h4>

<font color="red">Syntax</font><br><br>
<font color="blue">[root@serverX -]# nice <i>cmd</i></font>  start process with nice level of 10<BR>
<font color="blue">[root@serverX -]# nice -n <i>nice-level</i> <i>cmd</i></font>  start process with a specific nice level<BR>
<font color="blue">[root@serverX -]# nice - <i>nice-level</i> <i>cmd</i></font>  start process with a specific nice level<BR><BR>


<font color="red">Examples</font><br><br>
<font color="blue">[root@serverX -]# nice firefox</font>  start firefox process with nice level of 10<BR>
<font color="blue">[root@serverX -]# nice - -9 firefox</font>  start process and change priority to -9<BR>
<font color="blue">[root@serverX -]# nice -n 5 firefox</font>  start Firefox process with nice level 5<BR>
<font color="blue">[root@serverX -]# nice -n -15 firefox</font>  start Firefox process with nice level 15<BR>


<h4>renice Command</h4>
<font color="blue">[root@serverX -]# renice - <i>nice-level</i> <i>PID</i></font>  change running process priority to a nice level<BR>
<font color="blue">[root@serverX -]# renice -n <i>nice-level</i> <i>PID</i></font>  change running process priority to a nice level<BR>
<font color="blue">[root@serverX -]# renice - -9 38877</font>  change running process priority to -9<BR><br>


<h4>PR Priority</h4>

PR = NI + 20<br><br>

<p>There are a total of 140 priorities and two distinct priority ranges implemented in Linux. The first one is a nice value (niceness) which ranges from -20 (highest priority value) to 19 (lowest priority value) and the default is 0, this is what we will uncover in this guide. The other is the real-time priority, which ranges from 1 to 99 by default, then 100 to 139 are meant for user-space.</p>

<font color="red">
<p>But if you see a rt rather than a number as shown in the screenshot below, it basically means the process is running under real-time scheduling priority.</p></font>

