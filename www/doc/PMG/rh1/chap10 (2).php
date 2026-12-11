<h1>Chapter 10 Analyzing and Storing Logs</h1>

<hr>
<h2>Goal</h2><br>

locate and accurately interpret relevant system log files for troubleshooting purposes<br><br>

<hr>Title<br>

Processes and the operating system kernel need to be able to record a log of events that happen. These logs can be useful for auditing the system and troubleshooting problems. By convention, the <font color="blue">/var/log</font> directory is where these logs are persistently stored.
A standard logging system based on the Syslog protocol is built into Red Hat Enterprise Linux<br><br>




Syslog messages are handled by two services, <font color="blue">systemd-journald</font> and <font color="blue">rsyslog</font>.<br><br>

The systemd-journald daemon provides an improved log management service that collects messages from the kernel, the early stages of the boot process, standard output and error of daemons as they startup and run, and syslog. It writes these messages to a structured journal<br><br>

Of events that, by default. Does not persist between reboots. This allows syslog messages and events which are missed by syslog to be collected in one central database. The syslog messages are also forwarded by systemd-journald to rsyslog for further processing.<br><br>

The rsyslog service then sorts the syslog messages by type (or facility) and priority, and writes them to persistent files in the <font color="blue">/var/log</font> directory.<br><br>


The rsyslogd service uses the facility and priority of log messages to determine how to Handle them. This is configured by the file <font color="blue">/etc/rsyslog.conf</font> and by *.conf files in <font color="blue">/etc/rsyslog.d</font>.<br><br>

Log file rotation<br>
Logs are " rotated " by the logrotate utility to keep them from filling up the file system containing /var/log/. When a log file is rotated, it is renamed with an extension indicating the date on which it was rotated: the old <font color="blue">/var/log/messages</font> file may become <font color="blue">/var/log/messages-20141030</font> if it is rotated on October 30, 2014. Once the old log file is rotated, a new log file is created and the service that writes to it is notified.<br><br>

After a certain number of rotations , typically after four weeks, the old log file is discarded to free disk space. A cron job runs the logrotate program daily to see if any logs need to be rotated. Most log files are rotated weekly, but logrotate rotates some faster, or slower, or when they reach a certain size.
Configuration of logrotate is not covered in this course. For more information, see the logrotate (8) man page.<br><br>


<?php include($fsrootnotes."redhat/system/logs.php"); ?>
<?php include($fsrootnotes."redhat/system/journalctl.php"); ?>
