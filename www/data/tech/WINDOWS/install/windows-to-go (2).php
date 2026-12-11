<h3>Windows To Go</h3>

<b>Overview of Windows To Go</b><br>
Windows To Go is a feature in Windows 10 Enterprise that you can use to boot and run Windows 10 directly from an external USB drive independently of the operating system currently installed on the computer. Before you use the Windows To Go feature, you must create a bootable USB drive with the Windows To Go workspace. You can manually create a Windows To Go drive from a computer running Windows 10 Enterprise, or you can use System Center Configuration Manager to provision Windows To Go.<br><br>


<b>Configuring a Windows To Go workspace</b><br>
Use the following procedure to enable Windows To Go:<br>

1. Copy the installation image (.wim file) that you want to use to an accessible location. You can mount
the Windows 10 installation media for this purpose.<br><br>

2. Insert your USB drive. This must be a certified Windows To Go USB drive.<br><br>


Note: The USB drive must have at least 25 GB of free space. For a list of certified devices,
refer to Hardware considerations for Windows To Go on the Microsoft TechNet website:
https://aka.ms/bp94x1<br><br>

3. Press the Windows key, type Windows To Go, and then press Enter. The Create a Windows To Go
workspace Wizard opens.<br><br>

4. On the Choose the drive you want to use page, select your USB drive, and then click Next.<br><br>

5. On the Choose a Windows 10 image page, click Add Search Location, and then navigate to the
.wim file folder location (typically D:\sources\install.wim) in the Windows image that you are going
to use for your Windows To Go workspace. Click Next.<br><br>

6. On the Set a BitLocker password (optional) page, select the Use BitLocker with my Windows To
Go workspace check box to protect the drive with BitLocker Drive Encryption. Enter a BitLocker
password, and then click Next.<br><br>

7. On the Ready to create your Windows to Go workspace page, click Create. Windows formats the
USB drive and provisions the drive for Windows to Go.<br><br>

8. The Choose a boot option page displays. Click Yes to automatically start from the USB drive if it is
present in the computer. Click No if you want to manually configure your computer’s firmware
settings, and then, click Save and restart.<br><br>

