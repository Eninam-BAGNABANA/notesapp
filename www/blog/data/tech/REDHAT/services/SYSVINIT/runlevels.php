<h3>Runlevels</h3>
<p> 
Each runlevel also has a directory called /etc/rc.d/rc#.d, where # is the runlevel (from 0 to 6). 
These different directories contain scripts to tell the system which services should be started or stopped at the particular runlevel.</p>


<h4>Commands</h4>
<font color="blue">[root@redhat ~]# init <i>runlevel</i></font> restart system in a runlevel<br>
<font color="blue">[root@redhat ~]# runlevel</font> show current runlevel<br>
<font color="blue">[root@redhat ~]# who -r</font> show current runlevel<br><br>

<h4>running levels</h4>

0 Halt<br>
1 Single-user mode<br>
2 Multiuser with partial services<br>
3 Full multiuser with networking (text mode)<br>
4 Not used<br>
5 Full multiuser graphical mode (provides a GUI desktop login)<br>
6 Reboot<br>
