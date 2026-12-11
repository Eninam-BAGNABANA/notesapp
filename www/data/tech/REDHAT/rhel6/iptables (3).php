<h3>Iptables</h3>

Red hat firewall uses iptables service<br>



<h4>Syntax</h4>
<font color="blue">#iptables –t <i>tabletype</i> <i>action</i>_<i>direction</i> <i>packet_pattern</i> –j <i>what_to_do</i></font><br><br>

<h5>Tabletypes</h5>
filter configure filtrage rule<br>
nat configure a NAT knows as masquerading<br><br>

<h5>action</h5>
-A add<br>
-I insert<br>
-D delete<br>
-L list configured rules in string<br><br>

<h5>Direction</h5>
INPUT all input packets are tested<br>
OUTPUT all output packets are tested<br>
FORWARD all forwarded (an interface to another) packets are tested<br><br>

<h5>Packet pattern</h5>
-s ip_source<br>
-p protocol tcp or udp<br>
-p protocol - -sport port source port<br>
-p protocol - -dport port destination port<br>
-d destination_IP<br>
-i input_interface<br>
-o output_interface<br>
-m state match on connections status<br>
- -state NEW only for new connection<br>
- -state ESTABLISHED <br>
-m tcp match on tcp<br><br>


<h5>What to do</h5>
DROP<br>
ACCEPT<br>
REJECT<br><br>

NB: address for network :IP/mask<br>
addresses for a marge : exple 192.168.125.50 – 100<br>
After rules editing save configurations in <font color="blue">/etc/sysconfig/iptables</font> with #service iptables save<br><br>




Firewall

Red hat firewall uses iptables service
Rules editing

<h4>Syntax</h4>
<font color="blue">#iptables –t <i>tabletype</i> <i>action_direction</i> <i>packet_pattern</i> –j <i>what_to_do</i></font>



<h5>Tabletypes</h5>
filter configure filtrage rule<br>
nat configure a NAT knows as masquerading<br>


<h5>action</h5>
-A add<br>
-I insert<br>
-D delete<br>
-L list configured rules in string<br>


<h5>Direction</h5>
INPUT all input packets are tested<br>
OUTPUT all output packets are tested<br>
FORWARD all forwarded (an interface to another) packets are tested<br>


<h5>Packet pattern</h5>
-s ip_source<br>
-p protocol tcp or udp<br>
-p protocol - -sport port source port<br>
-p protocol - -dport port destination port<br>
-d destination_IP<br>
-i input_interface<br>
-o output_interface<br>
-m state match on connections status<br>
- -state NEW only for new connection<br>
- -state ESTABLISHED<br>
-m tcp match on tcp<br>


<h5>What to do</h5>
DROP<br>
ACCEPT<br>
REJECT<br>

NB: address for network :IP/maskaddresses for a marge : exple 192.168.125.50 – 100
After rules editing save configurations in /etc/sysconfig/iptables with #service iptables save


