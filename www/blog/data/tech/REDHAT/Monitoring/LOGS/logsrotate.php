<h4>Log file rotation</h4>
<p>Logs are " rotated " by the logrotate utility to keep them from filling up the file system containing /var/log/. When a log file is rotated, it is renamed with an extension indicating the date on which it was rotated: the old <font color="blue">/var/log/messages</font> file may become <font color="blue">/var/log/messages-20141030</font> if it is rotated on October 30, 2014. Once the old log file is rotated, a new log file is created and the service that writes to it is notified.</p>

<p>After a certain number of rotations , typically after four weeks, the old log file is discarded to free disk space. A cron job runs the logrotate program daily to see if any logs need to be rotated. Most log files are rotated weekly, but logrotate rotates some faster, or slower, or when they reach a certain size.
 For more information, see the logrotate (8) man page.</p>

Service Name: <font color="red">logrotate.service</font><br><br>

<font color="red">/etc/logrotate.conf</font>  main configuration file<br>
<font color="red">/etc/logrotate.d/</font>  Sub configuration files directory
