1. When a system is started, where does it initially get the system time?
a. NTP
b. Software time
c. The hardware clock
d. Network time

1. C. When booting, a server reads the hardware clock and sets the local time according to hardware time.



2. Which of the following statements is not true about local time?
a. Local time is the current time in the current time zone.
b. In local time, DST is considered.
c. System time typically should correspond to the current local time.
d. Hardware time typically corresponds to the current local time.

2. D. Hardware time on Linux servers typically is set to UTC, but local administrators may choose to make an exception to that general habit.


3. Which is the recommended command in RHEL 8 to set the local time zone?
a. hwclock
b. tz
c. date
d. timedatectl

3. D. The timedatectl command, introduced as a new solution in RHEL 7, allows you to manage many aspects of time.



4. Which clock type would you recommend on a server that is not connected to any other server but needs to be configured with the most accurate time possible?
a. RTC
b. UTC
c. An atomic clock
d. NTP

4. C. Atomic clocks can be used as a very accurate alternative to the normal hardware clock.



5. Which configuration file contains the default list of NTP servers that should be contacted on RHEL 8?
a. /etc/ntp/ntp.conf
b. /etc/ntp.conf
c. /etc/chrony/chronyd.conf
d. /etc/chrony.conf

5. D. The /etc/chrony.conf file contains the default list of NTP servers that should be contacted on RHEL 8.

