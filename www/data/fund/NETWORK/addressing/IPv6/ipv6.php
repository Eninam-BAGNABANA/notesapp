
<h3>Internet Protocol Version 6 (IPv6)</h3>


<h4>IPV6 Addressing</h4>
<p>L'adresse IPv6 est une adresse IP, dans la version 6 du protocole IP (IPv6). <br>
Une adresse IPv6 est longue de 128 bits, soit 16 octets, contre 32 bits pour IPv4. On dispose ainsi d'environ <font color="red">3,4×10<sup>38</sup> adresses.</font> </p>

</p>Cela équivaut à un nombre illimité puisque pour saturer le système, il faudrait placer plus de <font color="red">667 millions de milliards d'appareils connectés à internet sur chaque millimètre carré de surface terrestre.</font></p>

<p>IPv6 a été principalement développé en réponse à la demande d'adresses Internet qu'IPv4 ne permettait pas de contenter.
En effet, le développement rapide d'Internet a conduit à la pénurie du nombre d'adresses IPv4 disponibles.</p>



There are four hexadecimal characters (16 bits) in each IPv6 field, separated by colons.<br>

<img src="/DATA/network/fund/addressing/IPv6/ipv6-address.png"><br>


IPv6 give us lots of addresses (3.4 x 10<sup>38</sup> = definitely enough),<br>

An IPv6 address is actually 128 bits in length,<br>

IPv6 address example : <font color="blue">2001:0db8:3c4d:0012:0000:0000:1234:56ab</font><br>

A:B:C:D:E:F:G:H<br>
16 bits x 8 = 128 bits<br><br>




<h4>La nécessité du protocole IPv6 </h4>
•	IPv6 est conçu pour être le successeur d'IPv4 <br>
•	L'épuisement de l'espace d'adressage IPv4 a motivé la migration vers IPv6 <br><br>



<h4>La coexistence des protocoles IPv4 et IPv6</h4>

Les techniques de migration peuvent être classées en trois catégories :<br><br>

<p><font color="red">Dual-stack :</font> permet la coexistence IPv4/IPv6 sur le même réseau.
 Les périphériques utilisent les deux piles de protocoles, IPv4 et IPv6, en même temps.</p>

<p><font color="red">Tunneling :</font> méthode qui consiste à transporter un paquet IPv6 sur un réseau IPv4 en l'encapsulant dans un paquet IPv4.</p>

<p><font color="red">Traduction :</font> le NAT64 (Network Address Translation 64) permet aux périphériques IPv6 de communiquer avec des périphériques IPv4 à l'aide d'une technique de traduction analogue au NAT pour IPv4. Un paquet IPv6 est converti en paquet IPv4, et inversement.</p>






<h4>HTTP Connection</h4>
<p>One other thing I want to point out is an important thing to keep in mind for when you set up your test network to actually experiment with IPv6 (because I know you’re going to want to do that). When you use a web browser to make an HTTP connection to an IPv6 device,
you have to type the address into the browser with brackets around the literal address.
Why? Well, a colon is already being used by the browser for specifying a port number, so basically, if you don’t enclose the address in brackets, the browser will have no way to identify the information.</p>

Here’s an example of how this looks:<br>
http://[2001:0db8:3c4d:0012:0000:0000:1234:56ab]/default.html<br><br>




