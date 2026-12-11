<h3>UEFI Firmware</h3>

 <p>Although there were plenty of limitations with BIOS, computer manufacturers learned to live with them, and BIOS became the default standard for IBM-compatible systems for many years. However, as operating systems became more complicated, it eventually became clear that a new boot method needed to be developed. </p>

 <p>Intel created the  Extensible Firmware Interface (EFI) in 1998 to address some of the limitations of BIOS. It was somewhat of a slow process, but by 2005, the idea caught on with other vendors, and the Unified EFI (UEFI) specification was adopted as a standard. </p>


 <p>These days just about all IBM-compatible desktop and server systems utilize the UEFI firmware standard. </p>

 <p>Instead of relying on a single boot sector on a hard drive to hold the boot loader program, UEFI specifies a special disk partition, called the  EFI System Partition (ESP), to store boot loader programs. This allows for any size of boot loader program, plus the ability to store multiple boot loader programs for multiple operating systems. </p>

 <p>The ESP setup utilizes the old Microsoft File Allocation Table (FAT) filesystem to store the boot loader programs. On Linux systems, the ESP is typically mounted in the  /boot/ efi directory, and the boot loader files are typically stored using the  .efi filename extension, such as  linux.efi . </p>

 <p>The UEFI firmware utilizes a built-in mini boot loader (sometimes referred to as a boot manager) that allows you to configure which boot loader program file to launch. </p>


 <p>Not all Linux distributions support the UEFI firmware. If you’re using a UEFI system, ensure that the Linux distribution you select supports it. </p>

 <p>With UEFI you need to register each individual boot loader file you want to appear at boot time in the boot manager interface menu. You can then select the boot loader to run each time you boot the system. </p>

<p>After the firmware finds and runs the boot loader, its job is done. The boot loader step in the boot process can be somewhat complicated; the next section dives into covering that. </p>

<h4>Features</h4>

<p>The UEFI standard also supports a feature called <font color="red">Secure Boot</font>, which only allows the execution of
signed EFI applications, that is, EFI applications authorized by the hardware manufacturer. This
feature increases the protection against malicious software, but can make it difficult to install
operating systems not covered by the manufacturer’s warranty.</p>


The UEFI, short for Unified Extensible Firmware Interface, differs from BIOS in some key points. As
the BIOS, the UEFI is also a firmware, but it can identify partitions and read many filesystems found
in them. The UEFI does not rely on the MBR, taking into account only the settings stored in its nonvolatile
memory (NVRAM) attached to the motherboard. These definitions indicate the location of
the UEFI compatible programs, called EFI applications, that will be executed automatically or called
from a boot menu. EFI applications can be bootloaders, operating system selectors, tools for system
diagnostics and repair, etc. They must be in a conventional storage device partition and in a
compatible filesystem. The standard compatible filesystems are FAT12, FAT16 and FAT32 for block
devices and ISO-9660 for optical media. This approach allows for the implementation of much more
sophisticated tools than those possible with BIOS.
The partition containing the EFI applications is called the EFI System Partition or just ESP. This
partition must not be shared with other system filesystems, like the root filesystem or user data
filesystems. The EFI directory in the ESP partition contains the applications pointed to by the entries
saved in the NVRAM.


Generally speaking, the pre-operating system boot steps on a system with UEFI are:
1. The POST (power-on self-test) process is executed to identify simple hardware failures as soon as
the machine is powered on.
2. The UEFI activates the basic components to load the system, like video output, keyboard and
storage media.
3. UEFI’s firmware reads the definitions stored in NVRAM to execute the pre-defined EFI
application stored in the ESP partition’s filesystem. Usually, the pre-defined EFI application is a
bootloader.
4. If the pre-defined EFI application is a bootloader, it will load the kernel to start the operating
system.
The UEFI standard also supports a feature called Secure Boot, which only allows the execution of
signed EFI applications, that is, EFI applications authorized by the hardware manufacturer. This
feature increases the protection against malicious software, but can make it difficult to install
operating systems not covered by the manufacturer’s warranty.

