<h3>The internal components of a cisco router and switch</h3>

<p><font color="red">Bootstrap</font> Stored in the microcode of the ROM, the bootstrap is used to bring a router up during initialization. It boots the router up and then loads the IOS.</p>

<p><font color="red">POST (power-on self-test)</font> Also stored in the microcode of the ROM, the POST is used to check the basic functionality of the router hardware and determines which interfaces are present.</p>


<p><font color="red">ROM monitor</font> Again, stored in the microcode of the ROM, the ROM monitor is used for manufacturing, testing, and troubleshooting,as well as running a mini-IOS when the IOS in flash fails to load.</p>


<p><font color="red">Mini-IOS</font> Called the RXBOOT or bootloader by Cisco, the mini-IOS is a small IOS in ROM that can be used to bring up an interface
and load a Cisco IOS into flash memory. The mini-IOS
can also perform a few other maintenance operations.</p>


<p><font color="red">RAM (random access memory)</font> Used to hold packet buffers, ARP cache, routing tables, and
also the software and data structures that allow the router
to function. Running-config is stored in RAM, and most routers expand the IOS from flash into RAM upon boot.</p>


<p><font color="red">ROM (read-only memory)</font> Used to start and maintain the router. Holds the POST and
the bootstrap program as well as the mini-IOS.</p>


<p><font color="red">Flash memory</font> Stores the Cisco IOS by default. Flash memory is not erased when the router is reloaded. It is EEPROM (electronically erasable programmable read-only memory)created by Intel.</p>

<p><font color="red">NVRAM (nonvolatile RAM)</font> Used to hold the router and switch configuration. NVRAM is not erased when the router or switch is reloaded. Does not store an IOS. The configuration register is stored in NVRAM.</p>


<p><font color="red">Configuration register</font> Used to control how the router boots up. This value can
be found as the last line of the show version command
output and by default is set to 0x2102, which tells the router to load the IOS from flash memory as well as to load the configuration from NVRAM.</p>