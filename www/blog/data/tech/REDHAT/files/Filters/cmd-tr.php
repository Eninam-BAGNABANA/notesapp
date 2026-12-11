<h3>tr Command</h3>
Convert Characters in Output<br><br>

<fieldset><legend><font color="red">Syntax</font></legend>
<font color="blue">[user@redhat ~]$ tr  "C<sub>1</sub>C<sub>2</sub>...C<sub>n</sub>" "X<sub>1</sub>X<sub>2</sub>...X<sub>n</sub>" < <i>Filename</i></font><br><br>

Convert C<sub>i</sub> to X<sub>i</sub> , i ∈ [1,n]<br><br>

NB: If X<sub>i</sub> doesn't exist , X<sub>i-1</sub> will replace C<sub>i</sub>
</fieldset>

<br><br>
<font color="blue">[user@redhat ~]$ tr  "a" "A" < FICHIER1</font><br>
[root@redhat ~]# tr "ba" "A" < File1  (b become A, a become A)<br>
[root@redhat ~]# tr "ba" "BA" < File1 (b become B, a become A)<br>
[root@redhat ~]# tr "bash" "BAS" < File1 (b become B, a become A, s become S, h become S)<br>
[root@redhat ~]# tr "bash" "BASH" < File1 (b become B, a become A, s become S, h become H)<br>
[root@redhat ~]# tr "ba" "BASH" < File1 (b become B, a become A)<br>
[root@redhat ~]# tr "ba" "xy" < File1 (b become x, a become y)<br>