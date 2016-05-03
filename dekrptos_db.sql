-- phpMyAdmin SQL Dump
-- version 4.1.6
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2015 at 01:53 PM
-- Server version: 5.6.16
-- PHP Version: 5.5.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `dekrptos`
--

-- --------------------------------------------------------

--
-- Table structure for table `appeals`
--

CREATE TABLE IF NOT EXISTS `appeals` (
  `appeal_id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `cheatedOrNot` varchar(225) NOT NULL,
  `lastLevel` varchar(225) NOT NULL,
  `violationAppeal` varchar(225) NOT NULL,
  `howDidYouFindTheAnswer` varchar(225) NOT NULL,
  PRIMARY KEY (`appeal_id`),
  UNIQUE KEY `userid` (`userid`),
  UNIQUE KEY `appeal_id` (`appeal_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE IF NOT EXISTS `badges` (
  `badgeNumber` int(11) NOT NULL AUTO_INCREMENT,
  `badge` varchar(50) NOT NULL,
  PRIMARY KEY (`badgeNumber`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `chlnge_record`
--

CREATE TABLE IF NOT EXISTS `chlnge_record` (
  `chlngeId` int(11) NOT NULL AUTO_INCREMENT,
  `challenger` int(11) NOT NULL,
  `victim` int(11) NOT NULL,
  `challange` int(11) NOT NULL,
  `result` int(11) DEFAULT NULL,
  UNIQUE KEY `chlngeId` (`chlngeId`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `feeds`
--

CREATE TABLE IF NOT EXISTS `feeds` (
  `feed_id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `feed` varchar(500) NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`feed_id`),
  UNIQUE KEY `feed_id` (`feed_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=86 ;

--
-- Dumping data for table `feeds`
--

INSERT INTO `feeds` (`feed_id`, `userid`, `feed`, `time`) VALUES
(1, 1, 'Lakshya just crossed level 10', '2015-03-19 07:04:31'),
(2, 1, 'Lakshya just crossed level 10', '2015-03-19 07:04:49'),
(3, 1, 'LAKSHYA  Just beated the level 10 !! ', '2015-03-19 08:25:54'),
(4, 1, 'Lakshya  Just beated the level 10 !! ', '2015-03-19 08:27:12'),
(5, 1, 'Lakshya  Just beated the level 10 !! ', '2015-03-19 08:27:44'),
(6, 1, 'Lakshya  Just beated the level 10 !! ', '2015-03-19 08:31:24'),
(7, 1, 'Lakshya  Just beated the level 11 !! ', '2015-03-19 08:32:03'),
(8, 1, 'Lakshya  Just beated the level 12 !! ', '2015-03-19 08:34:22'),
(9, 1, 'Lakshya  Just beated the level 11 !! ', '2015-03-19 08:35:49'),
(10, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-19 08:35:49'),
(13, 1, 'Lakshya  Just beated the level 12 !! ', '2015-03-19 09:19:04'),
(16, 1, 'Lakshya  just got refered by  by rewarding  50 xps!! ', '2015-03-19 09:50:58'),
(35, 12, 'Parth Raghav  Just got his  account activated and working lets say him All The Best for the exciting levels he have to play! ', '2015-03-19 10:10:25'),
(39, 1, 'Lakshya  Just beated the level 12 !! ', '2015-03-19 11:20:11'),
(40, 1, 'Lakshya  Just beated the level 14 !! ', '2015-03-19 11:23:39'),
(41, 1, 'Lakshya  Just beated the level 15 !! ', '2015-03-19 11:23:49'),
(42, 1, 'Lakshya  Just beated the level 16 !! ', '2015-03-19 11:24:03'),
(43, 1, 'Lakshya  Just beated the level 17 !! ', '2015-03-19 11:24:20'),
(44, 1, 'Lakshya  Just got his  account activated and working lets say him All The Best for the exciting levels he have to play! ', '2015-03-19 11:58:26'),
(45, 27, 'Llllllllllllllllllllllll just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-19 14:28:06'),
(46, 28, 'Nnnnnnnnnnnnnnnnnnnnn just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-19 14:29:42'),
(47, 28, 'Nnnnnnnnnnnnnnnnnnnnn Just got his  account activated and working lets say him All The Best for the exciting levels he have to play! ', '2015-03-19 14:30:24'),
(48, 1, 'Lakshya  Just beated the level 18 !! ', '2015-03-19 14:35:05'),
(49, 1, 'Lakshya  Just beated the level 19 !! ', '2015-03-20 02:17:46'),
(50, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-20 02:17:47'),
(51, 29, 'Lakshya Singh Panwar just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-20 16:11:48'),
(52, 30, 'Lakshya Singh Panwar just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-20 16:12:40'),
(53, 31, 'Lakshya Singh Panwar just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-20 16:16:17'),
(54, 32, 'Lakshya Singh Panwar just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-20 16:18:36'),
(55, 32, 'Lakshya Singh Panwar Just got his  account activated and working lets say him All The Best for the exciting levels he have to play! ', '2015-03-20 16:19:26'),
(56, 1, 'Lakshya  Just beated the level 20 !! ', '2015-03-22 10:58:31'),
(57, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 10:58:32'),
(58, 1, 'Lakshya  Just beated the level 20 !! ', '2015-03-22 10:59:27'),
(59, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 10:59:27'),
(60, 1, 'Lakshya  Just beated the level 1 !! ', '2015-03-22 11:08:28'),
(61, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 11:08:29'),
(62, 1, 'Lakshya  Just beated the level 2 !! ', '2015-03-22 14:59:54'),
(63, 1, 'Lakshya  Just beated the level 4 !! ', '2015-03-22 15:00:23'),
(64, 1, 'Lakshya  Just beated the level 5 !! ', '2015-03-22 15:00:31'),
(65, 1, 'Lakshya  Just beated the level 6 !! ', '2015-03-22 15:04:03'),
(66, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 15:04:03'),
(67, 1, 'Lakshya  Just beated the level 7 !! ', '2015-03-22 15:12:54'),
(68, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 15:12:54'),
(69, 1, 'Lakshya  Just beated the level 9 !! ', '2015-03-22 15:17:38'),
(70, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 15:17:45'),
(71, 1, 'Lakshya  Just beated the level 10 !! ', '2015-03-22 15:22:17'),
(72, 1, 'Lakshya  got disqualifid for invalid activity and we expect you to play fare.', '2015-03-22 15:22:24'),
(73, 1, 'Lakshya  Just beated the level 11 !! ', '2015-03-22 17:29:22'),
(74, 29, 'Lakshya Singh Panwar just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-22 17:33:13'),
(75, 30, 'Lakshya Singh Panwar just joined our awesome DeKrptos community! Lets welcome him ', '2015-03-22 17:35:58'),
(76, 30, 'Lakshya Singh Panwar Just got his  account activated and working lets say him All The Best for the exciting levels he have to play! ', '2015-03-22 17:36:39'),
(77, 1, 'Lakshya Just got his new badge for `First 100 Logins`', '2015-03-23 10:17:17'),
(78, 1, 'Lakshya Just got his new badge for `First 100 Logins`', '2015-03-23 10:19:17'),
(79, 1, 'Lakshya Just got his new badge `First challenge` for having his first challenge', '2015-03-23 10:29:11'),
(80, 1, 'Lakshya Just got a new badge `1K Tries` for having his first 1000 Tries on DeKrptos', '2015-03-23 10:46:35'),
(81, 1, 'Lakshya Just got a new badge `1K Tries` for having his first 1000 Tries on DeKrptos', '2015-03-23 11:38:34'),
(82, 1, 'Lakshya Just got a new badge `1K Tries` for having his first 1000 Tries on DeKrptos', '2015-03-23 11:39:31'),
(83, 1, 'Lakshya Just got a new badge `1K Tries` for having his first 1000 Tries on DeKrptos', '2015-03-23 11:39:54'),
(84, 1, 'Lakshya Just got a new badge `First challenge Won` for winning his first challenge on DeKrptos', '2015-03-23 11:40:47'),
(85, 1, 'Lakshya Just got a new badge `First Time Rank 1` for having  first rank on DeKrptos', '2015-03-23 12:05:23');

-- --------------------------------------------------------

--
-- Table structure for table `hits`
--

CREATE TABLE IF NOT EXISTS `hits` (
  `userid` int(50) NOT NULL,
  `option` varchar(50) NOT NULL,
  `value` varchar(100) NOT NULL,
  `oid` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`oid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=39 ;

--
-- Dumping data for table `hits`
--

INSERT INTO `hits` (`userid`, `option`, `value`, `oid`) VALUES
(1, '4', '9', 16),
(1, '1', '22', 17),
(1, '2', '4', 18),
(12, '1', '0', 19),
(12, '2', '1', 20),
(1, '3', '0', 21),
(1, '5', '1', 22),
(1, '6', '1', 23),
(1, '7', '6', 24),
(1, '8', '2', 25),
(1, '9', '10', 26),
(1, '10', '9', 27),
(1, '11', '5', 28),
(1, '12', '12', 29),
(1, '13', '6', 30),
(1, '14', '6', 31),
(1, '15', '0', 32),
(1, '16', '0', 33),
(1, '17', '0', 34),
(1, '18', '1', 35),
(1, '19', '4', 36),
(1, '20', '0', 37),
(1, '21', '5', 38);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE IF NOT EXISTS `options` (
  `option_id` int(11) DEFAULT NULL,
  `value` varchar(225) NOT NULL,
  UNIQUE KEY `option_id` (`option_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `quesans`
--

CREATE TABLE IF NOT EXISTS `quesans` (
  `lvlid` int(3) NOT NULL AUTO_INCREMENT,
  `question` varchar(500) NOT NULL,
  `hint` varchar(500) NOT NULL,
  `srchint` varchar(500) NOT NULL,
  `value` int(225) NOT NULL,
  `answer` varchar(500) NOT NULL,
  `nxtlvlid` int(3) NOT NULL,
  `note` varchar(500) NOT NULL,
  PRIMARY KEY (`lvlid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=56 ;

--
-- Dumping data for table `quesans`
--

INSERT INTO `quesans` (`lvlid`, `question`, `hint`, `srchint`, `value`, `answer`, `nxtlvlid`, `note`) VALUES
(1, 'Ya my first world', 'Program', '<!--What will you write first in c-->', 84, 'helloworld', 2, ''),
(2, 'Bigger than Bigger', 'Timothy Donald "Tim" Cook', '<!-- + -->', 52, 'iphone6plus', 3, ''),
(3, '<img src=''img/dkdk3.jpg''>', 'Phenomenon', '<!-- Movie -->', 45, 'alfonsocuaron', 4, ''),
(4, '<img src=''img/Aanimal.jpg''>', 'who that !', '<!-- Scientific love it -->', 42, 'homosapiens', 5, ''),
(5, '2b or not 2b', 'thee', '<!-- U know he was one the greatest Writer in english -->', 40, 'hamlet', 6, ''),
(6, 'Give me your tired, your poor, your huddled masses yearning to breathe free.', 'Loftiness', '<!-- My neck is paining now by seeing this long bluish and greenish  -->', 7, 'statueofliberty', 7, ''),
(7, '<audio controls>   <source src="sword.ogg" type="audio/ogg">   <source src="sword.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>', 'Listen it if u can or go to android', '<!-- Energysword-->', 5000, 'lightsaber', 8, ''),
(8, '010100100110010101101110011010010110111001100111011101000110111101101110 ', 'Invented', '<!-- Typewriter -->', 5000, 'qwerty', 9, ''),
(9, 'Glyph', 'Quick I think So', '<!--go for more research-->', 9400, 'wikipedia', 10, ''),
(10, '', '', '<!-- 1 2 4 5 6 7 8 9 10 11 12 -->', 136000, 'mh370', 11, 'lost question like mh370'),
(11, '/', 'computing', '<!-- Cypher Code word for Commercial -->', 13700, 'fractionalslash', 12, ''),
(12, 'ATARI', 'Hippy''s Apple', '<!-- Mr. Batman we know who u are  -->', 15000, 'ronaldwayne', 13, ''),
(13, 'kajpa | _ _ _ _ _ (MISSILE MALE of IND)', '11th', '<!-- 2002+5 -->', 79000, 'avulpakirjainulabdeenabdulkalam', 14, ''),
(14, 'ACC', 'Xe, Xi', '<!-- Be Creative in cloud -->', 84200, 'adobecreativecloud', 15, ''),
(15, 'Cancer', 'Vocalist', '<!-- Rock Band    :: Question Contributed By DHRUV VERMA-->', 89800, 'wethekings', 16, ''),
(16, '^North^', '^North^', '<!--^North^-->', 95800, 'onedirection', 17, 'Only One Direction'),
(17, 'Date The Ads Backwards', 'Click on the Ads as it will help. See The Link\n\n', '<!-- watch that Uniform resource locator CAREFULLY-->', 99999, '18062003', 18, ''),
(18, 'People Say 999 = Mario', 'G***S', '<!--Swing Copters-->', 1000500, 'flappybird', 19, ''),
(19, 'Geomatria', 'Intelligent Microphone', '<!-- Do you remember Rabbit and Lion Story -->', 1001000, 'amazonecho', 20, 'Amazon''s eco '),
(20, 'nill', 'null', '<!-- Must Have IQ -->', 1001500, 'l', 21, ''),
(21, 'Jay', 'JEHangir', '<!-- I wanted to be the father of indian Air Mail -->', 1002000, 'jrdtata', 22, ''),
(22, 'QPIMLIEUEBTZCFRBXSGHMVSEEFKZCFINCLKSXGSUCFPQCKUFPMLFAT', 'Play Fair dont Jump the Que', '<!-- You might use monarchybdefgiklpqstuvwxz  as keysquare -->', 1002500, 'pleaseclicktheadsifyoulikedthegameitwillhelpdevelopers', 23, 'http://practicalcryptography.com/ciphers/playfair-cipher/'),
(23, 'UEFA', 'Sponsor', '<!--ATP -->', 1003000, 'theheinekencup', 24, ''),
(24, 'Logic!!', 'swastik but not hindu', '<!-- german politician but american -->', 1003500, 'thirdreich', 25, ''),
(25, 'i was born on 24 january 2004 and died young in 30 september 2014', 'FB Killed ME', '<!-- MOST probably FB DID !! :P  -->', 1004000, 'orkut', 26, ''),
(26, 'M _ _ E', 'written in c++', '<!--  neither mac not unix -->', 1004500, 'thomasreardon', 27, ''),
(27, 'X', 'Rival of MSOS', '<!-- if 2 is jaguar and 7 is lion then what is 10? -->', 1005000, 'yosemite', 28, ''),
(28, '01100101 01110011 01100001', 'astrium', '<!--ariane rocket family-->', 1005500, '67pchuryumovgerasimenko', 29, ''),
(29, 'yt', 'Wallet ', '<!-- Ebay Subsidy -->', 1006000, 'paypal', 30, ''),
(30, '<audio controls autoplay>   <source src="levelx.ogg" type="audio/ogg">   <source src="levelx.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>', 'We are one ', '<!-- For the game, For the World -->', 1006500, 'sonymusicentertainment', 31, ''),
(31, '<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script><!-- all --> <center><ins class="adsbygoogle"      style="display:inline-block;width:728px;height:90px"      data-ad-client="ca-pub-2124570711187779"      data-ad-slot="8126493045"></ins></center> </script>', 'Remember !&', '<!-- Click and see  -->', 1007000, 'wwwgoogleadservicescom', 32, ''),
(32, 'we read', '1<sub>st</sub>', '<!-- Biggest River  -->', 1007500, 'fluidconceptsandcreativeanalogiescomputermodelsofthefundamentalmechanismsofthought', 33, ''),
(33, 'iron, short elizabeth, alien on pandora, father', 'Initials and Shorts', '<!-- Are father of slangs -->', 1007500, 'feliznavidad', 34, 'fe + liz + navi + dad '),
(34, 'happy to be single....!!! ', 'LEFT hand is enough', '<!-- two lines game -->', 1008000, 'thestewardesses', 35, ''),
(35, '<audio controls autoplay>   <source src="really.ogg" type="audio/ogg">   <source src="really.mp3" type="audio/mpeg"> Your browser does not support the audio element. </audio>', 'Read the Source code hint ', '<!--Read the on screen hint-->', 1008500, 'timothydonaldcook', 36, ''),
(36, '', 'Unanswered  Question ', '<!-- Mice knows $@ -->', 1009000, 'theanswertotheultimatequestionoflifetheuniverseandeverything', 37, ''),
(37, 'Escape that Polyhedrone ', 'HTTP 200 OK', '<!-- World wide web -->', 1009500, 'wwwboxcom', 38, ''),
(38, 'Windows', 'Unix', '<!--Linux-->', 1010000, 'cplusplus', 39, ''),
(39, '', '%))', '<!--OK-->', 1010500, '404notfound', 40, ''),
(40, 'LOL', 'LMAO', '<!-- OMFG -->', 10011000, 'internetshorthand', 41, ''),
(41, 'Appale', 'Money And Money', '<!-- Not being offensive : China -->', 10011500, 'xiaomi', 42, ''),
(42, 'strlen()', 'WWW DeKrptos COM', '<!-- IQ Appriciated -->', 10012000, '18', 43, ''),
(43, '#000', 'White', '<!-- Got IT #FFF-->', 10012500, 'hexcolor', 44, ''),
(44, '<!-- Yeah You Can not see me see me -->', '<!-- You know I am !Going to the Territory! -->', '<!-- A 13-digit  of it are unique  -->', 10013000, '9780679601395', 45, ''),
(45, '<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script> <!-- play --> <ins class="adsbygoogle"      style="display:inline-block;width:300px;height:600px"      data-ad-client="ca-pub-2124570711187779"      data-ad-slot="8604171045"></ins> <script> (adsbygoogle = window.adsbygoogle || []).push({}); </script>', '??WTH IS this??', '<!-- Click and learn -->', 10013500, 'affiliatemarketing', 46, ''),
(46, 'Wait!! I said Wait let Others reach here, <br> there are only 50 lvls ', 'The Theory ____________________ Conversations', '<!-- a contemplative and rational type of abstract or generalizing thinking -->', 10014000, 'queueingtheory', 47, ''),
(47, '<img src=''http://upload.wikimedia.org/wikipedia/commons/6/6e/Lilac-Chaser.gif''>', 'Motion PIC', '<!-- Motion picture production and exhibition -->', 10014500, 'imagemaximum', 48, ''),
(48, '$a="Questions"; <br>strcpy($c,$a);<br> echo($b);<br> <strong>FATAL ERROR: Undeifiend variable $b in line 3</strong', '$B', '<!-- Have some CPY -->', 10050000, 'questions', 49, ''),
(49, '00000000000000000000000000000000000****000<br>00**00**00000<br>000000000000**000*000**0**0000<br>00000000000000**0000*00****00000000<br>00000000000**0000*00****000000000<br>0000000000**000*000**0**0000000<br>00000000000*****0000**00**0000000000000000000000000000000000000000000000', '(-_-)', '<!--11000011100101111100001010111101001000001100001110010111001100010010000011000011100101110011001000100000110000111001011100110100 -->', 10055000, 'wwwDeKrptoscom', 50, ''),
(50, 'Skip it and and sorry for the inconvenience you faced<script>', '', '</script>', 0, '', 51, ''),
(51, 'First thing you learned', 'Thing i learned', '<!-- Hello world-->', 10060000, 'myname', 52, ''),
(52, '(Y)', 'The BLUE', '<!-- + is rival -->', 10065000, 'thefacebook', 53, ''),
(53, 'Easter Egg', '<!-- Find ME -->', '<!-- Rub that Back  -->', 10070000, 'googledoodle', 54, ''),
(54, 'French Fries', 'remember wiki ??', '<!-- dead irishman  ??  -->', 10075000, 'uncyclopedia', 55, ''),
(55, 'Thanks for your participation do join us on 25<sup>th</sup> of December 2014<br><img src="img/certi.jpg" style="\n    height: 550px;\n    margin-left: -150px;\n"><script>', '', '</script>', 99999999, '', 55, '');

-- --------------------------------------------------------

--
-- Table structure for table `realtime_leaderboard`
--

CREATE TABLE IF NOT EXISTS `realtime_leaderboard` (
  `userid` int(50) DEFAULT NULL,
  `rank` int(50) NOT NULL,
  `oldRank` int(50) NOT NULL,
  `lvl` int(11) NOT NULL,
  `oldLvl` int(11) NOT NULL,
  `lastUpdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `upOrDown` text NOT NULL,
  UNIQUE KEY `userId` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `realtime_leaderboard`
--

INSERT INTO `realtime_leaderboard` (`userid`, `rank`, `oldRank`, `lvl`, `oldLvl`, `lastUpdate`, `upOrDown`) VALUES
(1, 1, 1, 12, 12, '2015-03-17 11:43:44', '-'),
(12, 2, 2, 9, 9, '2015-03-17 11:43:44', '-'),
(15, 3, 3, 7, 7, '2015-03-17 11:43:45', '-'),
(16, 4, 4, 7, 7, '2015-03-17 11:43:45', '-'),
(17, 5, 5, 7, 7, '2015-03-17 11:43:45', '-'),
(18, 6, 6, 7, 7, '2015-03-17 11:43:46', '-'),
(19, 7, 7, 7, 7, '2015-03-17 11:43:46', '-'),
(14, 8, 8, 4, 4, '2015-03-17 11:43:46', '-'),
(26, 9, 9, 1, 1, '2015-03-19 10:28:41', '-'),
(28, 9, 9, 1, 1, '2015-03-19 14:32:11', '-');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE IF NOT EXISTS `reports` (
  `report_id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `report` varchar(1000) NOT NULL,
  PRIMARY KEY (`report_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `rewarded_badge`
--

CREATE TABLE IF NOT EXISTS `rewarded_badge` (
  `userId` int(11) NOT NULL,
  `badgeNumber` int(11) NOT NULL AUTO_INCREMENT,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`badgeNumber`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `rewarded_badge`
--

INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES
(1, 6, '2015-03-23 10:46:35'),
(1, 7, '2015-03-23 11:40:47'),
(1, 8, '2015-03-23 12:05:23'),
(1, 10, '2015-03-23 10:29:11'),
(1, 11, '2015-03-23 10:19:17');

-- --------------------------------------------------------

--
-- Table structure for table `site_config`
--

CREATE TABLE IF NOT EXISTS `site_config` (
  `config_id` int(11) NOT NULL AUTO_INCREMENT,
  `options` varchar(225) NOT NULL,
  `value` varchar(225) NOT NULL,
  PRIMARY KEY (`config_id`),
  UNIQUE KEY `config_id` (`config_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `site_config`
--

INSERT INTO `site_config` (`config_id`, `options`, `value`) VALUES
(1, 'salt', '70fc323522371ce3deef8f47d6fbf592558cb5d2');

-- --------------------------------------------------------

--
-- Table structure for table `submited_quesans`
--

CREATE TABLE IF NOT EXISTS `submited_quesans` (
  `lvlid` int(3) NOT NULL AUTO_INCREMENT,
  `question` varchar(500) NOT NULL,
  `hint` varchar(500) NOT NULL,
  `srchint` varchar(500) NOT NULL,
  `answer` varchar(500) NOT NULL,
  `note` varchar(500) NOT NULL,
  `approved` int(1) NOT NULL DEFAULT '0',
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `author` varchar(50) NOT NULL,
  `file` varchar(225) DEFAULT NULL,
  PRIMARY KEY (`lvlid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `submited_quesans`
--

INSERT INTO `submited_quesans` (`lvlid`, `question`, `hint`, `srchint`, `answer`, `note`, `approved`, `time`, `author`, `file`) VALUES
(1, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:29:17', '1', ''),
(2, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:30:06', '1', ''),
(3, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:30:54', '1', ''),
(4, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:36:07', '1', ''),
(5, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:37:27', '1', ''),
(6, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:38:49', '1', ''),
(7, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:39:56', '1', ''),
(8, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:40:41', '1', ''),
(9, 'jjjjj', 'kkkkk', 'kkkkkk', 'kkkk', 'kkkkkk', 0, '2015-03-22 10:41:22', '1', ''),
(10, '', 'ajbjahd', 'bhbhbhdbfhbh', 'YEah test answer', 'dhfdbfmdlkfjdbwhfvhdbfkjsnkfmsklbdgsgdvjsndklmskndjsbhvdhbnfksdnfknjfbuevfjeb', 0, '2015-03-22 15:30:47', '1', 'http://dekrptos.io/uploads/user/b1d3a8fba2c3b1a07da18922ec3d5664.png'),
(11, '', 'ajbjahd', 'bhbhbhdbfhbh', 'YEah test answer', 'dhfdbfmdlkfjdbwhfvhdbfkjsnkfmsklbdgsgdvjsndklmskndjsbhvdhbnfksdnfknjfbuevfjeb', 0, '2015-03-22 15:30:48', '1', 'http://dekrptos.io/uploads/user/9fc14d103064494b6a2be4dbd1dcdf32.png'),
(12, 'sdsd', 'xzxzxz', 'axass', 'czxsxs', 'xsxsss', 0, '2015-03-22 15:49:47', '', ''),
(13, 'jjj', 'kkkkk', 'kkkkkk', 'jjjjjj', 'kkkkkk', 0, '2015-03-22 15:53:09', '1', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `userid` int(225) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `lvlid` int(3) NOT NULL,
  `xps` int(225) NOT NULL DEFAULT '100',
  `pendingXps` int(11) NOT NULL,
  `timestamp` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `gender` varchar(7) NOT NULL,
  `location` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `school` varchar(100) NOT NULL,
  `ref` int(50) NOT NULL,
  `suspect` int(5) NOT NULL DEFAULT '0',
  `dq` int(1) NOT NULL DEFAULT '0',
  `supportkey` varchar(100) NOT NULL,
  `state` varchar(10) NOT NULL DEFAULT 'pending',
  `authkey` varchar(100) NOT NULL,
  `activate_key` varchar(100) NOT NULL,
  `notl` int(5) NOT NULL,
  `dp` varchar(225) NOT NULL,
  `session` varchar(225) NOT NULL,
  `facebookIntegration` int(11) NOT NULL,
  `numberOfContributions` int(11) DEFAULT NULL,
  `numberOfChallenges` int(11) NOT NULL,
  `hits` int(11) NOT NULL,
  `nocWon` int(11) NOT NULL,
  `nur1` int(11) NOT NULL,
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=29 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userid`, `name`, `lvlid`, `xps`, `pendingXps`, `timestamp`, `email`, `gender`, `location`, `username`, `password`, `school`, `ref`, `suspect`, `dq`, `supportkey`, `state`, `authkey`, `activate_key`, `notl`, `dp`, `session`, `facebookIntegration`, `numberOfContributions`, `numberOfChallenges`, `hits`, `nocWon`, `nur1`) VALUES
(1, 'Lakshya ', 12, 101600, 0, ' 10:59:22pm 22-03-15', 'lakshyadps01@gmail.com', 'male', 'Haridwar', 'lakshya', '352426dc80c9784112b0b800dad5d9c003733f08', 'DPS Haridwar', 0, 4, 0, '2674cea93e3214abce13e072a2dc2ca5', 'online', '', '', 122, '', '903469dda765f135ba3dd165b3baf7a0d8d3c8a2', 0, NULL, 5, 15001, 1, 10),
(12, 'Parth Raghav', 9, 7000, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigy', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(14, 'JOHN DOE', 4, 7000, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigy', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(15, 'JOHN DOE', 7, 6992, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigysdsds', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(16, 'JOHN \r\n', 7, 6992, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigysdsds', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(17, 'Shagin', 7, 6992, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigysdsds', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(18, 'Shagun', 7, 6992, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigysdsds', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(19, 'jake\r\n', 7, 6992, 0, ' 11:51:54am 17-03-15', 'iniento12@gmail.com', 'male', 'New Delhi', 'parth', '04788c4f5295bc48719eb9d8d3dec40d', 'OmniProdigysdsds', 0, 0, 0, '30777b47a2424ff255c03b17a3d0fca7', 'offline', '', 'fda512ebf8c8d1db39e13c7bcb68667a', 1, '', '', 0, NULL, 0, 0, 0, 0),
(28, 'Nnnnnnnnnnnnnnnnnnnnn', 1, 100, 0, '07:59:42pm 19-03-15', 'nnnnn@j.cnnnnnnn', 'male', 'Nnnnnnnnnnnnnnnnnnn', 'nnnnnnnnn', '50723526dbe41fb9850ab12fec0a22fdd11455be', 'Nnnnnnnnnnnnnnnnn', 0, 0, 0, '', 'offline', '', '57e053c52bc2ebe4a932ce9a481cc41b', 0, '', '', 0, NULL, 0, 0, 0, 0);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
