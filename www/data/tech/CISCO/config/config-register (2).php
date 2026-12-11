<h3>Configuration Register</h3>

<h4>Managing the Configuration Register</h4>

<p>All Cisco routers have a 16-bit software register that’s written into NVRAM. By default, the configuration register is set to load the Cisco IOS from flash memory and to look for and load the startup-config file from NVRAM. In the following sections, I am going to discuss the configuration register settings and how to use these settings to provide password recovery on your routers.</p>

<h4>Understanding the Configuration Register Bits</h4>
 
<p>The 16 bits (2 bytes) of the configuration register are read from 15 to 0, from left to right. The default configuration setting on Cisco routers is 0x2102. This means that bits 13, 8, and 1 are on. Notice that each set of 4 bits (called a nibble) is read in binary with a value of 8, 4, 2, 1.</p>
 
Add the prefix 0x to the configuration register address. The 0x means that the digits that follow are in hexadecimal.<br><br>
 
<img src="/learning/notes/cisco/boot/register-bits-01.png">



<p>The boot field, which consists of bits 0–3 in the configuration register (the last 4 bits), controls the
router boot sequence and locates the Cisco IOS.</p>

<img src="/learning/notes/cisco/boot/register-bits-rules-01.jpg">



<h4>Checking the Current Configuration Register Value</h4>
<p>You can see the current value of the configuration register by using the show version command (sh
version or show ver for short), as demonstrated here:</p>
 
<font color="blue">Router>sh version</font><br>
Cisco IOS Software, 2800 Software (C2800NM-ADVSECURITYK9-M),<br>
Version 15.1(4)M6, RELEASE SOFTWARE (fc2)<br>
[output cut]<br>
Configuration register is 0x2102<br><br>
 
<p>The last information given from this command is the value of the configuration register. In this
example, the value is 0x2102—the default setting. The configuration register setting of 0x2102 tells the
router to look in NVRAM for the boot sequence.</p>



Configuration on IOS<br>
<font color="blue">hostname(config)#   config-register 0x2102</font><br><br>
 
Configuration on Rommon Mode<br>
Type  at the<br> 
<font color="blue">rommon 1> confreg 0x2142</font><br>
<font color="blue">rommon 1> reset</font><br>


<h4>Register Values and rules</h4>

<font color="blue">0x2142</font> bypasses the startup configuration<br>
<font color="blue">0x2102</font> Default Load startup Configuration<br>
<font color="blue">0x2100</font> To boot to ROM monitor mode<br>
<font color="blue">0x2101</font> boot the mini-IOS image stored in ROM. 
The router will show the Router(boot)> prompt<br>
