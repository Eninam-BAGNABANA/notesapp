<h3>Configuration Files</h3><br>


<font color="blue">/etc/services</font>  services and their ports<br>
<font color="blue">/etc/sysconfig/network-scripts/ifcfg-<mark>interfacename</mark></font><br>
<font color="blue">/etc/sysconfig/network</font><br>
<font color="blue">/etc/nsswitch</font> DNS order file<br>
<font color="blue">/etc/resolv.conf</font> DNS client file<br><br>



<font color="red">/etc/sysconfig/network</font><br>
NETWORKING=yes (authorize networking no to deny)<br>
HOSTNAME= machine name<br><br>




<font color="red">/etc/sysconfig/network-scripts/ifcfg-<mark>interfacename</mark></font><br>
HWADDR= mac address<br>
NAME="interface name"<br>
TYPE=network type (Ethernet)<br>
BOOTPROTO=none<br>
IPADDR=IP address<br>
PREFIX=mask (24) or NETMASK=total mask<br>
GATEWAY=IP<br>
DEFROUTE=yes<br>
IPV4_FAILURE_FATAL=yes<br>
IPV6INIT=no<br>
UUID=<br>
ONBOOT=yes (activate interface on boot)<br>
DNS1=IP<br>
DNS2=IP<br>
DOMAIN=domain.tld (search default domain for DNS)<br><br>


<font color="red">/etc/resolv.conf</font><br>
domain <mark>domain-name</mark><br>
search <mark>domain-name</mark><br>
nameserver <mark>IP</mark><br><br>

<font color="blue">Example</font><br>
domain one.bg<br>
search one.bg<br>
nameserver 8.8.8.8<br>
nameserver 4.4.4.4<br>