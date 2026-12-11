
package systeminfo;

import javax.swing.JOptionPane;


public class Main 
{

   
    public static void main(String[] args) 
    {
        String view="<HTML><font color='red'>  Eninam softwares  bagnadavid@gmail.com </font></HTML> ";
        
        String user=System.getProperty("user.name");
        view +="\n \n \u25cf Username : "+user;
        String country=System.getProperty("user.country");
        view +="\n \u25cf  Country : "+country;
        String language=System.getProperty("user.language");
        view +="\n \u25cf  Language : "+language;
        String home=System.getProperty("user.home");
        view +="\n \u25cf  User home directory : "+home;
        String dir=System.getProperty("user.dir");
        view +="\n \u25cf  Application directory : "+dir;
        String os=System.getProperty("os.name");
        view +="\n \u25cf  Operating System : "+os;
        String version=System.getProperty("os.version");
        view +="\n \u25cf  System Version : "+version;
        String file=System.getProperty("file.separator");
        view +="\n \u25cf  File Separator : "+file;
        String path=System.getProperty("path.separator");
        view +="\n \u25cf  Path Separator : "+path;
        String line=System.getProperty("line.separator");
        view +="\n \u25cf  Line Separator : "+line;
        String java=System.getProperty("java.version");
        view +="\n \u25cf  Java Version : "+java;
        String javahome=System.getProperty("java.home");
        view +="\n \u25cf  Java Home : "+javahome;
        String javapath=System.getProperty("java.class.path");
        view +="\n \u25cf  Java Class Path : "+javapath;
         String javavendor=System.getProperty("java.vendor");
        view +="\n \u25cf  Java Vendor : "+javavendor;
         String javavendorurl=System.getProperty("java.vendor.url");
        view +="\n \u25cf  Java Vendor URL : "+javavendorurl;
        
                 
        JOptionPane.showMessageDialog(null, view);  
    }
}
