<h3>Logs</h3>

<p>Processes and the operating system kernel need to be able to record a log of events that happen. These logs can be useful for</p>

<font color="green">
📌 auditing the system <br>
📌 and troubleshooting problems
</font>

<p>By convention, the <font color="blue">/var/log</font> directory is where these logs are persistently stored.</p>

A standard logging system based on the Syslog protocol is built into Red Hat Enterprise Linux<br><br>

<p>journald is not a replacement of rsyslogd. It is an additional service that logs information to the journal. In RHEL 8, they are integrated to work together to provide you with the logging information you need.</p>


Syslog messages are handled by two services, <font color="blue">systemd-journald</font> and <font color="blue">rsyslog</font>.<br><br>

The systemd-journald daemon provides an improved log management service that collects messages from the kernel, the early stages of the boot process, standard output and error of daemons as they startup and run, and syslog. It writes these messages to a structured journal<br><br>

Of events that, by default. Does not persist between reboots. This allows syslog messages and events which are missed by syslog to be collected in one central database. The syslog messages are also forwarded by systemd-journald to rsyslog for further processing.<br><br>

The rsyslog service then sorts the syslog messages by type (or facility) and priority, and writes them to persistent files in the <font color="blue">/var/log</font> directory.<br><br>


The rsyslogd service uses the facility and priority of log messages to determine how to Handle them. This is configured by the file <font color="blue">/etc/rsyslog.conf</font> and by *.conf files in <font color="blue">/etc/rsyslog.d</font>.<br><br>