<h1>Chapter 12: IP Services </h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Cisco Discovery Protocol
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Network Time Protocol
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Simple Network Management Protocol (SNMP)
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Syslog
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Configure SSH Connection
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Configure HTTP Connection
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>Domain Name Service
</ul>
</font>


<h2 id="1"></h2><hr><h2>Cisco Discovery Protocol</h2>
<hr><?php  include ($dbcisco."full/LLDP.php");  ?>
<hr><?php  include ($dbcisco."Monitoring/CDP/cdp.php");  ?>


<h2 id="2"></h2><hr><h2>Network Time Protocol</h2>
<hr><?php  include ($dbcisco."Services/ntp.php");  ?>


<h2 id="3"></h2><hr><h2>Simple Network Management Protocol (SNMP)</h2>
<hr><?php include($dbnet."MONITOR/SNMP/snmp.php"); ?>
<hr><?php include($dbnet."MONITOR/snmp/client-server.php");  ?>
<hr><?php include($dbnet."MONITOR/snmp/agent.php");  ?>
<hr><?php include($dbnet."MONITOR/snmp/manager.php");  ?>
<hr><?php include($dbnet."MONITOR/snmp/messages.php"); ?> 
<hr><?php include($dbcisco."Monitoring/SNMP/snmp.php"); ?>


<h2 id="4"></h2><hr><h2>Syslog</h2>
<hr><?php include($dbcisco."Monitoring/LOGS/syslog.php"); ?>


<h2 id="5"></h2><hr><h2>Configure SSH Connection</h2>
<hr><?php  include ($dbcisco."remote/ssh.php");  ?>

<h2 id="6"></h2><hr><h2>Configure HTTP Connection</h2>
<hr><?php  include ($dbcisco."remote/http.php");  ?>

<h2 id="7"></h2><hr><h2>Domain Name Service</h2>
<hr><?php  include ($dbcisco."Services/DNS.php");  ?>

