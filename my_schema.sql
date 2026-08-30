-- MariaDB dump 10.19  Distrib 10.6.15-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: psrsearch
-- ------------------------------------------------------
-- Server version	10.6.14-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `new_map`
--

DROP TABLE IF EXISTS `new_map`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `new_map` (
  `plot_id` int(11) NOT NULL,
  `filename` varchar(100) NOT NULL,
  `new_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`plot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_certification_plot`
--

DROP TABLE IF EXISTS `psrsearch_certification_plot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_certification_plot` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pulsar` tinyint(4) DEFAULT NULL,
  `rfi` tinyint(4) DEFAULT NULL,
  `noise` tinyint(4) DEFAULT NULL,
  `jname` varchar(20) DEFAULT NULL,
  `new` tinyint(4) DEFAULT NULL,
  `hint_text` varchar(500) DEFAULT NULL,
  `hint_image_name` varchar(150) DEFAULT NULL,
  `hint_image_path` varchar(150) DEFAULT NULL,
  `plot_type` varchar(20) DEFAULT NULL,
  `plot_path` varchar(512) DEFAULT NULL,
  `plot_filename` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=675 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_certification_sets`
--

DROP TABLE IF EXISTS `psrsearch_certification_sets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_certification_sets` (
  `cert_id` int(11) NOT NULL,
  `cert_plot_id` int(11) NOT NULL,
  PRIMARY KEY (`cert_id`,`cert_plot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_certifications`
--

DROP TABLE IF EXISTS `psrsearch_certifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
-- `cert_type`  is the granted certification level (an editable field, NOT the
--              row's position). `sort_order` drives the ladder sequence in the
--              PHP training flow; it is seeded equal to cert_type. `required`
--              (grandfathered) governs whether a level blocks full certification.
--              The legacy Flask app maps its explicit ORM columns only, so it
--              ignores sort_order/required — keep them additive with defaults.
CREATE TABLE `psrsearch_certifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cert_type` int(11) DEFAULT NULL,
  `sort_order` int(11) DEFAULT NULL,
  `required` tinyint(1) NOT NULL DEFAULT 1,
  `cert_name` varchar(100) DEFAULT NULL,
  `cert_title` varchar(100) DEFAULT NULL,
  `cert_description` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_completed_certifications`
--

DROP TABLE IF EXISTS `psrsearch_completed_certifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_completed_certifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cert_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cert_id` (`cert_id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21887 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_current_certification_set`
--

DROP TABLE IF EXISTS `psrsearch_current_certification_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_current_certification_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) DEFAULT NULL,
  `cert_plot_id` int(11) DEFAULT NULL,
  `completed` tinyint(4) DEFAULT NULL,
  `is_correct` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `cert_plot_id` (`cert_plot_id`)
) ENGINE=InnoDB AUTO_INCREMENT=219912 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_event_log`
--

DROP TABLE IF EXISTS `psrsearch_event_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_event_log` (
  `event_id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `event` int(11) DEFAULT NULL,
  `loggedtime` int(11) DEFAULT NULL,
  `login` datetime DEFAULT NULL,
  `logout` datetime DEFAULT NULL,
  PRIMARY KEY (`event_id`)
) ENGINE=InnoDB AUTO_INCREMENT=164862 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_finished_plots`
--

DROP TABLE IF EXISTS `psrsearch_finished_plots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_finished_plots` (
  `plot_id` int(11) NOT NULL,
  `survey_id` int(11) DEFAULT NULL,
  `profile` float DEFAULT NULL,
  `subints` float DEFAULT NULL,
  `subbands` float DEFAULT NULL,
  `dmcurve` float DEFAULT NULL,
  `score` float DEFAULT NULL,
  `noise` tinyint(1) DEFAULT NULL,
  `rfi` tinyint(1) DEFAULT NULL,
  `maybe` tinyint(1) DEFAULT NULL,
  `known` tinyint(1) DEFAULT NULL,
  `new_pulsar` tinyint(1) DEFAULT NULL,
  `sub_date` datetime DEFAULT NULL,
  `count` int(11) DEFAULT NULL,
  `wcount` int(11) DEFAULT NULL,
  PRIMARY KEY (`plot_id`),
  KEY `ndx_score` (`score`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_members`
