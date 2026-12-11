<h3>License</h3>
<p>To obtain the license, you’ll need the unique device identifier (UDI), which has two components: the
product ID (PID) and the serial number of the router. The show license UDI command provides
this information in an output as shown:</p>
<font color="blue">Router#sh license udi</font><br>
Device# PID SN UDI<br>
-------------------------------------------------------------------------<br>
*0 CISCO2901/K9 FTX1641Y07J CISCO2901/K9:FTX1641Y07J<br><br>
<p>After the time has expired for your 60-day evaluation period, you can either obtain the license file
from the Cisco License Manager (CLM), which is an automated process, or use the manual process
through the Cisco Product License Registration portal.</p>


Router#license install ?
archive: Install from archive: file system
flash: Install from flash: file system
ftp: Install from ftp: file system
http: Install from http: file system
https: Install from https: file system
null: Install from null: file system
nvram: Install from nvram: file system
rcp: Install from rcp: file system
scp: Install from scp: file system
syslog: Install from syslog: file system
system: Install from system: file system
tftp: Install from tftp: file system
tmpsys: Install from tmpsys: file system
xmodem: Install from xmodem: file system
ymodem: Install from ymodem: file system

Router#license install flash:FTX1628838P_201302111432454180.lic
Installing licenses from "flash::FTX1628838P_201302111432454180.lic"
Installing...Feature:datak9...Successful:Supported
1/1 licenses were successfully installed
0/1 licenses were existing licenses
0/1 licenses were failed to install
April 12 2:31:19.786: %LICENSE-6-INSTALL: Feature datak9 1.0 was
installed in this device. UDI=CISCO2901/K9:FTX1628838P; StoreIndex=1:Primary
License Storage
April 12 2:31:20.078: %IOS_LICENSE_IMAGE_APPLICATION-6-LICENSE_LEVEL: Module
name =c2800 Next reboot level = datak9 and License = datak9

Right-To-Use Licenses (Evaluation Licenses)
Originally called evaluation licenses, Right-To-Use (RTU) licenses are what you need when you want
to update your IOS to load a new feature but either don’t want to wait to get the license or just want to
test if this feature will truly meet your business requirements. This makes sense because if Cisco made
it complicated to load and check out a feature, they could potentially miss out on a sale! Of course if
the feature does work for you, they’ll want you to buy a permanent license, but again, this is on the
honor system at the time of this writing.
Cisco’s license model allows you to install the feature you want without a PAK. The Right-To-Use
license works for 60 days before you would need to install your permanent license. To enable the
Right-To-Use license you would use the license boot module command. The following
demonstrates starting the Right-To-Use license on my 2900 series router, enabling the security
module named securityk9:


Router#show license
Index 1 Feature: ipbasek9
Period left: Life time
License Type: Permanent
License State: Active, In Use
License Count: Non-Counted
License Priority: Medium
Index 2 Feature: securityk9
Period left: 8 weeks 2 days
Period Used: 0 minute 0 second
License Type: EvalRightToUse
License State: Active, In Use
License Count: Non-Counted
License Priority: None
Index 3 Feature: uck9
Period left: Life time
License Type: Permanent
License State: Active, In Use
License Count: Non-Counted
License Priority: Medium
Index 4 Feature: datak9
Period left: Not Activated
Period Used: 0 minute 0 second
License Type: EvalRightToUse
License State: Not in Use, EULA not accepted


License Count: Non-Counted
License Priority: None
Index 5 Feature: gatekeeper
[output cut]

You can see in the preceding output that the ipbasek9 is permanent and the securityk9 has a
license type of EvalRightToUse. The show license feature command provides the same
information as show license, but it’s summarized into one line as shown in the next output:

Router#sh license feature
Feature name Enforcement Evaluation Subscription Enabled RightToUse
ipbasek9 no no no yes no
securityk9 yes yes no no yes
uck9 yes yes no yes yes
datak9 yes yes no no yes
gatekeeper yes yes no no yes
SSL_VPN yes yes no no yes
ios-ips-update yes yes yes no yes
SNASw yes yes no no yes
hseck9 yes no no no no
cme-srst yes yes no yes yes
WAAS_Express yes yes no no yes
UCVideo yes yes no no yes
The show version command also shows the license information at the end of the command output:
Router#show version
[output cut]
License Info:
License UDI:
-------------------------------------------------
Device# PID SN
-------------------------------------------------
*0 CISCO2901/K9 FTX1641Y07J
Technology Package License Information for Module:'c2900'
-----------------------------------------------------------------
Technology Technology-package Technology-package
Current Type Next reboot
------------------------------------------------------------------
ipbase