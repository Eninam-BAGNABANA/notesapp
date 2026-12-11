<h3>Stopping the System </h3>

<p>Besides the various SysVinit and systemd commands you can use to shut down or reboot a system, there are a few additional utilities you can employ to enact these tasks no matter what system initialization your system uses: </p>


■ 	halt : Stops all processes and shuts down the CPU. <br>
■ 	poweroff : Stops all processes, shuts down the CPU, and sends signals to the hardware to power down.<br> 
■ 	reboot : Stops all processes, shuts down the CPU, and then restarts the system. <br>
■ 	shutdown : Stops all processes, shuts down the CPU, and sends signals to the hardware to power down. <br>

<p>On most modern systemd initialization systems, the  halt ,  poweroff , and reboot commands are symbolically linked to the  systemctl utility. </p>


