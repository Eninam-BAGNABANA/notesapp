<h3>TPM</h3>


<b>Determining if a computer has a TPM 1.2 or newer chip</b>
BitLocker does not require a TPM. However, only a computer with a TPM can provide the additional
security of prestartup system-integrity verification. Perform the following procedure to determine if a
computer has a TPM 1.2 or newer chip:<br><br>

1. Open Control Panel, click System and Security, and then click BitLocker Drive Encryption.<br>
2. In the lower-left corner, click TPM Administration. The TPM Management on Local Computer
console opens. If the computer does not have a TPM 1.2 chip, the “Compatible TPM cannot be
found” message appears.<br><br>

<b>BitLocker modes</b><br>
BitLocker can run on two types of computers:<br>

Those with TPM 1.2 and newer.
Those without TPM 1.2, but which have a removable USB memory device.
Below is an in-depth examination of these two BitLocker modes.<br><br>


<b>Computers with TPM 1.2</b><br>
The most secure implementation of BitLocker
takes advantage of the enhanced security
capabilities of TPM 1.2 or newer. TPM is a
hardware component that manufacturers install in many newer computers. It works with BitLocker to help
protect user data and to ensure that offline tampering does not impact a computer that is running Windows 10.
BitLocker supports TPM 1.2, but it does not support older TPM versions. TPM 1.2 provides increased
standardization, security enhancement, and improved functionality compared to previous versions.
On computers that have TPM 1.2, BitLocker uses the enhanced TPM security capabilities to help ensure
that your data is accessible only if the computer's startup components appear unaltered and the encrypted disk is in the original computer.
If you enable BitLocker on a Windows 10–based computer that has TPM 1.2 or newer, you can add the
following additional authentication factors to the TPM protection:<br>

Configuration of BitLocker to lock the normal startup process until a user supplies a PIN or inserts a USB device, such as a flash drive, that contains a BitLocker startup key.<br>
The user should have both a PIN and a USB device.<br><br>


In a scenario that uses a TPM with an advanced-startup option, you can add a second factor of
authentication to the standard TPM protection: you can require that the user enters a PIN or provides a
startup key on a USB flash drive. To use a USB flash drive with a TPM, the computer must have a BIOS that
can read USB flash drives in the preoperating system environment (at startup). You can check your BIOS
by running a hardware test near the end of the BitLocker setup wizard.
These additional security measures provide multifactor authentication and help ensure that a computer
will not start or resume from hibernation until a user presents the correct authentication method.<br><br>

<b>How TPM works</b><br>
On computers equipped with a TPM, every time a computer starts, each of the early startup components,
such as the BIOS, the boot sector, and the boot manager code, examines the code that is about to run,
calculates a hash value, and stores the value in the TPM. Once that value is stored in the TPM, it cannot be
replaced until the user restarts the system, and TPM records a combination of these values.
Use these recorded values to help protect data by using the TPM to create a key that links to them. When
you create this type of key, the TPM encrypts it. Only that specific TPM can decrypt it. Each time the
computer starts, the TPM compares the values that the current startup generates with the values that
existed when the key was created. It decrypts the key only if those values match. This process is sealing and unsealing the key.<br>

As part of its verification process for system integrity, BitLocker examines and seals keys to the following measurements:

<font color="green">
<ul>
<li>The core root of trust for measurement.
<li>The BIOS and any platform extensions.
<li>Optional read-only memory (ROM) code.
<li>Master boot-record code.
<li>The NTFS boot sector.
<li>The Windows Boot Manager.
</ul>
</font>

If any of these items change unexpectedly, BitLocker locks the drive to prevent access or decryption.
Computers that do not have TPM 1.2 or newer BitLocker looks for and uses a TPM, by default. You can use Group Policy to allow BitLocker to work
without a TPM and store keys on an external USB flash drive. However, BitLocker will not be able to verify early startup components.<br><br>

You can enable BitLocker on a computer without TPM 1.2 if the BIOS can read from a USB flash drive in
the boot environment. This is because BitLocker will not unlock a protected volume until BitLocker’s own
volume master key is released by the computer's TPM or by a USB flash drive that contains the computer’s
BitLocker startup key. However, computers without TPMs will not be able to use the system-integrity verification that BitLocker provides.<br><br>

If a startup key is located on a USB flash drive, your computer must have a BIOS that can read USB flash
drives in the preoperating system environment (at startup). You can check your BIOS by running the
hardware test that is near the end of the BitLocker setup wizard.
To help determine whether a computer can read from a USB device during the boot process, use the
BitLocker system check as part of the BitLocker setup process. This system check performs tests to confirm
that the computer can read from USB devices properly at the appropriate time and that the computer meets other BitLocker requirements.<br><br>

