<h3>Remote Access</h3>

<p>Most Linux system Administrators are keen on those software solutions that ease their day-to-day Server operations. There are a number of tools that can be used to manage a Linux server from a web dashboard. These includes </p>

<font color="green">
<ul>
<li>Webmin, 
<li>Cockpit, 
<li>ispconfig, 
<li>virtualmin, 
<li>cpanel e.t.c.
</ul></font>

<p>Cockpit allows you to administer your Linux machine from a web browser and perform system tasks with a mouse. With cockpit you can start containers, administer storage, configure networks, and inspect logs. This tool is friendly enough for those new to Linux and useful for seasoned admins too.</p><br>

<font color="blue">[user@linux ~]$ sudo apt install cockpit</font><br><br>


<p>The Cockpit web console can be accessed on the URL [https://(serverip or hostname):9090/]. If you have a ufw firewall, allow access to the port in the firewall.</p>

<p><font color="blue">[user@linux ~]$ sudo ufw allow 9090/tcp</font><br><br>
Then open your web browser and type your server ip address, or domain name and port 9090. You will get a warning message for the certificate.</p>


<p>SSH yes, but just install xrdp on the Linux machine and Remote Desktop connection into it from windows
sudo apt install xrdp</p>