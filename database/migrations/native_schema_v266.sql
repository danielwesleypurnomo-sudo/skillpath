SET FOREIGN_KEY_CHECKS = 0;
-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: skillpath_v266
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `achievements`
--

DROP TABLE IF EXISTS `achievements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `achievements` (
  `achievement_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `category` enum('menjelajah','mendokumentasikan','merefleksikan','bertumbuh') NOT NULL,
  `icon` varchar(60) NOT NULL DEFAULT 'award',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`achievement_id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `activities`
--

DROP TABLE IF EXISTS `activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activities` (
  `activity_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`activity_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `activity_skill_mapping`
--

DROP TABLE IF EXISTS `activity_skill_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_skill_mapping` (
  `activity_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`activity_id`,`skill_id`),
  KEY `fk_asm_skill` (`skill_id`),
  CONSTRAINT `fk_asm_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_asm_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_assignments`
--

DROP TABLE IF EXISTS `assessment_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_assignments` (
  `assignment_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `attempt_id` bigint(20) unsigned NOT NULL,
  `competency_code` varchar(8) NOT NULL,
  `lesson_code` varchar(16) NOT NULL,
  `recommendation_type` enum('dasar','penguatan','lanjutan') NOT NULL,
  `priority_rank` tinyint(3) unsigned NOT NULL,
  `source_score` decimal(5,2) NOT NULL,
  `status` enum('assigned','completed') NOT NULL DEFAULT 'assigned',
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`assignment_id`),
  UNIQUE KEY `uq_assigned_lesson_per_attempt` (`attempt_id`,`lesson_code`),
  KEY `ix_assignment_user_status` (`user_id`,`status`,`assigned_at`),
  KEY `fk_assign_comp` (`competency_code`),
  KEY `fk_assign_lesson` (`lesson_code`),
  CONSTRAINT `fk_assign_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `assessment_attempts` (`attempt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_assign_comp` FOREIGN KEY (`competency_code`) REFERENCES `assessment_competencies` (`competency_code`) ON UPDATE CASCADE,
  CONSTRAINT `fk_assign_lesson` FOREIGN KEY (`lesson_code`) REFERENCES `assessment_lessons` (`lesson_code`) ON UPDATE CASCADE,
  CONSTRAINT `fk_assign_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_attempt_items`
--

DROP TABLE IF EXISTS `assessment_attempt_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_attempt_items` (
  `attempt_id` bigint(20) unsigned NOT NULL,
  `question_code` varchar(20) NOT NULL,
  `competency_code` varchar(8) NOT NULL,
  `display_order` tinyint(3) unsigned NOT NULL,
  `stem_snapshot` text NOT NULL,
  `option_a_snapshot` text NOT NULL,
  `option_b_snapshot` text NOT NULL,
  `option_c_snapshot` text NOT NULL,
  `option_d_snapshot` text NOT NULL,
  `correct_option_snapshot` char(1) NOT NULL,
  `explanation_snapshot` text NOT NULL,
  `points_max` tinyint(3) unsigned NOT NULL,
  `chosen_option` char(1) DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `points_awarded` tinyint(3) unsigned DEFAULT NULL,
  PRIMARY KEY (`attempt_id`,`question_code`),
  UNIQUE KEY `uq_assitem_order` (`attempt_id`,`display_order`),
  KEY `ix_assitem_comp` (`competency_code`),
  KEY `fk_assitem_question` (`question_code`),
  CONSTRAINT `fk_assitem_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `assessment_attempts` (`attempt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_assitem_question` FOREIGN KEY (`question_code`) REFERENCES `assessment_questions` (`question_code`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_attempts`
--

DROP TABLE IF EXISTS `assessment_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_attempts` (
  `attempt_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `profession_id` int(10) unsigned NOT NULL,
  `package` enum('A','B') NOT NULL,
  `status` enum('started','submitted') NOT NULL DEFAULT 'started',
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL,
  `earned_points` decimal(10,2) DEFAULT NULL,
  `available_points` decimal(10,2) DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`attempt_id`),
  UNIQUE KEY `uq_attempt_user_prof_package` (`user_id`,`profession_id`,`package`),
  KEY `ix_attempt_user_submitted` (`user_id`,`submitted_at`),
  KEY `fk_assatt_prof` (`profession_id`),
  CONSTRAINT `fk_assatt_prof` FOREIGN KEY (`profession_id`) REFERENCES `assessment_professions` (`profession_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_assatt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_competencies`
--

DROP TABLE IF EXISTS `assessment_competencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_competencies` (
  `competency_code` varchar(8) NOT NULL,
  `profession_id` int(10) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `objective` text NOT NULL,
  `indicator` text NOT NULL,
  `source_title` varchar(400) NOT NULL,
  `source_url` varchar(400) NOT NULL,
  `sort_order` tinyint(3) unsigned NOT NULL,
  PRIMARY KEY (`competency_code`),
  UNIQUE KEY `uq_asscomp_prof_order` (`profession_id`,`sort_order`),
  CONSTRAINT `fk_asscomp_prof` FOREIGN KEY (`profession_id`) REFERENCES `assessment_professions` (`profession_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_lesson_guides`
--

DROP TABLE IF EXISTS `assessment_lesson_guides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_lesson_guides` (
  `lesson_code` varchar(16) NOT NULL,
  `learning_target` text NOT NULL,
  `guided_activity` text NOT NULL,
  `common_mistake` text NOT NULL,
  `quick_check` text NOT NULL,
  `quick_answer` text NOT NULL,
  `authoring_note` varchar(180) NOT NULL DEFAULT 'Naskah orisinal SkillPath; acuan topik IBM SkillsBuild',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`lesson_code`),
  CONSTRAINT `fk_assguide_lesson` FOREIGN KEY (`lesson_code`) REFERENCES `assessment_lessons` (`lesson_code`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_lesson_progress`
--

DROP TABLE IF EXISTS `assessment_lesson_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_lesson_progress` (
  `user_id` int(10) unsigned NOT NULL,
  `lesson_code` varchar(16) NOT NULL,
  `completed_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`,`lesson_code`),
  KEY `fk_alp_lesson` (`lesson_code`),
  CONSTRAINT `fk_alp_lesson` FOREIGN KEY (`lesson_code`) REFERENCES `assessment_lessons` (`lesson_code`) ON UPDATE CASCADE,
  CONSTRAINT `fk_alp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_lessons`
--

DROP TABLE IF EXISTS `assessment_lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_lessons` (
  `lesson_code` varchar(16) NOT NULL,
  `competency_code` varchar(8) NOT NULL,
  `sequence_no` tinyint(3) unsigned NOT NULL,
  `title` varchar(220) NOT NULL,
  `content` longtext NOT NULL,
  `worked_example` text NOT NULL,
  `practice_prompt` text NOT NULL,
  `practice_guidance` text NOT NULL,
  `source_url` varchar(400) NOT NULL,
  PRIMARY KEY (`lesson_code`),
  UNIQUE KEY `uq_asslesson_order` (`competency_code`,`sequence_no`),
  CONSTRAINT `fk_asslesson_comp` FOREIGN KEY (`competency_code`) REFERENCES `assessment_competencies` (`competency_code`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_professions`
--

DROP TABLE IF EXISTS `assessment_professions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_professions` (
  `profession_id` int(10) unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `curriculum_provider` varchar(120) NOT NULL DEFAULT 'IBM SkillsBuild',
  `curriculum_url` varchar(400) NOT NULL,
  PRIMARY KEY (`profession_id`),
  CONSTRAINT `fk_assprof_prof` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_questions`
--

DROP TABLE IF EXISTS `assessment_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_questions` (
  `question_code` varchar(20) NOT NULL,
  `competency_code` varchar(8) NOT NULL,
  `package` enum('A','B') NOT NULL,
  `question_type` varchar(40) NOT NULL,
  `indicator` varchar(250) NOT NULL,
  `points` tinyint(3) unsigned NOT NULL,
  `stem` text NOT NULL,
  `option_a` text NOT NULL,
  `option_b` text NOT NULL,
  `option_c` text NOT NULL,
  `option_d` text NOT NULL,
  `correct_option` char(1) NOT NULL,
  `explanation` text NOT NULL,
  `source_title` varchar(400) NOT NULL,
  `source_url` varchar(400) NOT NULL,
  `review_status` enum('draft','approved') NOT NULL DEFAULT 'draft',
  PRIMARY KEY (`question_code`),
  KEY `ix_assq_comp_package` (`competency_code`,`package`),
  CONSTRAINT `fk_assq_comp` FOREIGN KEY (`competency_code`) REFERENCES `assessment_competencies` (`competency_code`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `assessment_source_register`
--

DROP TABLE IF EXISTS `assessment_source_register`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_source_register` (
  `competency_code` varchar(8) NOT NULL,
  `catalog_course_titles` text NOT NULL,
  `public_catalog_url` varchar(400) NOT NULL,
  `reference_scope` text NOT NULL,
  `verification_level` varchar(100) NOT NULL,
  `verified_on` date NOT NULL,
  PRIMARY KEY (`competency_code`),
  CONSTRAINT `fk_asssource_comp` FOREIGN KEY (`competency_code`) REFERENCES `assessment_competencies` (`competency_code`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bookmarked_professions`
--

DROP TABLE IF EXISTS `bookmarked_professions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookmarked_professions` (
  `user_id` int(10) unsigned NOT NULL,
  `profession_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`,`profession_id`),
  KEY `fk_bookmark_profession` (`profession_id`),
  CONSTRAINT `fk_bookmark_profession` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bookmark_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `development_plans`
--

DROP TABLE IF EXISTS `development_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `development_plans` (
  `plan_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `profession_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(160) NOT NULL,
  `action_note` text NOT NULL,
  `target_date` date DEFAULT NULL,
  `status` enum('planned','in_progress','completed') NOT NULL DEFAULT 'planned',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`plan_id`),
  KEY `idx_plans_user` (`user_id`,`status`),
  KEY `fk_plan_profession` (`profession_id`),
  KEY `fk_plan_skill` (`skill_id`),
  CONSTRAINT `fk_plan_profession` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_plan_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_plan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `experience_activities`
--

DROP TABLE IF EXISTS `experience_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `experience_activities` (
  `experience_id` int(10) unsigned NOT NULL,
  `activity_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`experience_id`,`activity_id`),
  KEY `fk_ea_activity` (`activity_id`),
  CONSTRAINT `fk_ea_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_ea_experience` FOREIGN KEY (`experience_id`) REFERENCES `experiences` (`experience_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `experience_tools`
--

DROP TABLE IF EXISTS `experience_tools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `experience_tools` (
  `experience_id` int(10) unsigned NOT NULL,
  `tool_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`experience_id`,`tool_id`),
  KEY `fk_et_tool` (`tool_id`),
  CONSTRAINT `fk_et_experience` FOREIGN KEY (`experience_id`) REFERENCES `experiences` (`experience_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_et_tool` FOREIGN KEY (`tool_id`) REFERENCES `tools` (`tool_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `experiences`
--

DROP TABLE IF EXISTS `experiences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `experiences` (
  `experience_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `title` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  `experience_type` varchar(80) NOT NULL,
  `institution` varchar(160) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `project_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`experience_id`),
  KEY `fk_experience_user` (`user_id`),
  CONSTRAINT `fk_experience_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `profession_categories`
--

DROP TABLE IF EXISTS `profession_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profession_categories` (
  `category_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `profession_skill_sources`
--

DROP TABLE IF EXISTS `profession_skill_sources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profession_skill_sources` (
  `profession_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  `source_name` varchar(160) NOT NULL DEFAULT 'Kurasi internal SkillPath',
  `source_url` varchar(500) DEFAULT NULL,
  `mapping_method` varchar(100) NOT NULL DEFAULT 'Kurasi administrator',
  `rationale` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`profession_id`,`skill_id`),
  CONSTRAINT `fk_pss_profession_skill` FOREIGN KEY (`profession_id`, `skill_id`) REFERENCES `profession_skills` (`profession_id`, `skill_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `profession_skills`
--

DROP TABLE IF EXISTS `profession_skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profession_skills` (
  `profession_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  `is_core` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`profession_id`,`skill_id`),
  KEY `fk_ps_skill` (`skill_id`),
  CONSTRAINT `fk_ps_profession` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ps_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `professions`
--

DROP TABLE IF EXISTS `professions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `professions` (
  `profession_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `onet_code` varchar(30) DEFAULT NULL,
  `source` varchar(100) NOT NULL DEFAULT 'O*NET',
  `last_updated` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`profession_id`),
  UNIQUE KEY `onet_code` (`onet_code`),
  KEY `fk_profession_category` (`category_id`),
  CONSTRAINT `fk_profession_category` FOREIGN KEY (`category_id`) REFERENCES `profession_categories` (`category_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `reference_resources`
--

DROP TABLE IF EXISTS `reference_resources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reference_resources` (
  `resource_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `profession_id` int(10) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `url` varchar(500) NOT NULL,
  `source` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`resource_id`),
  KEY `fk_resource_profession` (`profession_id`),
  CONSTRAINT `fk_resource_profession` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `reflections`
--

DROP TABLE IF EXISTS `reflections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reflections` (
  `reflection_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `profession_id` int(10) unsigned NOT NULL,
  `title` varchar(160) NOT NULL,
  `content` text NOT NULL,
  `development_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`reflection_id`),
  KEY `fk_reflection_user` (`user_id`),
  KEY `fk_reflection_profession` (`profession_id`),
  CONSTRAINT `fk_reflection_profession` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_reflection_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `resource_skills`
--

DROP TABLE IF EXISTS `resource_skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resource_skills` (
  `resource_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`resource_id`,`skill_id`),
  KEY `fk_rs_skill` (`skill_id`),
  CONSTRAINT `fk_rs_resource` FOREIGN KEY (`resource_id`) REFERENCES `reference_resources` (`resource_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rs_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `skills`
--

DROP TABLE IF EXISTS `skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `skills` (
  `skill_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `onet_code` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`skill_id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `onet_code` (`onet_code`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tools`
--

DROP TABLE IF EXISTS `tools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tools` (
  `tool_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`tool_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_achievements`
--

DROP TABLE IF EXISTS `user_achievements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_achievements` (
  `user_id` int(10) unsigned NOT NULL,
  `achievement_id` int(10) unsigned NOT NULL,
  `earned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`,`achievement_id`),
  KEY `idx_ua_recent` (`user_id`,`earned_at`),
  KEY `fk_ua_achievement` (`achievement_id`),
  CONSTRAINT `fk_ua_achievement` FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`achievement_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_ua_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_activity_events`
--

DROP TABLE IF EXISTS `user_activity_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_activity_events` (
  `event_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `event_name` varchar(60) NOT NULL,
  `entity_type` varchar(40) DEFAULT NULL,
  `entity_id` int(10) unsigned DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `occurred_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`event_id`),
  KEY `idx_uae_user_time` (`user_id`,`occurred_at`),
  KEY `idx_uae_name_time` (`event_name`,`occurred_at`),
  KEY `idx_uae_entity` (`entity_type`,`entity_id`),
  CONSTRAINT `fk_uae_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_notifications`
--

DROP TABLE IF EXISTS `user_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_notifications` (
  `notification_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `entity_type` varchar(40) DEFAULT NULL,
  `entity_id` int(10) unsigned DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`),
  KEY `idx_un_user_read_time` (`user_id`,`read_at`,`created_at`),
  CONSTRAINT `fk_un_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_onboarding`
--

DROP TABLE IF EXISTS `user_onboarding`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_onboarding` (
  `user_id` int(10) unsigned NOT NULL,
  `status` enum('not_started','in_progress','completed','skipped') NOT NULL DEFAULT 'not_started',
  `current_step` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `dismissed_at` datetime DEFAULT NULL,
  `last_seen_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `fk_user_onboarding_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_selected_professions`
--

DROP TABLE IF EXISTS `user_selected_professions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_selected_professions` (
  `selection_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `profession_id` int(10) unsigned NOT NULL,
  `selected_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`selection_id`),
  KEY `idx_user_active` (`user_id`,`is_active`),
  KEY `fk_usp_profession` (`profession_id`),
  CONSTRAINT `fk_usp_profession` FOREIGN KEY (`profession_id`) REFERENCES `professions` (`profession_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_usp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `user_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `university` varchar(150) DEFAULT NULL,
  `study_program` varchar(150) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping routines for database 'skillpath_v266'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-13 16:32:45

SET FOREIGN_KEY_CHECKS = 1;
