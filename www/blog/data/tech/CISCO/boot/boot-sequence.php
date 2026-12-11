<h3>The router and switch  boot sequence</h3>


<p>When a Cisco device boots up, it performs a series of steps, called the boot sequence, to test the hardware and load the necessary software. The boot sequence comprises the following steps:</p>

<p>1. <font color="blue">The IOS device performs a POST</font>, which tests the hardware to verify that all components of the device are present and operational. The post takes stock of the different interfaces on the switch or router, and it’s stored in and runs from read-only memory (ROM).</p>


<p>2. <font color="blue">The bootstrap in ROM then locates and loads the Cisco IOS software by executing programs responsible for finding where each IOS program is located</font>. Once they are found, it then loads the proper files. By default, the IOS software is loaded from flash memory in all Cisco devices.
The default order of an IOS loading from a Cisco device begins with flash, then TFTP server, and finally, ROM.</p>


<p>3. <font color="blue">The IOS software then looks for a valid configuration file stored in NVRAM</font>. This
file is called startup-config and will be present only if an administrator has copied the running-config file into NVRAM.</p>

<p>4. <font color="blue">If a startup-config file is found in NVRAM, the router or switch will copy it, place it in
RAM, and name the file the running-config</font>. The device will use this file to run, and the
router/switch should now be operational. If no startup-config file is found in NVRAM,
the router/switch reacts by broadcasting out any interface that detects carrier detect (CD) to locate a TFTP host in its search for a configuration. When that fails, which it typically does, the device will begin the setup mode configuration process. Most people don’t even realize the device has attempted this process!</p>


<p>The default order of an IOS loading from a Cisco device begins with flash, then TFTP server, and finally, ROM.</p>