<h3>Syslog</h3>

Syslog Server : 192.168.1.2<br>
Router: 192168.1.1<br><br>

<font color="blue">Router(config)#loggin ?</font><br>
  A.B.C.D   IP address of the logging host<br>
  buffered  Set buffered logging parameters<br>
  console   Set console logging parameters<br>
  host      Set syslog server IP address and parameters<br>
  on        Enable logging to all enabled destinations<br>
  trap      Set syslog server logging level<br>
  userinfo  Enable logging of user info on privileged mode enabling<br>
<font color="blue">Router(config)#loggin 192.168.1.2</font><br>
<font color="blue">Router(config)#loggin trap debugging</font><br>
<font color="blue">Router(config)#exit</font><br>

<h4>Commands</h4>
<font color="blue">LAB-R1(config)#logging host <i>Syslog-server</i></font><br>
<font color="blue">LAB-R1(config)#service timestamps log datetime msec</font><br>
<font color="blue">LAB-R1(config)#logging userinfo</font> enable the logging of user information


LAB-R1(config)#logging host 172.16.10.1<br>

logging userinfo
To enable the logging of user information, use the logging userinfo command in global configuration mode. To cancel the logging of user information, use the no form of this command.

logging userinfo

no logging userinfo

Syntax Description
This command has no arguments or keywords.

Command Default
User information logging is disabled by default.

Command Modes

Global configuration (config)

Command History
Release

Modification

12.0S

This command was introduced.

12.3(14)T

This command was integrated into Cisco IOS Release 12.3(14)T.

12.2(33)SRA

This command was integrated into Cisco IOS Release 12.2(33)SRA.

12.2SXH2

This command was integrated into Cisco IOS Release 12.2SXH2.

Usage Guidelines
<p>The logging userinfo global configuration command allows the logging of user information when the user invokes the enable privilege mode or when the user changes the privilege level. The user can change the privilege level of a terminal session by using the enable and the disable command.</p>

Information logged includes username, line (for example, Console and vty0), and privileged level (for example, 0 to 15).<br>

Note<br>	
When a username is not available, “unknown” is displayed as the username.<br>

Examples<br>
The following example shows how to enable user information logging:<br>

<font color="blue">Router# configure terminal</font><br>
 
<font color="blue">Router(config)# logging userinfo</font><br>
<font color="blue">Router(config)# exit</font><br>
The following are two examples of user information logging using the enable and disable commands:<br>

<font color="blue">Router> enable 15</font><br>
Password: <br>
Router#<br>
*Feb 26 17:11:15.398: %SYS-5-PRIV_AUTH_PASS: Privilege level set to 15 by cisco)<br>
The enable command allows the user to enter a desired privilege level.<br><br>

Router# disable 6<br>
Router#<br>
*Feb 26 17:12:28.922: %SYS-5-PRIV_AUTH_PASS: Privilege level set to 6 by cisco)<br>
The disable command allows the user to enter a desired privilege level.<br>

Related Commands<br>
Command<br>

Description<br>

disable<br>

Exits from privileged EXEC mode to user EXEC mode, or, if privilege levels are set, exits to the specified privilege level.<br>

enable<br>

Enables higher privilege level access, such as privileged EXEC mode.<br>

privilege level (global)<br>

Sets a privilege level for a command.<br>

privilege level (line)<br>

Sets a privilege level for a command for a specific line.<br>