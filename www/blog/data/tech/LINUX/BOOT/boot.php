<h3>Booting Linux System</h3>

<p>In order to control the machine, the operating system’s main component — the kernel — must be
loaded by a program called a bootloader, which itself is loaded by a pre-installed firmware such as
BIOS or UEFI.</p>

<p>The bootloader can be customized to pass parameters to the kernel, such as which
partition contains the root filesystem or in which mode the operating system should execute. Once
loaded the kernel continues the boot process identifying and configuring the hardware. Lastly, the
kernel calls the utility responsible for starting and managing the system’s services.</p>