<h3>journalctl</h3>

Finding events with journalctl<br>
The systemd journal stores logging data in a structured, indexed binary file. This data includes extra information about the log event. For syslog events, this can include the facility and priority of the original message, for example.<br><br>


In Red Hat Enterprise Linux 7, the systemd journal is stored in /run/log by default.
and its contents are cleared after a reboot. This setting can be changed by the system administrator and is discussed elsewhere in this course.<br><br>


Store the system journal permanently<br>
By default, the systemd journal is kept in /run/log/ journal, which means it is cleared when the system reboots.<br><br>

<h4>Commands</h4>
<font color="blue">[root@lab ~]# journalctl</font> show Log entries<br>
<font color="blue">[root@lab ~]# journalctl -n</font> shows the last 10 log entries<br>
<font color="blue">[root@lab ~]# journalctl -n 3</font> shows the last 3 log entries<br>
<font color="blue">[root@lab ~]# journalctl -p <mark>priority</mark></font> Filter output based on priorities<br>
<font color="blue">[root@lab ~]# journalctl -p err</font> shows only err priority log entries<br><br>

<font color="blue">[root@lab ~]# journalctl -f</font><br>
outputs the last 10 lines of the journal and continues to output new journal entries as they get written to the journal<br><br>

<font color="blue">[root@lab ~]# journalctl --since today</font> shows only today log entries<br>
<font color="blue">[root@lab ~]# journalctl --since "2018-12-10 20:30:00" --until "2018-12-12 12:00:00"</font><br><br>

In addition to the visible content of the journal, there are fields attached to the log entries that can only be seen when verbose output is turned on.<br>
<font color="blue">[root@lab ~]# journalctl -o verbose</font><br>
Verbose Settings<br>
<font color="red">_COMM</font> The name of the command<br>
<font color="red">_EXE</font> The path to the executable for the process<br>
<font color="red">_PID</font> The PID of the process<br>
<font color="red">_UID</font> The UID of the user running the process<br>
<font color="red">_SYSTEMD_UNIT</font> The systemd unit that started the process<br><br>


More than one of these can be combined. For example, the following query shows all journal
entries related to processes started by the systemd unit file sshd. service, which also have PID 1182:<br>

<font color="blue">[root@lab ~]# journalctl _SYSTEMD_UNIT=sshd.service _PID=1182</font><br>


