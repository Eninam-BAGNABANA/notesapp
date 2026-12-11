<fieldset><legend><b>/etc/sudoers</b></legend>

<h3></h3><hr>

<font color="blue">user ALL=<i>authorized commands list or authorized alias list</i> </font><BR>
<font color="blue">Defaults timestamp_timeout=<i>value</i></font> Value is the desired timeout length in minutes<BR>
<font color="blue">Defaults timestamp_timeout=0</font> Setting the value to 0 causes sudo to require a password every time <BR>

## Host Aliases<BR>
# Host_Alias     MAILSERVERS = smtp, smtp2<BR><BR>

## User Aliases<BR>
# User_Alias ADMINS = jsmith, mikem<BR><BR>


## Command Aliases<BR>
# Cmnd_Alias NETWORKING = /sbin/route, /sbin/ifconfig, /bin/ping, /sbin/dhclient, /usr/bin/net, /sbin/iptables, /usr/bin/rfcomm, /usr/bin/wvdial, /sbin/iwconfig, /sbin/mii-tool<BR><BR>

## Next comes the main part: which users can run what software on<BR>
## which machines (the sudoers file can be shared between multiple<BR>
## systems).<BR>
## Syntax:<BR>
##<BR>
##      user    MACHINE=COMMANDS<BR>
<font color="blue"><text ID="var1">username</text> ALL=(ALL) NOPASSWD:ALL  </font> &nbsp; &nbsp; &nbsp; 
# use sudo without password

</fieldset>