<h3>Signals</h3>

Le système et les processus communiquent entre eux en utilisant des signaux (SIGTERM, SIGKILL,…)  <BR>
ces signaux ont des chiffres représentatifs qu’on peut aussi utiliser.  <BR>
La commande suivante montre la liste des signaux et leurs chiffres <BR> <BR>

<img src="/data/tech/redhat/processes/signals.jpg"><br>

<h4>Commands</h4>
<text ID="cmd">[root@serverX -]# kill –l</text>  show signal and their numbers <BR>
<text ID="cmd">[root@serverX -]# kill -<i>signal</i> <i>PID</i></text> stop process with a signal <BR>
<text ID="cmd">[root@serverX -]# kill -15 <i>PID</i></text> stop process and empty it in memory (SIGTERM) <BR>
<text ID="cmd">[root@serverX -]# kill -9 <i>PID</i></text> stop process but not empty it in memory (SIGKILL) <BR>
<text ID="cmd">[root@serverX -]# kill -1 <i>PID</i></text> stop process when terminal close (SIGKILL) <BR><BR>


<font color="blue"><text ID="cmd">[root@serverX -]# killall -SIGTERM httpd</text></font> would send the SIGTERM signal to all active httpd processes <BR> <BR>



<text ID="cmd">[root@serverX -]# pkill - u <i>user</i></text> : Logging users out administratively <BR>
<text ID="cmd">[root@serverX -]# pkill - SIGKILL - u bob</text> <BR><BR>
<text ID="cmd">[root@serverX -]# w -f</text> <BR>
<text ID="cmd">[student@localhost ~]$ pgrep -l -u student</text> <BR> <BR>

<text ID="cmd">[student@localhost ~]$ pstree -p student</text> : Display user Process Tree<BR><BR>