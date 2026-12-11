<h3>Network Time Protocol (NTP)</h3>

<h4>NTP Client Configuration</h4>

<font color="blue">SF(config)#ntp server <i>NTP Server IP</i></font><br>
<font color="blue">SF(config)#ntp server 172.16.10.1 version 4</font><br>

<img src="/DATA/NETWORK/cisco/Services/ntp-01.png"><br><br>


<font color="red">Example</font><br>
<font color="blue">Router#sh clock</font><br>
*0:4:44.629 UTC Mon Mar 1 1993<br><br>

<font color="blue">Router(config)#ntp server 192.168.0.2</font><br><br>

<font color="blue">Router#sh clock</font><br>
*18:24:45.779 UTC Fri Oct 19 2018<br>


<p>Just use that one simple command on all your devices and each network device on
your network will then have the same exact time and date information. You can then rest
assured that your time stamps are accurate. You can also make your router or switch be an
NTP server with the ntp master command.
To verify our VTP client is receiving clocking information, we use the following commands:</p>

<font color="blue">SF#sh ntp ?</font><br>
associations NTP associations<br>
status NTP status status VTP domain status<br><br>

<font color="blue">SF#sh ntp status</font><br>
Clock is unsynchronized, stratum 16, no reference clock<br>
nominal freq is 119.2092 Hz, actual freq is 119.2092 Hz, precision is 2**18<br>
reference time is 00000000.00000000 (00:00:00.000 UTC Mon Jan 1 1900)<br>
clock offset is 0.0000 msec, root delay is 0.00 msec<br><br>



<font color="blue">S1#sh ntp associations</font><br>
address ref clock st when poll reach delay offset disp<br>
~172.16.10.1 0.0.0.0 16 - 64 0 0.0 0.00 16000.<br>
* master (synced), # master (unsynced), + selected, - candidate, ~ configured<br>


<h4>NTP Server Configuration</h4>

<font color="red">Syntax</font><br>
<font color="blue">switch(config)# ntp master <i>stratum</i></font><br>

<p>Configures the device as an authoritative NTP server.
You can specify a different stratum level from which NTP clients get their time synchronized. The range is from 1 to 15.</p>


<font color="red">Example:</font><br>
<font color="blue">switch(config)# ntp master 5</font><br>

Configuring an NTP Server and Peer

SUMMARY STEPS
1. config t
2. ntp server {ip-address | ipv6-address | dns-name}
3. ntp peer {ip-address | ipv6-address | dns-name}
4. show ntp peers
5. copy running-config startup-config