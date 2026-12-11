<h3>Ports and Services</h3>

<a target="_blank" href="/data/tech/REDHAT/NETWORK/Netstat.dav" >netstat</a>&nbsp; &nbsp; | &nbsp; &nbsp;
<a target="_blank" href="/data/tech/REDHAT/NETWORK/ss.dav" >ss </a><br><br>


<font color="blue">[root@lab ~]# netstat</font> network statistics<br>
<font color="blue">[root@lab ~]# netstat -a</font>  all<br>
<font color="blue">[root@lab ~]# netstat -t</font>  specify TCP connections<br>
<font color="blue">[root@lab ~]# netstat -u</font>  specify UDP connections<br>
<font color="blue">[root@lab ~]# netstat -r</font>  show routage table<br>
<font color="blue">[root@lab ~]# netstat -c</font>  show in real time<br><br>



<font color="blue">[root@lab ~]# ss</font> Display Sockets Statistics<br><br>



Check opened port
<ol>
<li><font color="blue">[root@redhat ~]# nc -<i>Transport_protocol</i> -z <i>Host</i> <i>Port</i></font><br><br>
<li><font color="blue">[root@redhat ~]# telnet <i>Host</i> <i>Port</i></font><br><br>
</ol>

<font color="blue">[root@redhat ~]# nc -u -z 10.0.0.7 53</font><br><br>
<font color="blue">[root@redhat ~]# nc -t -z 10.0.0.7 80</font><br><br>