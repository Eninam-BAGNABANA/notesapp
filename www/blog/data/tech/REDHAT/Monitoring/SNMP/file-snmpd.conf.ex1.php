# First, map the community name "public" into a "security name"<br>
#        sec.name    source                community<br><br>

com2sec  notConfigUser  default         public<br>
com2sec  Local          dnssyn1         casef@20<br>
com2sec  localnet       10.155.2.0/24   casef@20<br><br>

#       groupName      securityModel securityName<br>
#group   notConfigGroup v1           notConfigUser<br>
#group   notConfigGroup v2c           notConfigUser<br><br>

group RWGroup v2c Local<br>
group ROGroup V2c localnet<br><br>


####<br>
# Third, create a view for us to let the group have rights to:<br><br>

# Make at least  snmpwalk -v 1 localhost -c public system fast again.<br>
#       name           incl/excl     subtree         mask(optional)<br>
view    systemview    included   .1.3.6.1.2.1.1<br>
view    systemview    included   .1.3.6.1.2.1.25.1.1<br>
view    AllView         included        .1<br><br>

####<br>
# Finally, grant the group read-only access to the systemview view.<br><br>

#       group          context sec.model sec.level prefix read   write  notif<br>
#access  notConfigGroup ""      any       noauth    exact  systemview none none<br>
access ROGroup "" v2c noauth exact AllView none none<br>
access RWGroup "" v2c noauth exact AllView none none<br>