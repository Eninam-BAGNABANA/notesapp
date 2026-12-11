<h3>Systemd Units</h3>

The systemctl command is used to manage different types of system objects, called units. <br>
A list of available unit types can be displayed with <font color="blue">[root@redhat ~]# systemctl -t help</font>.<br>



<ul>
<li><b>Service units</b> have a.service extension and represent system services. This type of unit is used to start frequently accessed daemons, such as a webserver.<br><br>
<li><b>Socket units</b> have a.socket extension and represent inter-process communication(IPC)
sockets. Control of the socket will be passed to a daemon or newly started service when a client connection is made. Socket units are used to delay the start of a service at boot time and to start less frequently used services on demand. These are similar in principle to services which use the xinetd super server to start on demand.<br><br>
<li><b>Path units</b> have a.path extension and are used to delay the activation of a service until a specific file system change occurs. This is commonly used for services which uses pool directories, such as a printing system.
</ul>



Service units have a .<i>service</i> extension <br>
Socket units have a .<i>socket</i> extension <br>
Path units have a .<i>path</i> extension <br>

<p>Probably the most important unit type is the service unit. It is used to start processes. You can start any type of process by using a service unit, including daemon processes and commands.</p>


Query the state of only the service units.<br>
<text ID="cmd">[root@localhost student]# systemctl --type=service</text> <br><br>

Query the state of only the sockets units.<br>
<text ID="cmd">[root@localhost student]# systemctl --type=socket</text> <br><br>