<h3>Scheduling one-time tasks with at</h3>


daemon (atd)<br>
The atd daemon provides 26 queues, a to z , with jobs in alphabetically later queues getting less system priority<br><br>

<h4>Syntax</h4>
<font color="blue">[root@lab ~]# at <i>time</i> <i>task</i></font><br><br>

timespec definition in the references.<br>
<font color="green">
<ul>
<li>now +5min<br>
<li>teatime tomorrow (teatime is 16:00)<br>
<li>noon +4 days<br>
<li>5pm august 3 2016<br>
</ul>
</font>


Example<br>
<font color="blue">[root@lab ~]# at now +5min < myscript</font><br>
<p>than typing all the commands by hand in a terminal window. When entering commands by hand, you can finish your input by pressing Ctrl+D.</p>


Inspecting jobs<br>
To get an overview of the pending jobs for your user, use the command <font color="blue">atq</font> or, alternatively, the alias <font color="blue">at  -l</font>.<br><br>


<font color="blue">[root@redhat ~]# atrm 3</font> Delete at Job 3<br>
<font color="blue">[root@redhat ~]# atq<br></font><br>


<fieldset><legend><font color="red">Application</font></legend>
<br>
<font color="blue">[root@redhat ~]#touch script</font><br>
<font color="blue">[root@redhat ~]#vi script</font><br>
edit with "touch /home/user1/Desktop/Test-at"<br>
<font color="blue">[root@redhat ~]#chmod 777 script</font><br>
<font color="blue">[root@redhat ~]#at now +3min < /home/user1/script</font><br>
</fieldset>