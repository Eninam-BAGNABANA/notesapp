<h4>User information and authentication</h4>
A centralized identity management system will need to provide at l east two services:

<p>1. <font color="red">Account information:</font> This i n c l u d e s i nform a t i o n such a s a u s e r n a me, home d i rectory locat i o n ,
U I D a n d G I D, g ro u p m e m b e rs h i ps, e t c . Po p u l a r s o l u t i o n s i n c l u d e LDAP ( L i g htwe i g h t
D i rectory Access Protoco l ) , u s e d i n m u lt i p l e prod u cts s u c h as Active D i rectory a n d I PA
Server, a n d Network Information Services ( N I S).</p>

<p>2 . <font color="red">Authentication information:</font> A m e a n s f o r a syst e m to va l i d ate t h at a u s e r i s w h o h e/s h e
c l a i m s t o be. T h i s c a n be d o n e b y p rov i d i n g a c ry ptog ra p h i c password h a s h t o t h e c l i e n t
syste m , or by s e nd i n g t h e (e n c rypted) password to t h e server, a n d rece i v i n g a res p o n se. A n
L D A P server ca n p rov i d e a u t h e ntication i nfo r m a t i o n i n a d d it i o n t o acco u n t info r m a t i o n .
Kerberos o n l y prov i d e s S S O a u t h e nticat i o n services, a n d i s typica l l y u s e d a l o n g s i d e L D A P
u s e r i nformation. Ke r b e ros is u s e d i n bot h I PA S e rver a n d Active D i recto ry.</p>



<p>O n a Red Hat Enterprise L i n u x 7 syste m , l o c a l u s e r i nf o r m a t i o n is p rov i d e d by / e t c / p as swd,
w h i l e a u t h e ntication i nfo r m a t i o n (in t h e form of a h a s h ed password) i s p rov i d e d by
/ e t c / s h adow.</p>



yum -y install authconfig-gtk sssd krb5-workstation<br><br>

Applications > Sundry > Authentication<br><br>
