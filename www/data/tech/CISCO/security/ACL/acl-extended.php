<h3>Extended ACL</h3>

<h4>Syntax</h4>
<font color="blue">LAB-R2(config)#access-list  <i>n</i> <i>instruction</i> <i>Protocol</i> <i>source</i> <i>Source-Port</i>  <i>destination</i> <i>Destination-Port</i></font>
<br><br>
n: between 100 and 199<br>
Instruction: deny or permit<br>
Transport Protocol: UDP, TCP or IP (for no specification)<br>
Source: host IP (for Hosts), IP Wild-card mask (for Networks)<br><br>

<b>Examples</b><br>

<font color="blue"> 
LAB-R2(config)#access-list  <i>n</i> deny ip host <i>sourceIP</i>  host destination IP<br>
LAB-R2(config)#access-list  <i>n</i> permit ip host <i>sourceIP</i>  host destination IP<br>
LAB-R2(config)#access-list  <i>n</i> permit ip host <i>sourceIP</i>  destination net IP wild-card mask<br>
LAB-R2(config)#access-list  <i>n</i> deny tcp host <i>sourceIP</i>  host webserver IP eq 80<br>
LAB-R2(config)#access-list  <i>n</i> deny tcp host <i>sourceIP</i>  host mailserver IP eq 25<br>
LAB-R2(config)#access-list  <i>n</i> deny udp host <i>sourceIP</i>  host dnsserver IP eq 53<br>
LAB-R2(config)#access-list  <i>n</i> deny udp host <i>dnsserver IP</i> eq 53 host destinationIP <br>
LAB-R2(config)#access-list  <i>n</i> permit ip any any<br><br>

int interface<br>
ip access-group n in<br><br>
</font>

<h4>Established Setting</h4>
<p>Le paramètre <font color="red">established</font> est ajouté à une règle d'autorisation pour autoriser uniquement que les réponses aux requêtes de la source à revenir à la source.</p>

<p>Dans ce cas la destination ne peut pas initier une communication avec la source mais peut répondre aux requêtes recues de la source</p>

<font color="blue">LAB-R2(config)#access-list  <i>n</i> permit <i>Protocol</i> <i>source</i> <i>Source-Port</i>  <i>destination</i> <i>Destination-Port</i> established</font>
<br><br>