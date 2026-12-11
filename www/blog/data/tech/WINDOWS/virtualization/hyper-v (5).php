
<h3>Hyper-V</h3>


<h4>Hyper-V on Windows 10</h4>
<b>Client Hyper-V requirements</b><br>
To implement Client Hyper-V in Windows 10, a computer must meet the following requirements:<br>

<b>Processor</b>
<UL>
<li>A computer must have an x64 processor that supports hardware-assisted virtualization, Data Execution Prevention (DEP) and Second Level Address Translation (SLAT). SLAT reduces the overhead incurred during the virtual-to-physical address mapping process performed for VMs. 
<li>Additionally, the processor must be running the 64-bit version of the Pro, Enterprise, or Education editions of Windows 10. 
<li>Client Hyper-V can run 32-bit and 64-bit VMs.
</UL>

<b>Memory</b>
 <ul>
 <li>A computer must have at least 4 gigabytes (GB) of physical memory to support Client Hyper-V. 
 <li>The memory in a computer is allocated and unallocated dynamically as required by the VMs. 
 <li>You can run several VMs on a Windows 10 computer if it meets the minimum memory requirement. 
 <li>Depending on the specific requirements of the VMs, you might need to install more physical memory.
</ul>

<b>Storage</b><br>
 Client Hyper-V can use any storage that is available to Windows 10. You can store VMs independent of the underlying storage, on:<br>
o Internal or locally attached disks.<br>
o Network-attached storage (NAS) over Server Message Block 3.0 (SMB 3.0) and shared folders.<br>
o Storage area network (SAN).<br>



