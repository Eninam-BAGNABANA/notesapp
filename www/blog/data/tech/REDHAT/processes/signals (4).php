<h3>Signals</h3>

Le système et les processus communiquent entre eux en utilisant des signaux (SIGTERM, SIGKILL,…)  <BR>
ces signaux ont des chiffres représentatifs qu’on peut aussi utiliser.  <BR>
La commande suivante montre la liste des signaux et leurs chiffres <BR> <BR>

<img src="/data/OS/redhat/processes/signals.jpg"><br>

<h4>Commands</h4>
<font color="blue">[root@serverX -]# kill –l</font>  show signal and their numbers <BR>
<font color="blue">[root@serverX -]# kill -<i>signal</i> <i>PID</i></font> stop process with a signal <BR>
<font color="blue">[root@serverX -]# kill -15 <mark>PID</mark></font> stop process and empty it in memory (SIGTERM) <BR>
<font color="blue">[root@serverX -]# kill -9 <mark>PID</mark></font> stop process but not empty it in memory (SIGKILL) <BR>
<font color="blue">[root@serverX -]# kill -1 <mark>PID</mark></font> stop process when terminal close (SIGKILL) <BR><BR>


<font color="blue">[root@serverX -]# killall -SIGTERM httpd</font> would send the SIGTERM signal to all active httpd processes <BR> <BR>


<h4>Logging users out administratively</h4>
<font color="blue">[root@serverX -]# pkill - u <mark>user</mark></font> <BR>
<font color="blue">[root@serverX -]# pkill - SIGKILL - u bob</font> <BR>
<font color="blue">[root@serverX -]# w -f</font> <BR>
<font color="blue">[student@localhost ~]$ pgrep -l -u student</font> <BR> <BR>


<b>Display user Process Tree</b> <BR>

<font color="blue">[student@localhost ~]$ pstree -p student</font> <BR><BR>