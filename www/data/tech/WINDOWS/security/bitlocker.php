<h3>BitLocker</h3>


<p>BitLocker helps protect against data theft or exposure on computers that are lost or stolen. It also offers
more secure data deletion when you decommission computers. Data on a lost or stolen computer is
vulnerable to unauthorized access, either by a malicious user who is running a software-attack tool
against it or by someone transferring the computer’s hard disk to a different computer. BitLocker helps
mitigate unauthorized data access on lost or stolen computers by combining two major data-protection
procedures. It encrypts the entire Windows operating-system volume on a hard disk, and it encrypts multiple fixed volumes.</p>



<b>What is BitLocker?</b><br>
BitLocker provides protection for an operating system and the data stored by the operating system volume and other volumes on the computer. Additionally, it helps ensure that data that is stored on a computer remains encrypted,
even if someone tampers with the computer when the operating system is not running. BitLocker provides a closely integrated solution in Windows 10 that addresses the threats of data theft or exposure from lost, stolen, or computers that are decommissioned incorrectly.
Data on a lost or stolen computer can become vulnerable to unauthorized access when a malicious user runs a software-attack tool against it or transfers
the computer’s hard disk to a different computer. BitLocker helps mitigate unauthorized data access by
enhancing file and system protections. Additionally, BitLocker helps render data inaccessible when you decommission or recycle BitLocker-protected computers.
BitLocker performs two functions that provide offline data protection and system-integrity verification, including that it:<br><br>

Encrypts all data that is stored on a Windows operating-system volume and configured data volumes.
This includes the Windows operating system, hibernation and paging files, applications, and
application data. BitLocker also provides umbrella protection for non-Microsoft applications, which
benefits applications automatically when you install them on an encrypted volume.<br><br>

Is configured, by default, to use a Trusted Platform Module (TPM) to help ensure the integrity of the
startup components that an operating system uses in the early stages of the startup process. BitLocker
locks any BitLocker-protected volumes, so they remain protected even if someone tampers with the
computer when the operating system is not running. A later section of this module describes how you
can enable BitLocker on devices without a TPM chip.<br><br>


<b>BitLocker To Go</b><br>
When a laptop is lost, or stolen, the loss of data typically has more impact than the loss of the computer
asset. As more people use removable storage devices, they can lose data without losing a computer.
BitLocker To Go provides enhanced protection against data theft and exposure by extending BitLocker
support to removable storage devices, such as USB drives. You can manage BitLocker To Go by using
Group Policy, from Windows PowerShell, and by using the BitLocker Drive Encryption Control Panel app.
In Windows 10, users can encrypt their removable media by opening File Explorer, right-clicking the drive,
and then clicking Turn On BitLocker. Users then can choose a method with which to unlock the drive, including using the following:<br><br>

<ul>
<li>Password. This is a combination of letters, symbols, and numbers that a user will enter to unlock a drive.<br>
<li>Smart card. In most cases, an organization issues a smart card, and a user enters a smart-card PIN to unlock a drive.<br><br>
</ul>

After choosing an unlock method, users must print or save their recovery key. You can store this 48-digit
key in AD DS, so that you can use it if other unlocking methods fail, such as when users forget their
passwords. Finally, users must confirm their unlocking selections to begin encryption. When you insert a
BitLocker-protected drive into your computer, the Windows operating system will detect the encrypted drive and prompt you to unlock it.<br><br>


<b>BitLocker requirements</b><br>
In Windows 10, Windows 8.1, and Windows 7, BitLocker automatically prepares drives for use.
As a result, there is no need to create separate partitions before turning on BitLocker. This is an
improvement over BitLocker in Windows Vista, which required users to partition their hard drive manually.<br><br>

Windows 10 automatically creates the system partition on a hard drive. In a default installation,
a computer will have a separate system partition and an operating-system drive. The system
partition is smaller in Windows 10, Windows 8.1,
and Windows 7 than in Windows Vista, requiring only 100 megabytes (MB) of space.
You can use BitLocker to encrypt operating-system drives, fixed data drives, and removable data drives in
Windows 10. When you use BitLocker with data drives, you can format the drive with the extended file
allocation table (exFAT), FAT, FAT32, or NTFS file system, but the drive must have at least 64 MB of
available disk space. When you use BitLocker with operating-system drives, you must format the drive
with the NTFS file system.<br><br>

BitLocker stores its own encryption and decryption key in a hardware device that is separate from the
hard disk. Therefore, you must have one of the following:

<li>A computer with TPM 1.2 or newer.
<li>A removable USB memory device, such as a USB flash drive.

On computers that do not have TPM 1.2, you still can use BitLocker to encrypt the Windows operatingsystem
volume. However, this implementation requires the user to insert a USB startup key to start the
computer or resume from hibernation. Also, it does not provide the prestartup system-integrity
verification that BitLocker provides when working with a TPM.<br><br>

Additionally, BitLocker offers the option to lock the normal startup process until a user supplies a PIN or
inserts a removable USB device that contains a startup key. These additional security measures provide
multi-factor authentication and assurance that a computer will not start or resume from hibernation until
a user enters the correct PIN or startup key.<br><br>

<b>Hardware requirements</b><br>
To turn on BitLocker, a computer must:

1- Have the hard-drive space necessary for Windows 10 to create two disk partitions: one for the
operating-system volume and one for the system volume:<br>
<li> Operating-system volume. This partition includes the drive on which you install Windows. BitLocker encrypts this drive.

<li> System volume. A second partition is created, as needed, when you enable BitLocker in Windows 10. This partition must remain unencrypted so that you can start the computer. This partition must be at least 100 MB, and you must set it as the active partition.<br><br>


2- Have a BIOS or Unified Extensible Firmware Interface (UEFI) environment that is compatible with TPM
or supports USB devices during computer startup. The BIOS must be:
<font color="green">
<ul>
<li> Compliant with Trusted Computing Group (TCG).
<li> Set to start first from the hard disk, not the USB or CD drives.
<li> Able to read from a USB flash drive during startup.
</ul></font>


