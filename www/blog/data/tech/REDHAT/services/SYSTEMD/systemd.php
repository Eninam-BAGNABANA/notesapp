<h3>systemd</h3>

System startup and server processes are managed by the systemd System and Service Manager.<br><br>


Daemons are processes that wait or run in the background performing various tasks. <br>
Generally, daemons start automatically at boot time and continue to run until shutdown or until they are manually stopped. <br>
By convention, the names of many daemon programs end in the letter "d".<br>


<p>To listen for connections, a daemon uses a socket.
This is the primary communication channel with local or remote clients.</p>


<h4>A bit of history</h4>
For many years, process ID1 of Linux and UNIX systems has been the init process.<br>
This process Was responsible for activating other services on the system and is the origin of the term "init system." <br>
Frequently used daemons were started on systems at boot time with SystemV and LSB init scripts. <br>
These are shell scripts, and may vary from one distribution to another. <br>
Less frequently used daemons were started on demand by another service, such as initd or xinetd, which listens for client connections. <br>
These systems have sever all imitations, which are addressed with systemd.<br><br>


In Red Hat Enterprise Linux 7, process ID1 is systemd, the new init system. A few of the new Features provided by system include:<br>
<font color="blue">
•Parallelization capabilities, which increase the boot speed of a system.<br>
•On-demand starting of daemons without requiring a separate service.<br>
•Automatic service dependency management, which can prevent long timeouts, such as by not Starting a network service when the network is not available.<br>
•A method of tracking related processes together by using Linux control groups.<br>
</font>

