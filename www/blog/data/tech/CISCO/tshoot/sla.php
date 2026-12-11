<h3>IP Service Level Agreements (SLAs)</h3>


<h4>Using IP SLA for Troubleshooting</h4>

<p>I want to mention one more thing that can help you troubleshoot your IP network, and this is
using IP service-level agreements (SLAs), which will allow us to use IP SLA ICMP echo to test
far-end devices instead of pinging manually.</p>


There are several reasons to use the IP SLA measurements:<br>

Edge-to-edge network availability monitoring<br>
For example, packet loss statistics<br><br>

Network performance monitoring and network performance visibility<br>
For example, network latency and response time<br><br>

Troubleshooting basic network operation<br>
For example, end-to-end network connectivity<br><br>


Step 1: Enable an IP SLA operation that enters the IP SLA configuration mode. Chose any
number from 1 to 2.1 billion as an operation number.<br>
<font color="blue">R1(config)#ip sla 1</font><br><br>



Step 2: Configure the IP SLA ICMP echo test and destination.<br>
<font color="blue">R1(config-ip-sla)#icmp?</font><br>
icmp-echo icmp-jitter<br><br>

<font color="blue">R1(config-ip-sla)#icmp-echo ?</font><br>
Hostname or X:X:X:X::X<br>
Hostname or A.B.C.D Destination IPv6/IP address or hostname<br><br>

<font color="blue">R1(config-ip-sla)#icmp-echo 172.16.20.254</font><br><br>


Step 3: Set the test frequency.<br>
<font color="blue">R1(config-ip-sla-echo)#frequency ?</font><br>
<1-604800> Frequency in seconds (default 60)<br>
<font color="blue">R1(config-ip-sla-echo)#frequency 10</font><br><br>

Step 4: Schedule your IP SLA test.<br>
R1(config-ip-sla-echo)#exit<br><br>


<font color="blue">R1(config)#ip sla schedule ?</font><br>
<1-2147483647> Entry number<br><br>

<font color="blue">R1(config)#ip sla schedule 1 life ?</font><br>
<0-2147483647> Life seconds (default 3600)<br>
forever continue running forever<br><br>

<font color="blue">R1(config)#ip sla schedule 1 life forever start-time ?</font><br>
after Start after a certain amount of time from now<br>
hh:mm Start time (hh:mm)<br>
hh:mm:ss Start time (hh:mm:ss)<br>
now Start now<br>
pending Start pending<br><br>

<font color="blue">R1(config)#ip sla schedule 1 life forever start-time now</font><br><br>


Step 5: Verify the IP SLA operation. Use the following commands:<br>
<font color="blue">Show ip sla configuration</font><br>
<font color="blue">Show ip sla statistics</font><br>


<p>R1 should have an ICMP Echo test configured to the remote server address, and the test
should run every 10 seconds and be scheduled to run forever.</p>

<font color="blue">R1#show ip sla configuration</font><br>
IP SLAs Infrastructure Engine-II<br>
Entry number: 1<br>
Owner:<br>
Tag:<br>
Type of operation to perform: icmp-echo<br>
Target address/Source address: 172.16.20.254/0.0.0.0<br>
Type Of Service parameter: 0x0<br>
Request size (ARR data portion): 28<br>
Operation timeout (milliseconds): 5000<br>
Verify data: No<br>
Vrf Name:<br>
Schedule:<br>
Operation frequency (seconds): 10 (not considered if randomly scheduled)<br>
Next Scheduled Start Time: Start Time already passed<br>
Group Scheduled : FALSE<br>
Randomly Scheduled : FALSE<br>
Life (seconds): Forever<br>
Entry Ageout (seconds): never<br>
Recurring (Starting Everyday): FALSE<br>
Status of entry (SNMP RowStatus): Active<br>
[output cut]<br><br>


<font color="blue">R1#sh ip sla statistics</font><br>
IPSLAs Latest Operation Statistics<br>
IPSLA operation id: 1<br>
Type of operation: icmp-echo<br>
Latest RTT: 1 milliseconds<br>
Latest operation start time: *15:27:51.365 UTC Mon Jun 6 2016<br>
Latest operation return code: OK<br>
Number of successes: 38<br>
Number of failures: 0<br>
Operation time to live: Forever<br>
The IP SLA 1 test on R1 has been successfully performed 38 times and the test never failed.<br>



