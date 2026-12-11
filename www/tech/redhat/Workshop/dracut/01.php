
<h3>Repair boot in dracut Mode</h3>

<ol>
<li> Scan then reapply LVM configuration<br><br>
<text ID="cmd">
dracut:/#lvm vgscan<br>
dracut:/#lvm vgchange -ay<br>
</text><br>

<li>Mount essential filesystems<br><br>

<text ID="cmd">
dracut:/#mount /dev/mapper/rootvg-root /sysroot<br>
dracut:/#mount --bind /dev /sysroot/dev<br>
dracut:/#mount --bind /proc /sysroot/proc<br>
dracut:/#mount --bind /sys /sysroot/sys<br>
</text><br>


<li>Switch to bash<br><br>
<text ID="cmd">
dracut:/#chroot /sysroot<br><br>


bash-4.4#mount -av<br>
bash-4.4#vgs<br>
bash-4.4#lvs<br>
bash-4.4# cat /etc/default/grub<br><br>
</text>

<li>Now apply necessary changes in /etc/default/grub then regenerate grub file<br><br>


<text ID="cmd">
bash-4.4#grub2-mkconfig -o /boot/grub2/grub.cfg<br>
bash-4.4#exit<br><br>

dracut:/#reboot
</text>