Scheduling one-time tasks with at


daemon (atd)<br>
The atd daemon provides 26 queues, a to z , with jobs in alphabetically later queues getting less system priority<br><br>


Example<br>
<font color="blue">at now +5min < myscript</font>
than typing all the commands by hand in a terminal window. When entering commands by hand, you can finish your input by pressing Ctrl+D.<br><br>


timespec definition in the references.<br>
<font color="green">
<ul>
<li>now +5min<br>
<li>teatime tomorrow (teatime is 16:00)<br>
<li>noon +4 days<br>
<li>5pm august 3 2016<br>
</ul>
</font>


Inspecting jobs<br>
To get an overview of the pending jobs for your user, use the command <font color="blue">atq</font> or, alternatively, the alias <font color="blue">at  -l</font>.<br>