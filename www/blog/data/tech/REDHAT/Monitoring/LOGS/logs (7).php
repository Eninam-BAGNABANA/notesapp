<b>Overview of system log files</b><br>
Log file Purpose<br>

<font color="blue">/var/log/messages</font> Most syslog messages are logged here. The exceptions are
Messages related to authentication and email processing, that Periodically run jobs, and those which are purely debugging-related.<br><br>

<font color="blue">/var/log/secure</font> The log file for security and authentication-related messages anderrors.<br>
<font color="blue">/var/log/maillog</font> The log file with mail server-related messages.<br>
<font color="blue">/var/log/cron</font> The log file related to periodically executed tasks.<br>
<font color="blue">/var/log/boot.log</font> Messages related to system startup are logged here.<br><br>

<?php include("notes/redhat/system/syslog.php"); ?>