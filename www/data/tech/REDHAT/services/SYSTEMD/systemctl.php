<h3>systemctl Tool</h3>

systemctl is the tool used by Systemd to manage Units


<h4>Syntax</h4>

<text ID="cmd">[root@redhat student]# systemctl <i>option</i> <i>service</i>.<i>unit</i></text>





<h4>Service states</h4>


<table>
  <tr> <td> <b>Loaded</b> </td> <td> Unit configuration file has been processed. </td></tr>
  <tr> <td> <b>active(running)</b> </td> <td>Running with one or more continuing processes.  </td></tr>
  <tr> <td> <b>active(exited)</b> </td> <td>Successfully completed a one-time configuration.  </td></tr>
  <tr> <td> <b>active(waiting)</b> </td> <td> Running but waiting for an event. </td></tr>
  <tr> <td> <b>Inactive</b> </td> <td>Not running.  </td></tr>
  <tr> <td> <b>Enabled</b> </td> <td> Will be started at boot time. </td></tr>
  <tr> <td> <b>Disabled</b> </td> <td>Will not be started at boot time.  </td></tr>
  <tr> <td> <b>Static</b> </td> <td> Cannot be enabled, but may be started by an enabled unit automatically. </td></tr>
  <tr> <td>  </td> <td>  </td></tr>
</table>


<h4>Enable or Disable a service</h4>

Make enable state for a service configure that service to boot at OS Boot time. <br><br>

✔ Enable<br>
<text ID="cmd">[root@redhat ~]# systemctl enable <i>service-name</i></text><br><br>

This command make a symbolic link of Service Unit File in <font color="blue">/etc/systemd/system/multi-user.target.wants/</font> directory<br><br>

✔ Disable<br>
<text ID="cmd">[root@redhat ~]# systemctl disable <i>service-name</i></text><br><br>


<h4>Commands</h4>



<font color="blue"><text ID="cmd">[root@localhost student]# systemctl -t help</text></font> list of available unit types<br>
<font color="blue"><text ID="cmd">[root@localhost student]# systemctl</text></font> Query the state of all units to verify a system startup<br>
<font color="blue"><text ID="cmd">[root@localhost student]# systemctl status sshd.service<br></text></font><br>

Display full informations on a service (example for sshd)<br>
<text ID="cmd">[root@redhat ~]# systemctl -l status sshd.service</text><br><br>




<font color="blue"><text ID="cmd">[root@localhost student]# systemctl list-dependencies <i>UNIT</i></text></font> List units which are required and wanted by the specified unit.
<br><br>
<font color="blue">[root@redhat ~]# systemctl list-units --type service --state active</font> Active Services List<br><br>



<h4>Masking Services</h4>

At times, a system may have conflicting services installed. For example, there are multiple methods to manage networks <br>
(network and Network Manager) and firewalls (iptables and firewalld).<br> 
To prevent an administrator from accidentally starting a service, that service may be masked.<br> 
Masking will create a link in the configuration directories so that if the service is started, nothing will happen.<br><br>


NB:<br>
■  A disabled service will not be started automatically at boot or by other unit files, but can be started manually. <br>
■  A masked service cannot be started manually or automatically.<br><br>


Example<br>
<text ID="cmd">[root@localhost student]# systemctl mask network</text>  Masking Network Service<br>
<text ID="cmd">[root@localhost student]# systemctl unmask network</text>  Unmasking Network Service<br><br>

<h4>Power Management Commands with systemctl</h4>
<ol>
<li>Halts the system.(Old Command halt)<br>
<text ID="cmd">[root@lab ~]# systemctl halt</text>	        <br><br>

<li>Powers off the system. Old Command  poweroff<br>
<text ID="cmd">[root@lab ~]# systemctl poweroff</text>	    <br><br>

<li>Restarts the system. Old Command  reboot<br>
<text ID="cmd">[root@lab ~]# systemctl reboot</text>	    	<br><br>

<li>Suspends the system. Old Command  pm-suspend<br>
<text ID="cmd">[root@lab ~]# systemctl suspend</text>	    <br><br>

<li>Hibernates the system. Old Command  pm-hibernate<br>
<text ID="cmd">[root@lab ~]# systemctl hibernate</text>	    <br><br>

<li>Hibernates and suspends the system. Old Command pm-suspend-hybrid<br>
<text ID="cmd">[root@lab ~]# systemctl hybrid-sleep</text>	  <br><br>

</ol>
