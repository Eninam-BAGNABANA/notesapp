<h3>Syslog</h3>

Syslog Server : 192.168.1.2<br>
Router: 192168.1.1<br><br>

Router(config)#loggin ?<br>
  A.B.C.D   IP address of the logging host<br>
  buffered  Set buffered logging parameters<br>
  console   Set console logging parameters<br>
  host      Set syslog server IP address and parameters<br>
  on        Enable logging to all enabled destinations<br>
  trap      Set syslog server logging level<br>
  userinfo  Enable logging of user info on privileged mode enabling<br>
Router(config)#loggin 192.168.1.2<br>
Router(config)#loggin trap debugging<br>
Router(config)#exit<br>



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
The logging userinfo global configuration command allows the logging of user information when the user invokes the enable privilege mode or when the user changes the privilege level. The user can change the privilege level of a terminal session by using the enable and the disable command.

Information logged includes username, line (for example, Console and vty0), and privileged level (for example, 0 to 15).

Note	
When a username is not available, “unknown” is displayed as the username.

Examples
The following example shows how to enable user information logging:

Router# configure terminal
 
Router(config)# logging userinfo
Router(config)# exit
The following are two examples of user information logging using the enable and disable commands:

Router> enable 15
Password: 
Router#
*Feb 26 17:11:15.398: %SYS-5-PRIV_AUTH_PASS: Privilege level set to 15 by cisco)
The enable command allows the user to enter a desired privilege level.

Router# disable 6
Router#
*Feb 26 17:12:28.922: %SYS-5-PRIV_AUTH_PASS: Privilege level set to 6 by cisco)
The disable command allows the user to enter a desired privilege level.

Related Commands
Command

Description

disable

Exits from privileged EXEC mode to user EXEC mode, or, if privilege levels are set, exits to the specified privilege level.

enable

Enables higher privilege level access, such as privileged EXEC mode.

privilege level (global)

Sets a privilege level for a command.

privilege level (line)

Sets a privilege level for a command for a specific line.