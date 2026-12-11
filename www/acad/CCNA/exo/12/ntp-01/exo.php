<h3>Exercise NTP</h3>

Server : 192.168.1.3<br>
R1: 192.168.1.1<br>
R2: 192.168.1.2<br><br>


R1#sh clock<br>
*0:13:53.122 UTC Mon Mar 1 1993<br>
R1#sh ntp status<br>
Clock is unsynchronized, stratum 16, no reference clock<br>
nominal freq is 000.0000 Hz, actual freq is 000.0000 Hz, precision is 0**00<br>
reference time is 00000000.00000000 (00:00:00.000 UTC Mon Jan 1 1990)<br>
clock offset is 0.00 msec, root delay is 0.00  msec<br>
root dispersion is 0.00 msec, peer dispersion is 0.00 msec.<br><br>

R1#conf t<br>
Enter configuration commands, one per line.  End with CNTL/Z.<br>
R1(config)#ntp server 192.168.1.3<br>
R1(config)#exit<br>
R1#<br>
%SYS-5-CONFIG_I: Configured from console by console<br><br>

R1#sh clock<br>
*19:10:10.349 UTC Mon May 13 2019<br><br>

R1#sh ntp status<br>
Clock is synchronized, stratum 2, reference is 192.168.1.3<br>
nominal freq is 250.0000 Hz, actual freq is 249.9990 Hz, precision is 2**19<br>
reference time is E05E040B.0000024E (19:10:03.590 UTC Mon May 13 2019)<br>
clock offset is 0.00 msec, root delay is 0.00  msec<br>
root dispersion is 0.02 msec, peer dispersion is 0.02 msec.<br>
R1#<br>