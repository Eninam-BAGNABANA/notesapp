<h3>SNMP Clients</h3>

<h4>snmpget</h4>


<fieldset><legend><font color="red">Syntax</font></legend>
<font color="blue">[root@redhat ~]# snmpget -v <i>snmp-version</i> -c <i>Community-Password</i> <i>Host</i> <i>OID</i></font>
</fieldset>

<br><br><font color="red">Example</font><br>
<font color="blue">[root@redhat ~]# snmpget -v 1 -c public 10.0.0.2 .1.3.6.1.4.1.2021.4.5.0</font><br>
<font color="blue">[root@redhat ~]# snmpget -v 1 -c public 10.0.0.2 sysContact.0</font><br>
SNMPv2-MIB::sysContact.0 = STRING: root@localhost<br><br>

[root@lab ~]# snmpget -v 1 -c public localhost .1.3.6.1.2.1.1.3.0


<h4>snmpwalk</h4>
<font color="blue">[root@redhat ~]# snmpwalk -OX -c public -v 1 10.0.0.2</font> ALL<br>
<font color="blue">[root@redhat ~]# snmpwalk -OX -c public -v 1 10.0.0.2 .1.3.6.1.2.1.2</font> IF-MIB Interfaces<br>
<font color="blue">[root@redhat ~]# snmpwalk -OX -c public -v 1 10.0.0.2 .1.3.6.1.2.1.4.20</font> IP-MIB IP Adresses<br><br>

<hr>