<?php 
    require_once '../includes/config.php';
    $query = "SELECT * FROM `users` where `school` !='Team DeKrptos'  ORDER by  `lvlid` DESC, `xps` DESC ";
    $result = mysql_query($query);
    $numberOfUsers = mysql_num_rows($result);
    

    for($i = 1; $i <= $numberOfUsers; $i++)
    {   
        //INSTILIZING LOOP
        $row = mysql_fetch_array($result); 
        $userid=$row['userid'];
        $lvl=$row['lvlid'];
        $rank = $i;
        
        //CHECKING WHETHER REAL TIME ROW FOR THE THE FOLLOWING USER
        $sql="SELECT * FROM `realtime_leaderboard` WHERE `userid`=$userid";
        $numrows=mysql_num_rows(mysql_query($sql));

        //REAL TIME ROW CREATION IF ROW DOES NOT EXIST FOR THE FOLLOWONG USER 
        if ($numrows==0) {
            $sql="INSERT INTO `realtime_leaderboard` (`userid`, `rank`, `oldRank`, `lvl`, `oldLvl`, `lastUpdate`, `upOrDown`) VALUES ('$userid', '', '', '', '', CURRENT_TIMESTAMP, '');";
            $query=mysql_query($sql) or die(mysql_error());
        }
        //REAL TIME RANK UPDATION
        $sql="SELECT `rank` FROM `realtime_leaderboard` WHERE `userid` = $userid";
        $row=mysql_fetch_assoc(mysql_query($sql));
        $oldRank=$row['rank'];

        $sql="UPDATE `realtime_leaderboard` SET `oldRank` = '$oldRank' WHERE `userid` = $userid;";
        $query=mysql_query($sql)or die(mysql_error());

        $sql="UPDATE `realtime_leaderboard` SET `rank` = '$rank' WHERE `userid` = $userid;";
        $query=mysql_query($sql);

        //REAL TIME LEVEL UPDATION
        $sql="SELECT `lvl` FROM `realtime_leaderboard` WHERE `userid` = $userid";
        $row=mysql_fetch_assoc(mysql_query($sql));
        $oldLvl=$row['lvl'];

        $sql="UPDATE `realtime_leaderboard` SET `oldLvl` = '$oldLvl' WHERE `userid` = $userid;";
        $query=mysql_query($sql)or die(mysql_error());

        $sql="UPDATE `realtime_leaderboard` SET `lvl` = '$lvl' WHERE `userid` = $userid;";
        $query=mysql_query($sql);

        if ($rank<$oldRank) {
            $sql="UPDATE `realtime_leaderboard` SET `upOrDown` = 'up' WHERE `userid` = $userid;";
            $query=mysql_query($sql);
        }elseif($rank>$oldRank){
            $sql="UPDATE `realtime_leaderboard` SET `upOrDown` = 'down' WHERE `userid` = $userid;";
            $query=mysql_query($sql);
        }elseif($rank==$oldRank){

            if ($oldLvl<$lvl) {
                $sql="UPDATE `realtime_leaderboard` SET `upOrDown` = 'up' WHERE `userid` = $userid;";
                $query=mysql_query($sql);
            }elseif($oldLvl>$lvl){
                $sql="UPDATE `realtime_leaderboard` SET `upOrDown` = 'down' WHERE `userid` = $userid;";
                $query=mysql_query($sql);
            }elseif($lvl=$oldLvl){
                $sql="UPDATE `realtime_leaderboard` SET `upOrDown` = '-' WHERE `userid` = $userid;";
                $query=mysql_query($sql);
            }

        }
     
    }// ./IF
?>