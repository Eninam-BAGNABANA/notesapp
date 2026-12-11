
<h3>Configuring SNMP</h3>


<h4>Configuration Steps</h4>

<p>Configuring SNMP is a pretty straightforward process for which you only need a few
commands. These five steps are all you need to run through to configure a Cisco device for
SNMP access:</p><br>
<font color="blue">
1. Configure where the traps are to be sent.<br>
2. Enable SNMP read-write access to the router.<br>
3. Configure SNMP contact information.<br>
4. Configure SNMP location.<br>
5. Configure an ACL to restrict SNMP access to the NMS hosts.<br><br>
</font>

<p>The only required configuration is the IP address of the NMS station and the community
string (which acts as a password or authentication string) because the other three are
optional. Here’s an example of a typical SNMP router configuration:</p>





<h4>Configuration Syntax</h4>


<text ID="cmd">  
Router(config)#snmp-server host <i>snmp-server-IP</i><br>
Router(config)#snmp-server community <i>community-password</i> <i>access-rights</i><br>
Router(config)#snmp-server location <i>Location-name</i><br>
Router(config)#snmp-server contact <i>Contact-name</i><br><br>

Router(config)#ip access-list standard Protect_NMS_Station<br>
Router(config-std-nacl)#permit host 192.168.10.254<br><br>
</text>
<br><br>


<font color="green">Access rights</font> <br>
Let’s define the SNMP read and write options.

<p><font color="red">Read-only</font> Gives authorized management stations read access to all objects in the MIB
except the community strings and doesn’t allow write access</p>

<p><font color="red">Read-write</font> Gives authorized management stations read and write access to all objects in the
MIB but doesn’t allow access to the community strings
Next we’ll explore a Cisco proprietary method of configuring redundant default gateways for hosts.</p><br><br>



<h4>Configuration Example</h4>
<font color="blue">
Router(config)#snmp-server host 1.2.3.4<br>
Router(config)#snmp-server community Todd rw<br>
Router(config)#snmp-server location Boulder<br>
Router(config)#snmp-server contact Todd Lammle<br>
Router(config)#ip access-list standard Protect_NMS_Station<br>
Router(config-std-nacl)#permit host 192.168.10.254<br><br>
</font>

Entering the snmp-server command enables SNMPv1 on the Cisco device.
You can enter the ACL directly in the SNMP configuration to provide security, using either a
number or a name. Here is an example:<br>
<font color="blue">Router(config)#snmp-server community Todd Protect_NMS_Station rw</font><br><br>


<p>really need to work with a few of them to configure a basic SNMP trap setup on a router.
First, I set the IP address of the NMS station where the router will send the traps; then I
chose the community name of Todd with RW access (read-write), which means the NMS will
be able to retrieve and modify MIB objects from the router. Location and contact information
comes in really handy for troubleshooting the configuration. Make sure you understand that
the ACL protects the NMS from access, not the devices with the agents!</p>



To obtain information from the MIB on the SNMP agent, you can use several different operations:<br>

<font color="blue">GET:</font> This operation is used to get information from the MIB to an SNMP agent.<br>
<font color="blue">SET:</font> This operation is used to get information to the MIB from an SNMP manager.<br>
<font color="blue">WALK:</font> This operation is used to list information from successive MIB objects within a specified MIB.<br>
<font color="blue">TRAP:</font> This operation is used by the SNMP agent to send a triggered piece of information to the SNMP manager.<br>
<font color="blue">INFORM:</font> This operation is the same as a trap, but it adds an acknowledgment that a trap does not provide.<br>



