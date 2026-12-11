<h3>Recovering Passwords</h3>
<p>If you’re locked out of a router because you forgot the password, you can change the configuration
register to help you get back on your feet. As I said earlier, bit 6 in the configuration register is used to
tell the router whether to use the contents of NVRAM to load a router configuration.
The default configuration register value is 0x2102, meaning that bit 6 is off. With the default setting,
the router will look for and load a router configuration stored in NVRAM (startup-config). To recover a
password, you need to turn on bit 6. Doing this will tell the router to ignore the NVRAM contents. The
configuration register value to turn on bit 6 is 0x2142.
Here are the main steps to password recovery:</p>

1. Boot the router and interrupt the boot sequence by performing a break, which will take the router
into ROM monitor mode.<br>
2. Change the configuration register to turn on bit 6 (with the value 0x2142).<br>
3. Reload the router.<br>
4. Say “no” to entering setup mode, then enter privileged mode.<br>
5. Copy the startup-config file to running-config, and don’t forget to verify that your interfaces are reenabled.<br>
6. Change the password.<br>
7. Reset the configuration register to the default value.<br>
8. Save the router configuration.<br>
9. Reload the router (optional).<br>

<p>I’m going to cover these steps in more detail in the following sections. I’ll also show you the
commands to restore access to ISR series routers.
You can enter ROM monitor mode by pressing Ctrl+Break or Ctrl+Shift+6, then b, during router
bootup. But if the IOS is corrupt or missing, if there’s no network connectivity available to find a TFTP
host, or if the mini-IOS from ROM doesn’t load (meaning the default router fallback failed), the router</p>