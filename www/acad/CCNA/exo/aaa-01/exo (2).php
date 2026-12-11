<h3>EXERCISE-AAA Radius Authentication</h3>

<img src="/courses/ccna/exo/exo-aaa/1.jpg"><br>

Realisez la topologie ci-dessus avec les parametres suivants:<br><br>


Network : 10.0.0.0 /24<br>
Gateway: 10.0.0.254<br><br>

PC-Alice 10.0.0.2 <br>
PC-Nicole 10.0.0.3<br>
Server: 10.0.0.1<br><br>


Router(config)#hostname R1<br>
R1(config)#int f0/0<br>
R1(config-if)#no shut<br>
R1(config-if)#ip address 10.0.0.254 255.255.255.0<br>


<hr>
<h4>Configuration de l'authentification depuis le serveur Radius</h4><br>

<b>Config on Packet Tracer</b><br><br>

<img src="/courses/ccna/exo/exo-aaa/2.png"><br><br>


<font color="blue">// Configuration of Radius Server</font><br>
R1(config)#radius-server host 10.0.0.1<br>
R1(config)#radius-server key admin<br>
R1(config)#aaa new-model<br>
R1(config)#aaa authentication login default group radius local<br><br>



<font color="blue">// configuration on line console</font><br>
R1(config)#line console 0<br>
R1(config-line)#login authentication default<br><br>


<font color="blue">// Configuration for telnet users</font><br>
R1(config)#enable password lab<br>
R1(config)#line vty 0 4<br>
R1(config-line)#transport input telnet<br>
R1(config-line)#login authentication default<br>


