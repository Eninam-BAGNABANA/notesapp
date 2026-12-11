<h3>Syslog</h3>

<img src="/DATA/NETWORK/cisco/Monitoring/LOGS/syslog-01.png">


<p>A syslog server saves copies of console messages and can time-stamp them so you can view them at a later time. This is actually rather easy to do. Here would be your configuration on the SF router:</p>
<font color="blue">
SF(config)#logging host 172.16.10.1<br>
SF(config)#service timestamps log datetime msec<br>
</font>

<p>Now all the console messages will be stored in one location that you can view at your
convenience. However, even though I had the messages time-stamped  with the command service timestamps log datetime msec, this doesn’t mean that we’ll know the exact time if using default clock sources. To make sure all devices are synchronized with the same time information, we’ll configure our devices to receive the accurate time information from a centralized server.</p>


<h4>System Message Severity Levels</h4>

<img src="/DATA/NETWORK/CISCO/Monitoring/LOGS/Messages-Levels.jpg"><br><br>

The highest level is level 0 (emergencies). The lowest level is level 7.
