<h3>Exercise: Syslog</h3>

enable secret: lab<br><br>

R1: 10.0.0.3/24<br>
SW1: 10.0.0.2/24<br>
Server: 10.0.0.1/24<br>

<ol>
<li>Configure R1 to send logs to Server<br>
<font color="blue">
R1(config)#ntp server 10.0.0.1<br>
R1(config)#logging host 10.0.0.1<br>
R1(config)#service timestamps log datetime msec<br>
R1(config)#end<br><br></font>

<li>Display Logs on Server<br>

	<img src="/courses/ccna/exo/exo-syslog/logs.jpg">



SW1(config)#logging host 10.0.0.1
SW1(config)#service timestamps log datetime msec
SW1(config)#end
</ol>