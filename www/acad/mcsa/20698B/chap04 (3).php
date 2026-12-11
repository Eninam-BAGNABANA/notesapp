<h1>Chapter 4: Implementing network security</h1>
<hr>
<h2>Sommaire</h2>
<font color="green">
Lesson 1: Implementing Windows Defender Firewall<br>
Lesson 2: Connection security rules<br>
Lesson 3: Implementing Windows Defender Antivirus<br>
</font>

<hr>
<h2>Lesson 1: Implementing Windows Defender Firewall</h2>
 
Windows Defender Firewall provides built-in functionality that you can use to help protect Windows 10 computers from unauthorized access attempts or other unwanted incoming or outgoing network traffic. Unwanted network traffic often comes from internet-based sources, but traffic from a local area network (LAN) or wide area network (WAN) also can compromise your network. You can use Windows Defender Firewall to filter incoming and outgoing traffic based on the traffic’s characteristics and the type of network to which a Windows 10 computer is connected<br><br>


Well-known ports<br>
Before you configure either inbound or outbound firewall rules, you must understand how apps communicate on a Transmission Control
Protocol/Internet Protocol (TCP/IP) network. At a high level, when an app wants to establish communications with an app on a remote host, it
creates a connection to a defined TCP or UDP socket.<br><br>

The combination of the following three parts defines a socket:<br>
<font color="green">
<ul>
<li> The transport protocol that the app uses, either TCP or UDP.
<li> The Internet Protocol version 4 (IPv4) or Internet Protocol version 6 (IPv6) addresses of the source and destination hosts.
<li> The TCP or UDP port number that the apps are using. TCP or UDP communications use ports to name the ends of logical connections that transfer data.
</ul>
</font>


<b>Well-known ports</b><br>
The Internet Assigned Numbers Authority (IANA) assigns the well-known ports on most systems. Typically,
only system processes or programs that privileged users execute can use these ports. Ports receive a number between 0 and 65,535:<br>
<font color="green">
<ul>
<li> Well-known ports are those from 0 through 1,023.
<li> Registered ports are those from 1,024 through 49,151.
<li> Dynamic and private ports are those from 49,152 through 65,535.
</ul>
</font>


<?php include("notes/windows/security/firewall.php"); ?><br><br>




<hr>
<h2>Lesson 2: Connection security rules</h2><br>

<hr>
<h2>Lesson 3: Implementing Windows Defender Antivirus</h2>
 
 
Malware might show up on your organization’s computers and devices, despite your efforts to prevent it.
When this occurs, you must investigate it immediately and take appropriate action. 
Windows 10 includes components that can help you identify and remove malware from your environment’s computers.<br><br>


<b>What is malware?</b><br>
Malicious software, or malware, is software that attackers design to harm computer systems.
Malware can do many things, from causing damage to the computer, to allowing unauthorized parties remote access to the computer, to collecting and transmitting sensitive information to unauthorized third parties. There are several types of malware, including:<br><br>
 
<font color="blue">Computer viruses</font>. This type of malware replicates by inserting a copy of its executable code into other applications, operating-system files, data files, or hardware components, such as the BIOS or boot sector files.<br><br>
 
<font color="blue">Computer worms</font>. Worms are a special form of malware that replicate without direct intervention. Worms spread across networks and can infect other computers on a network, without requiring a user to open an email attachment or file.<br><br>
 
<font color="blue">Trojan horses</font>. This type of malware provides an attacker with remote access to the infected computer.<br><br>
<font color="blue">Ransomware</font>. This type of malware encrypts user data; you can recover your data only if you pay a ransom to the malware authors.<br><br>
<font color="blue">Spyware</font>. This type of malware tracks how a computer is used without the user’s consent<br><br>


<b>What are the sources of malware?</b><br>

The methods through which devices become infected with malware, including through websites, email, pirated software, video, and music files.<br><br>


<b>What are possible mitigations for malware threats?</b><br>

There are many ways that you can help protect against malware infection on your devices, including that you:<br>

<font color="green">
<ul>
<li> Ensure that you apply all software and operating system updates to your devices.
<li> Ensure that you install antimalware software on your devices.
<li> Ensure that antimalware definitions are current.
<li> Avoid risky behavior, such as consuming pirated software or media.
<li> Avoid opening suspicious email attachments, even if they are from senders that you trust.
</ul>
</font>

<?php include("notes/windows/security/defender.php"); ?>

