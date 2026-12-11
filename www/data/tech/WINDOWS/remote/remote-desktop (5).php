<h3>Remote Desktop</h3>

Remote Desktop uses RDP to enable users to access files on their office computer from another computer, such as one located at their home.<br>
During the time that a Remote Desktop session is active, Remote Desktop locks the target computer, prohibiting interactive sign-ins for the session’s duration.<br>
 <br>


Enabling Remote Desktop<br>
You can enable Remote Desktop in the System Properties dialog box. You access system properties
through the Control Panel or by right-clicking This PC, clicking Properties, and then clicking Remote settings<br><br>


Open Remote Desktop<br>
C:\Users\home>mstsc<br><br>


Configuring Remote Desktop by using Group Policy<br>
 
Steps<br>
C:\Users\eninam>gpedit.msc<br>
Computer Configuration<br>
Administrative Templates<br>
Windows Components<br>
Remote Desktop Services<br>