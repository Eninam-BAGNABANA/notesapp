<h4>/etc/snmp/snmpd.conf</h4>



# COMMENTS<br><br>


# First, map the community name "public" into a "security name"<br>
#        sec.name    source                community<br>

com2sec  <i>security-name</i>      <i>Hostname-or-IP</i>        <i>password</i><br><br>


source define who can request SNMP<br>
community define a community password to access SNMP<br><br>


####  GROUPS --------------------------<br>
# Second, map the security name into a group name:<br><br>

#       groupName      securityModel securityName<br>
#group   notConfigGroup v1           notConfigUser<br>
#group   notConfigGroup v2c           notConfigUser<br><br>

group <i>GROUPNAME</i> <i>security-model</i> <i>security-name</i><br><br>

security-model<br>
v1 for Version 1<br>
v2c for Version 2<br><br>


####<br>
# Third, create a view for us to let the group have rights to:<br>

# Make at least  snmpwalk -v 1 localhost -c public system fast again.<br>
#       name           incl/excl     subtree         mask(optional)<br>
view    systemview    included   .1.3.6.1.2.1.1<br>
view    systemview    included   .1.3.6.1.2.1.25.1.1<br>
view    AllView       included        .1<br>
view    <i>view-name</i>      included        .1<br><br>

####<br>
# Finally, grant the group read-only access to the systemview view.<br>

#       group          context sec.model sec.level prefix read   write  notif<br>
#access  notConfigGroup ""      any       noauth    exact  systemview none none<br>
access ROGroup "" v2c noauth exact AllView none none<br>
access RWGroup "" v2c noauth exact AllView none none<br>
access RWGroup "" v2c noauth exact <i>view-name</i> none none<br>
