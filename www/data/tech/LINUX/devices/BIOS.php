<h3>BIOS firmware</h3>


<p>The BIOS firmware found in older workstations and servers was somewhat limited. It had a simple menu interface that allowed you to change some settings to control how the system found hardware and define what device the BIOS should use to start the operating system.</p>

<p>One limitation of the original BIOS firmware was that it could read only one sector’s worth of data from a hard drive into memory to run. As you can probably guess, that’s not enough space to load an entire operating system. To get around that limitation, most operating systems (including Linux and Microsoft Windows) split the boot process into two parts.</p>

<p>First, the BIOS runs a  boot loader program, a small program that initializes the necessary hardware to find and run the full operating system program. It is usually located at another place on the same hard drive but sometimes on a separate internal or external storage device.</p> 


<p>The boot loader program usually has a configuration file so that you can tell it where to look to find the actual operating system fi le to run or even to produce a small menu allowing the user to boot between multiple operating systems. </p>

<p>To get things started, the BIOS must know where to find the boot loader program on an installed storage device. Most BIOS setups allow you to load the boot loader program from several locations: </p>
■ 	 An internal hard drive <br>
■ 	 An external hard drive <br>
■ 	 A CD or DVD drive <br>
■ 	 A USB memory stick <br>
■ 	 An ISO file <br>
■ 	 A network server using either NFS, HTTP, or FTP <br>

<p>When booting from a hard drive, you must designate which hard drive, and partition on the hard drive, the BIOS should load the boot loader program from. This is done by defi ning a  master boot record (MBR). </p>

<p>The MBR is the fi rst sector on the fi rst hard drive partition on the system. There is only one MBR for the computer system. The BIOS looks for the MBR and reads the program stored there into memory. Since the boot loader program must fi t in one sector, it must be very small, so it can’t do too much. The boot loader program mainly points to the location of the actual operating system kernel fi le, stored in a boot sector of a separate partition installed on the system. There are no size limitations on the kernel boot fi le. </p>

<p>The boot loader program isn’t required to point directly to an operating system kernel file; it can point to any type of program, including another boot loader program. You can create a primary boot loader program that points to a secondary boot loader program, which provides options to load multiple operating systems. This process is called  chainloading . </p>

The procedures executed by x86 machines to run the bootloader are different whether they use BIOS
or UEFI. The BIOS, short for Basic Input/Output System, is a program stored in a non-volatile
memory chip attached to the motherboard, executed every time the computer is powered on. This
type of program is called firmware and its storage location is separate from the other storage devices
the system may have. The BIOS assumes that the first 440 bytes in the first storage
device — following the order defined in the BIOS configuration utility — are the first stage of the
bootloader (also called bootstrap). The first 512 bytes of a storage device are named the MBR (Master
Boot Record) of storage devices using the standard DOS partition schema and, in addition to the first
stage of the bootloader, contain the partition table. If the MBR does not contain the correct data, the
system will not be able to boot, unless an alternative method is employed.
Generally speaking, the pre-operating steps to boot a system equipped with BIOS are:
1. The POST (power-on self-test) process is executed to identify simple hardware failures as soon as
the machine is powered on.
2. The BIOS activates the basic components to load the system, like video output, keyboard and
storage media.
3. The BIOS loads the first stage of the bootloader from the MBR (the first 440 bytes of the first
device, as defined in the BIOS configuration utility).
4. The first stage of the bootloader calls the second stage of the bootloader, responsible for
presenting boot options and loading the kernel.
