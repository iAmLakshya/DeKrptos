<?php 
require_once '../includes/config.php';
require_once'../includes/leaderboard_corn.php';

$query = "SELECT * 
FROM  `users` 
WHERE  `state` !=  'pending'
AND  `dq` !=  '1'
AND  `school` !=  'Team DeKrptos'
ORDER BY  `lvlid` DESC ,  `xps` DESC  limit 1 ";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());
$rank1Userid=mysql_fetch_assoc($result);
$rank1Userid=$rank1Userid['userid'];

$query = "SELECT `nur1` FROM `users` WHERE `userid`=$rank1Userid";
$nur1 = mysql_query($query) or die(mysql_error());
$nur1=mysql_fetch_assoc($nur1);
$nur1=$nur1['nur1'];
$nur1++;
mysql_query("UPDATE `users` Set `nur1` = $nur1 WHERE `userid` = $rank1Userid");

$query = "SELECT * 
FROM  `users` 
WHERE  `state` !=  'pending'
AND  `dq` !=  '1'
AND  `school` !=  'Team DeKrptos'
ORDER BY  `lvlid` DESC ,  `xps` DESC ";
    $result = mysql_query($query) or die('Query failed: ' . mysql_error());
 
    //We find our number of rows
    $numberOfUsers = mysql_num_rows($result); 
    
    //And now iterate through our results
    for($i = 1; $i <= $numberOfUsers; $i++)
    {     
        $tr = mysql_fetch_array($result);
        $userid=$tr['userid'];
        $tr['name']=strtoupper($tr['name']);
        

    	$sql="SELECT `upOrDown` FROM `realtime_leaderboard` where  `userid` = $userid;";
    	$row=mysql_fetch_assoc(mysql_query($sql));
    	if ($row['upOrDown']=='up') {
    		$up=1;
    	}elseif($row['upOrDown']=='down'){
    		$up=0;
    	}else{
    		$up=2;
    	}

         if ($up==1) {
         	$state='<svg height="20" width="20" style="border-radius: 10px;"><polygon points="0,20 20,20 10,0" style="fill: rgb(68, 219, 44);border-radius:10px;stroke: rgba(0, 255, 110, 0.28);stroke-width:5px;"></polygon></svg>';
         }elseif ($up==0) {
         	$state='<svg height="20" width="20" style="border-radius:10px;"><polygon points="0,0 20,0 10,20" style="fill: rgb(219, 44, 44);border-radius:10px;stroke:rgba(255, 0, 0, 0.37);stroke-width: 5px;"></polygon></svg>';
         }else{
         	$state='<svg height="20" width="20"><circle cx="10" cy="10" r="10" fill="green" style="fill:rgb(19, 153, 236);"></circle></svg>';
         }
	            echo'<tr class="leaders" >';
				    echo"<td><!--<a href=\"$siteurl/hall-of-fame?rank=$i\"><strong style=\"color:black\">-->$i<strong><!--</a>--></td>";
                    echo'<td>'.$state.'</td>';
				    echo"<td><!--<a href=\"$siteurl/users?user=$userid\" >-->$tr[name]<!--<a>--></td>";
				    echo"<td><!--<a style=\"color:#363738\">-->$tr[school]<!--</a>--></td>";
				    echo"<td><!--<a href=\"$siteurl/dashboard?level=$tr[lvlid]\" style=\"color:#363738\" >-->$tr[lvlid]<!--</a>--></td>";
				    echo"<td><a style=\"color:#363738\">$tr[xps]</a></td>";
			    echo"</tr>"; 
    }
    
    mysql_close($connect);
?>