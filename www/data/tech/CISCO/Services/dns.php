<h3>Domain Name Service (DNS)</h3>

<p>The DNS protocol is used to resolve FQDN (Fully Qualified Domain Names) to IP addresses around the world. This allows us to successfully find and connect to Internet websites and services no matter where they are. Its usefulness, however, doesn't stop there: local company and private networks also rely on DNS to operate efficiently and correctly.</p>

<p>In many cases, where a local DNS server is not available, we are forced to either use our ISP's DNS servers or some public DNS server, however, this can sometimes prove troublesome. Today, small low-end routers have the ability to integrate DNS functionality, making life easier, but so do Cisco routers - they simply have to be setup and you're done.</p>

<p>This article will show you how to configure your Cisco router to provide DNS services to your network, and make all clients use it as a DNS server. Our easy to follow step-by-step process ensures you'll understand the process and have it running within minutes.</p>


<font color="blue">no ip domain-lookup</font>: Disable the DNS resolver function, so that the router or switch does not
attempt to ask a DNS server to resolve names. (The ip domain-lookup command, a default
setting, enables the router to use a DNS server.)<br><br>



First step is to enable the DNS service and domain lookup on the router:<br><br>

<text ID="cmd">  
<font color="blue"><font color="red">R1#</font> configure terminal<br>
<font color="red">R1(config)#</font> ip dns server<br>
<font color="red">R1(config)#</font> ip domain-lookup<br></font>
</text>


<p>Next, we need to configure the router with a public name-server, this will force the router to perform recursive DNS lookups, in other words, for every request it receives from our workstations the router will try to find the answer by asking as many DNS servers it needs, and finally return with an answer:</p>
<font color="blue">
<font color="red">R1(config)#</font> ip name-server 4.2.2.5<br>
<font color="red">R1(config)#</font> ip name-server 4.2.2.6<br>
</font>


<p>The Cisco IOS will allow you to enter up to 6 different name servers (essentially DNS servers). Usually you would use your ISP's DNS server to ensure you have quick responses, then place a few free public DNS servers such as the ones above. This will ensure that you'll get a DNS response from either your ISP or public DNS servers.</p>

<p>Next step is to configure your DNS server with the host names of your local network, this way when Alan's PC trys to ping or connect to Wayne, the router will successfully resolve its netbios name to the appropriate IP address:</p>
<font color="blue">
<font color="red">R1(config)#</font> ip host alan 192.168.1.10<br>
<font color="red">R1(config)#</font> ip host john 192.168.1.11<br>
<font color="red">R1(config)#</font> ip host wayne 192.168.1.12<br><br>
</font>


If you now try to ping 'wayne' directly from your router's CLI prompt, you should receive an answer:<br>


<fieldset ID="cli-1"><pre>
R1# ping wayne

Type escape sequence to abort.
Sending 5, 100-byte ICMP Echos to 192.168.1.12, timeout is 2 seconds:
!!!!!
Success rate is 100 percent (5/5), round-trip min/avg/max = 1/1/4 ms
</pre>
</fieldset>