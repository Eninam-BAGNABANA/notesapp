<h3>The systemd initialization</h3>

<p>The  systemd approach introduced a major paradigm shift in how Linux systems manage services. Services can now be started when the system boots, when a particular hardware component is attached to the system, when certain other services are started, and so on. 
Some services can be started based upon a timer. </p>


<h4>Exploring Unit Files</h4>
<p>The easiest way to start exploring systemd is through the systemd units. A unit defines a service, a group of services, or an action. Each unit consists of a name, a type, and a  configuration file. There are currently 12 different systemd unit types:</p>
■ 	automount<br>
■ 	device<br>
■ 	mount<br>
■ 	path<br>
■ 	scope<br>
■ 	service<br>
■ 	slice<br>
■ 	snapshot<br>
■ 	socket<br>
■ 	swap<br>
■ 	target<br>
■ 	timer<br><br>


The systemctl utility is the main gateway to managing systemd and system services. Its basic syntax is as follows:<br>
systemctl [OPTIONS...] COMMAND [NAME...]<br>

You can use the systemctl utility to provide a list of the various units currently loaded in your Linux system. <br>
