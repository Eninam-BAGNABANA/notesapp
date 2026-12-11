Server : 192.168.1.3
R1: 192.168.1.1
R2: 192.168.1.2


R1#sh clock
*0:13:53.122 UTC Mon Mar 1 1993
R1#sh ntp status
Clock is unsynchronized, stratum 16, no reference clock
nominal freq is 000.0000 Hz, actual freq is 000.0000 Hz, precision is 0**00
reference time is 00000000.00000000 (00:00:00.000 UTC Mon Jan 1 1990)
clock offset is 0.00 msec, root delay is 0.00  msec
root dispersion is 0.00 msec, peer dispersion is 0.00 msec.
R1#conf t
Enter configuration commands, one per line.  End with CNTL/Z.
R1(config)#ntp server 192.168.1.3
R1(config)#exit
R1#
%SYS-5-CONFIG_I: Configured from console by console

R1#sh clock
*19:10:10.349 UTC Mon May 13 2019
R1#sh ntp status
Clock is synchronized, stratum 2, reference is 192.168.1.3
nominal freq is 250.0000 Hz, actual freq is 249.9990 Hz, precision is 2**19
reference time is E05E040B.0000024E (19:10:03.590 UTC Mon May 13 2019)
clock offset is 0.00 msec, root delay is 0.00  msec
root dispersion is 0.02 msec, peer dispersion is 0.02 msec.
R1#