<?php
die('<center style="font-family:calibri;font-weight:100;font-size:90px;" ><h1>Servers are under maintenance, <br><pre style="color:red">Error: 500</pre></h1></center>');
//DATABASE CONFIGURATION
  $host='127.0.0.1';
  $user='root';
  $pass='AsdQwe@12';
  $db='dekrptos';
  $connect = mysql_connect($host, $user, $pass) or die("<center><h1>Sever under regular maintainance go and have a cup of coffie and come back soon</h1></center><br>". mysql_error()  );
  mysql_select_db($db) or die("Unable to connect DB, Please Contact at admin@DeKrptos.com  ");

//SITE CONFIGURATION
  $siteurl='http://dekrptos.arinspire.com';
  define('dp', "$siteurl/img/avatar.png");
  $dp="$siteurl/img/avatar.png";
  $description="DeKrptos is an online state of the art cryptic hunt. The competition tests one's power of logic, knowledge and creativity. Most signficantly, it assesses one's aptitude of making connection between discrete ideas.";
  $keywords="State,of,the,art,cryptic,treasure,hunt,dps,dps ranipur,lakshya,sidhant,satvik,decryptonite,Team Dekrptos,cryptics,segreta,25 march,state of the art cryptics hunt platform,www.facebook.com/dekrptos,scavanger hunt,login dekrptos,hints dekrptos,answers dekrptos, dekrptos 1.0,dekrptos 2.0 dekrptos lakshya,lakshya Singh Panwar,dekrptos sidahnt, Sidhant Choudhary, dekrptos Satvik,Satvik Saxena,DeKrptos is an online state of the art cryptic hunt. The competition tests one's power of logic, knowledge and creativity. Most signficantly, it assesses one's aptitude of making connection between discrete ideas,increase logic,free prizes,power of logic";
  $og_image=$siteurl."/img/icon.jpg";
  $site_title=" DeKrptos A state of the art Cryptic hunt platform";
  $salt="70fc323522371ce3deef8f47d6fbf592558cb5d2";

  // mysql_query("UPDATE `site_config` SET `value` = '$salt' where `options`='salt'") or die(mysql_error());
  ob_start();
  error_reporting(E_ALL);
//FOOTER COFIGURATION
  $facebook_link='https://www.facebook.com/dekrptos.official';
  $website_name='DeKrptos';
  $organisation_name="Arinspire";
  $organisation_url="#";
  $based_in="yes";
  if ($based_in=='yes') {
  	$based_in_place="DPS Ranipur, Haridwar";
  	$based_in_place_url="#";
  }
  $copyright_year="2015 - 2016";
//INDX COFIGURATION
  $index_mini_full_text_logo='<img src="'.$siteurl.'/img/mini-logo.png" />	';

 	/*echo "<!--
                                                               +--------------------------+
                                                               | YOU WON'T BE HERE MAN !! |
                                                               +--------------------------+
             11111111111111111111111      11111111111111111111111       1111111111111111111111        11111                   1111    
             11111111111111111111111      11111111111111111111111       1111111111111111111111        1111111                 1111    
                       1111               1111               1111                1111                 111111111               1111    
                       1111               1111               1111                1111                 11111111111             1111    
                       1111               1111               1111                1111                 1111111111111           1111    
                       1111               1111               1111                1111                 1111  111111111         1111    
                       1111               1111               1111                1111                 1111    111111111       1111 
                       1111               1111               1111                1111                 1111      111111111     1111      
                       1111               1111               1111                1111                 1111        111111111   1111       
             01111     1111               1111               1111                1111                 1111          111111111 1111
             01111     1111               1111               1111                1111                 1111            111111111111    
             01111     1111               1111               1111                1111                 1111              1111111111    
             01111111111111               11111111111111111111111       1111111111111111111111        1111                11111111    
             01111111111111               11111111111111111111111       1111111111111111111111        1111                  111111    
             
                                           1111                    1111             1111111111111111111111
                                           1111                    1111             1111111111111111111111
                                           1111                    1111             1111                  
                                           1111                    1111             1111                  
                                           1111                    1111             1111                  
                                           1111                    1111             1111111111111111111111
                                           1111                    1111             1111111111111111111111
                                           1111                    1111                               1111
                                           1111                    1111                               1111
                                           1111                    1111                               1111
                                           1111                    1111                               1111
                                           1111111111111111111111111111             1111111111111111111111
                                           1111111111111111111111111111             1111111111111111111111

                                                           +---------------------------------+
                                                           | http://developers.dekrptos.com  |
                                                           +---------------------------------+
                                                                                                        




-->";*/

?>