--

DROP TABLE IF EXISTS `psrsearch_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_members` (
  `member_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(45) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `member_type` int(11) NOT NULL,
  `lastname` varchar(45) NOT NULL,
  `firstname` varchar(45) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  `activated` tinyint(1) NOT NULL DEFAULT 0,
  `status` int(11) DEFAULT NULL,
  `sub_test1` int(11) DEFAULT NULL,
  `sub_test2` int(11) DEFAULT NULL,
  `login` tinyint(1) DEFAULT NULL,
  `logout` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`member_id`),
  KEY `ndx_school_id` (`school_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10683 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_members_roles`
--

DROP TABLE IF EXISTS `psrsearch_members_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_members_roles` (
  `member_id` int(11) NOT NULL,
  `role` varchar(25) NOT NULL,
  PRIMARY KEY (`member_id`,`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_plots`
--

DROP TABLE IF EXISTS `psrsearch_plots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_plots` (
  `plot_id` int(11) NOT NULL AUTO_INCREMENT,
  `survey_id` tinyint(4) DEFAULT NULL,
  `filename` varchar(100) NOT NULL,
  `directory` varchar(100) NOT NULL,
  `period` float DEFAULT NULL,
  `DM` float DEFAULT NULL,
  `chi2` float DEFAULT NULL,
  `mjd` float DEFAULT NULL,
  `freq_channels` int(11) DEFAULT NULL,
  `plot_type` tinyint(4) NOT NULL,
  `RA_hr` tinyint(2) DEFAULT NULL,
  `RA_min` tinyint(2) DEFAULT NULL,
  `RA_sec` float DEFAULT NULL,
  `Dec_deg` smallint(5) DEFAULT NULL,
  `Dec_min` tinyint(4) DEFAULT NULL,
  `Dec_sec` float DEFAULT NULL,
  `l` float DEFAULT NULL,
  `b` float DEFAULT NULL,
  `ra` float DEFAULT NULL,
  `dec` float DEFAULT NULL,
  `pdot` float DEFAULT NULL,
  `lowdm` float DEFAULT NULL,
  `highdm` float DEFAULT NULL,
  `lowfreq` float DEFAULT NULL,
  `highfreq` float DEFAULT NULL,
  `dm0_chisqr_comparison` float DEFAULT NULL,
  `known_rfi_freq_diff` float DEFAULT NULL,
  `phase_wiggle_time` float DEFAULT NULL,
  `phase_wiggle_freq` float DEFAULT NULL,
  `ubc_ai` float DEFAULT NULL,
  `ubc_ai_v2` float DEFAULT NULL,
  `intervals` int(11) DEFAULT NULL,
  `profile_bins` int(11) DEFAULT NULL,
  `ndms` int(11) DEFAULT NULL,
  `observation_length` float DEFAULT NULL,
  `tsample` float DEFAULT NULL,
  `telescope` varchar(100) DEFAULT NULL,
  `candidate` varchar(100) DEFAULT NULL,
  `peace_score` float DEFAULT NULL,
  `data_type` int(11) DEFAULT 0,
  `processed` datetime DEFAULT NULL,
  `post` int(11) DEFAULT NULL,
  PRIMARY KEY (`plot_id`),
  UNIQUE KEY `udx_directory_filename` (`directory`,`filename`),
  KEY `ndx_loc` (`RA_hr`,`RA_min`,`RA_sec`,`Dec_deg`,`Dec_min`,`Dec_sec`),
  KEY `ndx_filename` (`filename`),
  KEY `ndx_chi2` (`chi2`),
  FULLTEXT KEY `ftx_filename` (`filename`)
) ENGINE=InnoDB AUTO_INCREMENT=3083244 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_plots_tranche`
--

DROP TABLE IF EXISTS `psrsearch_plots_tranche`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_plots_tranche` (
  `tranche_id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `survey_id` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  `tranche` text NOT NULL,
  PRIMARY KEY (`tranche_id`),
  UNIQUE KEY `udx_member_id_survey_id` (`member_id`,`survey_id`),
  KEY `idx_member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=505629 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_remap_plots`
--

DROP TABLE IF EXISTS `psrsearch_remap_plots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_remap_plots` (
  `plot_id` int(11) NOT NULL,
  `first_plot_id` int(11) NOT NULL,
  PRIMARY KEY (`plot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_requests`
--

DROP TABLE IF EXISTS `psrsearch_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `target_id` int(11) DEFAULT NULL,
  `member_id` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `created` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `modified` datetime NOT NULL,
  `modified_by` int(11) NOT NULL,
  `state` int(11) NOT NULL,
  `action` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1730 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_schools`
--

DROP TABLE IF EXISTS `psrsearch_schools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_schools` (
  `school_id` int(11) NOT NULL AUTO_INCREMENT,
  `schoolname` varchar(45) NOT NULL,
  `address` varchar(45) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`school_id`)
) ENGINE=InnoDB AUTO_INCREMENT=489 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_surveys`
--

DROP TABLE IF EXISTS `psrsearch_surveys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_surveys` (
  `survey_id` int(11) NOT NULL AUTO_INCREMENT,
  `alias` varchar(100) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `public` int(11) NOT NULL DEFAULT 0,
  `hidden` int(11) NOT NULL DEFAULT 0,
  `archived` int(11) NOT NULL DEFAULT 0,
  `grade_nmembers` tinyint(2) DEFAULT NULL,
  `grade_nteams` tinyint(2) DEFAULT NULL,
  `grade_expweight` float DEFAULT 1,
  `cert_required` int(11) NOT NULL,
  `exp_default` int(11) NOT NULL,
  `exp_numplots` int(11) NOT NULL,
  `exp_numplots_grants` int(11) NOT NULL,
  `exp_cert_grants` int(11) NOT NULL,
  `exp_teamleader_grants` int(11) NOT NULL,
  `exp_periodicity` int(11) NOT NULL,
  `exp_singlepulse` int(11) NOT NULL,
  `exp_expertview` int(11) NOT NULL DEFAULT 0,
  `join_policy` int(11) DEFAULT NULL,
  `discoverability` int(11) DEFAULT NULL,
  PRIMARY KEY (`survey_id`),
  UNIQUE KEY `undx_survey_shortname` (`alias`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_surveys_members`
--

DROP TABLE IF EXISTS `psrsearch_surveys_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_surveys_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `survey_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `owner` int(11) NOT NULL DEFAULT 0,
  `manager` int(11) NOT NULL DEFAULT 0,
  `member` int(11) NOT NULL DEFAULT 0,
  `team_member` int(11) NOT NULL DEFAULT 0,
  `experience` int(11) NOT NULL DEFAULT 0,
  `created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL DEFAULT 0,
  `modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modified_by` int(11) NOT NULL DEFAULT 0,
  `nplots` int(11) NOT NULL DEFAULT 0,
  `expertmode` tinyint(1) NOT NULL DEFAULT 0,
  `exp_leveloverride` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uidx_survey_member` (`survey_id`,`member_id`),
  KEY `idx_member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18081 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_surveys_teams`
--

DROP TABLE IF EXISTS `psrsearch_surveys_teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_surveys_teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `survey_id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  `created` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_surveys_total_rollup`
--

DROP TABLE IF EXISTS `psrsearch_surveys_total_rollup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_surveys_total_rollup` (
  `survey_id` int(11) NOT NULL DEFAULT 0,
  `plot_count` int(11) NOT NULL DEFAULT 0,
  `finished_count` int(11) NOT NULL DEFAULT 0,
  `view_count` int(11) NOT NULL DEFAULT 0,
  `new_count` int(11) NOT NULL DEFAULT 0,
  `known_count` int(11) NOT NULL DEFAULT 0,
  `maybe_count` int(11) NOT NULL DEFAULT 0,
  `rfi_count` int(11) NOT NULL DEFAULT 0,
  `noise_count` int(11) NOT NULL DEFAULT 0,
  `created` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 0,
  `modified` datetime DEFAULT NULL,
  `modified_by` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`survey_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_teams`
--

DROP TABLE IF EXISTS `psrsearch_teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_teams` (
  `team_id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL,
  `owner` int(11) DEFAULT NULL,
  `alias` varchar(64) DEFAULT NULL,
  `team_name` varchar(45) NOT NULL,
  `description` text DEFAULT NULL,
  `join_policy` int(11) NOT NULL,
  `discoverability` int(11) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`team_id`),
  KEY `ndx_school_id` (`school_id`)
) ENGINE=InnoDB AUTO_INCREMENT=631 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_teams_members`
--

DROP TABLE IF EXISTS `psrsearch_teams_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_teams_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `team_id` int(11) DEFAULT NULL,
  `leader` tinyint(1) DEFAULT NULL,
  `member` int(11) NOT NULL,
  `mentor` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ndx_member_id_team_id` (`member_id`,`team_id`),
  KEY `ndx_team_id` (`team_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11549 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_teams_monthly_rollup`
--

DROP TABLE IF EXISTS `psrsearch_teams_monthly_rollup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_teams_monthly_rollup` (
  `team_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `plot_count` int(11) NOT NULL,
  `known_count` int(11) NOT NULL,
  `rfi_count` int(11) NOT NULL,
  `updated` datetime DEFAULT NULL,
  PRIMARY KEY (`team_id`,`year`,`month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_teams_total_rollup`
--

DROP TABLE IF EXISTS `psrsearch_teams_total_rollup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_teams_total_rollup` (
  `team_id` int(11) NOT NULL,
  `plot_count` int(11) NOT NULL,
  `known_count` int(11) NOT NULL,
  `rfi_count` int(11) NOT NULL,
  `updated` datetime DEFAULT NULL,
  PRIMARY KEY (`team_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_teams_weekly_rollup`
--

DROP TABLE IF EXISTS `psrsearch_teams_weekly_rollup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_teams_weekly_rollup` (
  `team_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `week` int(11) NOT NULL,
  `plot_count` int(11) NOT NULL,
  `known_count` int(11) NOT NULL,
  `rfi_count` int(11) NOT NULL,
  `updated` datetime DEFAULT NULL,
  PRIMARY KEY (`team_id`,`year`,`week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_teams_yearly_rollup`
--

DROP TABLE IF EXISTS `psrsearch_teams_yearly_rollup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_teams_yearly_rollup` (
  `team_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `plot_count` int(11) NOT NULL,
  `known_count` int(11) NOT NULL,
  `rfi_count` int(11) NOT NULL,
  `updated` datetime DEFAULT NULL,
  PRIMARY KEY (`team_id`,`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_unfinished_plots`
--

DROP TABLE IF EXISTS `psrsearch_unfinished_plots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_unfinished_plots` (
  `id` bigint(11) NOT NULL AUTO_INCREMENT,
  `plot_id` int(11) NOT NULL,
  `survey_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `team_id` int(11) DEFAULT NULL,
  `state` int(11) NOT NULL,
  `modified` datetime NOT NULL,
  `created` datetime NOT NULL,
  `weight` float DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ndx_plot_id_member_id` (`plot_id`,`member_id`),
  KEY `ndx_team_id` (`team_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1614983 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_usermap`
--

DROP TABLE IF EXISTS `psrsearch_usermap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_usermap` (
  `user_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `psrsearch_viewed_plots`
--

DROP TABLE IF EXISTS `psrsearch_viewed_plots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psrsearch_viewed_plots` (
  `viewed_plot_id` int(11) NOT NULL AUTO_INCREMENT,
  `plot_id` int(11) NOT NULL,
  `survey_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  `profile` int(11) DEFAULT NULL,
  `subints` int(11) DEFAULT NULL,
  `subbands` int(11) DEFAULT NULL,
  `DM` int(11) DEFAULT NULL,
  `noise` tinyint(1) DEFAULT NULL,
  `rfi` tinyint(1) DEFAULT NULL,
  `maybe` tinyint(1) DEFAULT NULL,
  `known` varchar(45) DEFAULT NULL,
  `new_pulsar` tinyint(1) DEFAULT NULL,
  `comment` varchar(200) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `weight` float DEFAULT 1,
  PRIMARY KEY (`viewed_plot_id`),
  UNIQUE KEY `udx_plot_id_member_id` (`plot_id`,`member_id`),
  KEY `ndx_member_id` (`member_id`),
  KEY `ndx_plot_id` (`plot_id`),
  KEY `ndx_team_id` (`team_id`),
  KEY `ndx_survey_id` (`survey_id`),
  KEY `ndx_created` (`created`)
) ENGINE=InnoDB AUTO_INCREMENT=5761833 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-03-19  2:57:26

--
-- Editable certification pages (overview + per-level rich content, authored in
-- the admin with CKEditor, rendered via the HubZero content pipeline).
--
CREATE TABLE IF NOT EXISTS `psrsearch_certification_pages` (
  `slug` varchar(50) NOT NULL,
  `content` mediumtext,
  `modified` datetime DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================================
-- Generic training framework (see PROJECT.md). Certification is
-- migrated in as training #1; these generalize the psrsearch_
-- certification* tables so multiple laddered trainings coexist.
-- =============================================================
-- Phase 1: the generic psrsearch_training_* framework (see PROJECT.md).
-- Additive: creates empty tables, no behaviour change. Certification data is
-- migrated in Phase 2; legacy psrsearch_certification* tables stay authoritative
-- until the Flask cutover (Phase 6).

-- The registry: one row per training (ladder).
CREATE TABLE IF NOT EXISTS `psrsearch_training` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,                 -- slug, used in the URL
  `title` varchar(150) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `sort_order` int(11) DEFAULT NULL,            -- order among trainings
  `credential_role` varchar(100) DEFAULT NULL,  -- psc role granted on completion
  `set_size` int(11) NOT NULL DEFAULT 10,       -- items drawn per attempt
  `pass_threshold` int(11) NOT NULL DEFAULT 80, -- score to pass a level
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- The rungs (generalizes psrsearch_certifications). `level` is the granted
-- credential number (editable field); `sort_order` drives the ladder sequence;
-- `handler` selects the per-level scoring rule (was cert_name).
CREATE TABLE IF NOT EXISTS `psrsearch_training_level` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `level` int(11) DEFAULT NULL,
  `sort_order` int(11) DEFAULT NULL,
  `required` tinyint(1) NOT NULL DEFAULT 1,
  `name` varchar(100) DEFAULT NULL,             -- slug within the training
  `title` varchar(150) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `handler` varchar(50) DEFAULT NULL,           -- scoring rule key (pulsar/rfi/...)
  PRIMARY KEY (`id`),
  KEY `training_id` (`training_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- The questions/items (generalizes psrsearch_certification_plot). The
-- domain-specific answer values live in a flexible JSON `answer_key` so the
-- framework is not pulsar-specific; the level's `handler` interprets it.
CREATE TABLE IF NOT EXISTS `psrsearch_training_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `media_type` varchar(20) DEFAULT NULL,        -- was plot_type
  `media_path` varchar(512) DEFAULT NULL,       -- was plot_path
  `media_filename` varchar(150) DEFAULT NULL,   -- was plot_filename
  `label` varchar(50) DEFAULT NULL,             -- was jname
  `hint_text` varchar(500) DEFAULT NULL,
  `hint_image_name` varchar(150) DEFAULT NULL,
  `hint_image_path` varchar(150) DEFAULT NULL,
  `answer_key` longtext DEFAULT NULL CHECK (json_valid(`answer_key`)),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Which items belong to which level (generalizes psrsearch_certification_sets).
CREATE TABLE IF NOT EXISTS `psrsearch_training_level_item` (
  `level_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  PRIMARY KEY (`level_id`,`item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- A member's in-progress attempt (generalizes psrsearch_current_certification_set).
-- Now scoped by training_id + level_id so a member can hold one attempt per
-- training (the legacy table was member-only, allowing just one globally).
CREATE TABLE IF NOT EXISTS `psrsearch_training_attempt` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) DEFAULT NULL,
  `training_id` int(11) DEFAULT NULL,
  `level_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `completed` tinyint(4) DEFAULT NULL,
  `is_correct` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_training` (`member_id`,`training_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Passes/fails (generalizes psrsearch_completed_certifications).
CREATE TABLE IF NOT EXISTS `psrsearch_training_completion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) DEFAULT NULL,
  `training_id` int(11) DEFAULT NULL,
  `level_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_training` (`member_id`,`training_id`),
  KEY `level_id` (`level_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Editable page content per training (generalizes psrsearch_certification_pages).
CREATE TABLE IF NOT EXISTS `psrsearch_training_page` (
  `training_id` int(11) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`training_id`,`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
