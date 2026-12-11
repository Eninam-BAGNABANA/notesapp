<?PHP
include ($_SERVER["DOCUMENT_ROOT"]."/env/vars.php");   //FILES HEADERS
include ($site."/class/page.php");
$e=new page();
$e-> guide_phead("Réparer son démarrage en environnement dracut");
?>



<h3>Réparer son démarrage en environnement dracut</h3>
<!-- HTML Comments 
<a target="_blank" href="https://eniblog.ddns.net/ateliers/dracut/" >https://eniblog.ddns.net/ateliers/dracut/</a><br>
-->

<ol>
<li> Scanner puis appliquer la configuration LVM<br><br>
<text ID="cmd">
dracut:/#lvm vgscan<br>
dracut:/#lvm vgchange -ay<br>
</text><br>

<li>Monter les systèmes de fichiers essentiels<br><br>

<text ID="cmd">
dracut:/#mount /dev/mapper/rootvg-root /sysroot<br>
dracut:/#mount --bind /dev /sysroot/dev<br>
dracut:/#mount --bind /proc /sysroot/proc<br>
dracut:/#mount --bind /sys /sysroot/sys<br>
</text><br>


<li>Basculer en bash<br><br>
<text ID="cmd">
dracut:/#chroot /sysroot<br><br>


bash-4.4#mount -av<br>
bash-4.4#vgs<br>
bash-4.4#lvs<br>
bash-4.4# cat /etc/default/grub<br><br>
</text>

<li>Appliquer les modifications nécessaires dans le fichier /etc/default/grub puis regénérer le fichier grub <br><br>


<text ID="cmd">
bash-4.4#grub2-mkconfig -o /boot/grub2/grub.cfg<br>
bash-4.4#exit<br><br>

dracut:/#reboot
</text>


<?PHP $e-> ptail(); ?>