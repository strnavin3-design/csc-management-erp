-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: csc_erp
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.6

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('asset','liability','equity','income','expense') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtype` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `allow_manual_journal` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `accounts_code_unique` (`code`),
  KEY `accounts_parent_id_foreign` (`parent_id`),
  KEY `accounts_type_subtype_index` (`type`,`subtype`),
  KEY `accounts_branch_id_is_active_index` (`branch_id`,`is_active`),
  CONSTRAINT `accounts_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `accounts_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
INSERT INTO `accounts` VALUES (1,'1010','Cash in Hand','asset','cash',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(2,'1020','Bank Accounts Control','asset','bank',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(3,'1030','CSC & Portal Wallets Control','asset','wallet',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(4,'1100','Customer Receivables','asset','receivable',NULL,NULL,1,0,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(5,'1200','Own Loan Portfolio Receivable','asset','receivable',NULL,NULL,1,0,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(6,'1300','AEPS Settlement Receivable','asset','receivable',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(7,'2010','Customer Advance / Deposits','liability','payable',NULL,NULL,1,0,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(8,'2100','Finance Company Collection Payable','liability','payable',NULL,NULL,1,0,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(9,'2900','Inter-Branch Clearing Account','liability','clearing',NULL,NULL,1,0,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(10,'3010','Owner / Business Capital','equity','capital',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(11,'3020','Retained Earnings','equity','retained_earnings',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:01','2026-12-30 16:50:01'),(12,'4010','CSC Service Fee Income','income','revenue',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(13,'4020','AEPS Commission & Fee Income','income','revenue',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(14,'4030','Loan Interest Income','income','revenue',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(15,'4040','Loan Processing & Late Fee Income','income','revenue',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(16,'4050','Finance Collection Commission','income','revenue',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(17,'4090','Other Operating Income','income','revenue',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(18,'5010','Staff Salaries & Wages','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(19,'5020','Office Rent','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(20,'5030','Electricity, Internet & Utilities','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(21,'5040','Printing, Stationery & Supplies','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(22,'5050','Field Travel & Conveyance','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(23,'5060','Bank Charges & Fees','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(24,'5090','Miscellaneous Expense','expense','operating_expense',NULL,NULL,1,1,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(25,'2101','Payable - Surya FinCorp NBFC','liability','payable',8,NULL,1,0,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(26,'2102','Payable - Janata MicroCredit Ltd','liability','payable',8,NULL,1,0,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(27,'2103','Payable - Gramin Vikas Finance','liability','payable',8,NULL,1,0,1,NULL,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(28,'1021','SBI Current A/C - HO','asset','bank',2,1,1,1,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(29,'1022','HDFC Current A/C - MGL','asset','bank',2,2,1,1,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(30,'1023','PNB Current A/C - JNP','asset','bank',2,3,1,1,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(31,'1031','Digital Seva Wallet - HO','asset','wallet',3,1,1,1,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(32,'1032','PayNearby Wallet - HO','asset','wallet',3,1,1,1,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(33,'1033','Digital Seva Wallet - MGL','asset','wallet',3,2,1,1,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03');
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `aeps_transactions`
--

DROP TABLE IF EXISTS `aeps_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aeps_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `financial_transaction_id` bigint unsigned DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `customer_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadhaar_last4` char(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_type` enum('withdrawal','deposit','balance_inquiry','mini_statement') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rrn_utr` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `customer_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `commission_earned` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('recorded','settled','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'recorded',
  `remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `operator_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aeps_transactions_reference_no_unique` (`reference_no`),
  UNIQUE KEY `aeps_transactions_rrn_utr_unique` (`rrn_utr`),
  KEY `aeps_transactions_customer_id_foreign` (`customer_id`),
  KEY `aeps_transactions_bank_account_id_foreign` (`bank_account_id`),
  KEY `aeps_transactions_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `aeps_transactions_operator_id_foreign` (`operator_id`),
  KEY `aeps_transactions_branch_id_transaction_date_index` (`branch_id`,`transaction_date`),
  KEY `aeps_transactions_transaction_type_status_index` (`transaction_type`,`status`),
  KEY `aeps_transactions_aadhaar_last4_index` (`aadhaar_last4`),
  CONSTRAINT `aeps_transactions_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `aeps_transactions_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `aeps_transactions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `aeps_transactions_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `aeps_transactions_operator_id_foreign` FOREIGN KEY (`operator_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aeps_transactions`
--

LOCK TABLES `aeps_transactions` WRITE;
/*!40000 ALTER TABLE `aeps_transactions` DISABLE KEYS */;
INSERT INTO `aeps_transactions` VALUES (1,'AEPS-20261224-0001',1,1,NULL,20,'2026-12-24','Ramesh Kumar Maurya','9839100001','1234','State Bank of India','withdrawal','RRN630100112233',5000.00,10.00,12.50,'recorded','Manual register entry — no biometric/PIN/OTP stored.',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(2,'AEPS-20261226-0001',1,2,NULL,21,'2026-12-26','Sunita Devi','9839100002','5678','Union Bank of India','withdrawal','RRN630100112234',3000.00,0.00,9.00,'recorded','Manual register entry — no biometric/PIN/OTP stored.',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(3,'AEPS-20261228-0001',1,3,NULL,22,'2026-12-28','Mohammad Irfan','9839100003','9012','Bank of Baroda','deposit','RRN630100112235',4000.00,10.00,8.00,'recorded','Manual register entry — no biometric/PIN/OTP stored.',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(4,'AEPS-20261230-0001',1,4,NULL,23,'2026-12-30','Geeta Pandey','9839100004','3456','Punjab National Bank','withdrawal','RRN630100112236',2000.00,0.00,6.00,'recorded','Manual register entry — no biometric/PIN/OTP stored.',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(5,'AEPS-20261229-0001',2,8,NULL,24,'2026-12-29','Ashok Bind','9839100008','2468','HDFC Bank','withdrawal','RRN630100223344',6000.00,15.00,15.00,'recorded','Manual register entry — no biometric/PIN/OTP stored.',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(6,'AEPS-20261230-0002',3,11,NULL,NULL,'2026-12-30','Meena Kumari','9839100011','6543','Bank of India','balance_inquiry','RRN630100334455',0.00,0.00,0.00,'recorded','Manual register entry — no biometric/PIN/OTP stored.',5,'2026-12-30 16:50:05','2026-12-30 16:50:05');
/*!40000 ALTER TABLE `aeps_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `action` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auditable_type` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auditable_id` bigint unsigned DEFAULT NULL,
  `reference_no` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_branch_id_created_at_index` (`branch_id`,`created_at`),
  KEY `audit_logs_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `audit_logs_action_created_at_index` (`action`,`created_at`),
  KEY `audit_logs_reference_no_index` (`reference_no`),
  CONSTRAINT `audit_logs_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,1,'created','opening_balance','App\\Models\\FinancialTransaction',1,'TXN-20261205-0001','Posted TXN-20261205-0001 (JRN-20261205-0001): Opening cash in hand - Varanasi Head Office — ₹1,80,000.00',NULL,'{\"amount\": \"180000.00\", \"journal_no\": \"JRN-20261205-0001\", \"lines_count\": 2, \"payment_mode\": \"internal\"}','127.0.0.1','Symfony','2026-12-30 16:50:03'),(2,1,1,'created','opening_balance','App\\Models\\FinancialTransaction',2,'TXN-20261205-0002','Posted TXN-20261205-0002 (JRN-20261205-0002): Opening SBI Current A/C balance - HO — ₹3,50,000.00',NULL,'{\"amount\": \"350000.00\", \"journal_no\": \"JRN-20261205-0002\", \"lines_count\": 2, \"payment_mode\": \"internal\"}','127.0.0.1','Symfony','2026-12-30 16:50:03'),(3,1,2,'created','opening_balance','App\\Models\\FinancialTransaction',3,'TXN-20261205-0003','Posted TXN-20261205-0003 (JRN-20261205-0003): Opening cash in hand - Mughalsarai Branch — ₹75,000.00',NULL,'{\"amount\": \"75000.00\", \"journal_no\": \"JRN-20261205-0003\", \"lines_count\": 2, \"payment_mode\": \"internal\"}','127.0.0.1','Symfony','2026-12-30 16:50:03'),(4,1,2,'created','opening_balance','App\\Models\\FinancialTransaction',4,'TXN-20261205-0004','Posted TXN-20261205-0004 (JRN-20261205-0004): Opening HDFC Current A/C balance - MGL — ₹1,50,000.00',NULL,'{\"amount\": \"150000.00\", \"journal_no\": \"JRN-20261205-0004\", \"lines_count\": 2, \"payment_mode\": \"internal\"}','127.0.0.1','Symfony','2026-12-30 16:50:03'),(5,1,3,'created','opening_balance','App\\Models\\FinancialTransaction',5,'TXN-20261205-0005','Posted TXN-20261205-0005 (JRN-20261205-0005): Opening cash in hand - Jaunpur Kendra — ₹45,000.00',NULL,'{\"amount\": \"45000.00\", \"journal_no\": \"JRN-20261205-0005\", \"lines_count\": 2, \"payment_mode\": \"internal\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(6,1,3,'created','opening_balance','App\\Models\\FinancialTransaction',6,'TXN-20261205-0006','Posted TXN-20261205-0006 (JRN-20261205-0006): Opening PNB Current A/C balance - JNP — ₹90,000.00',NULL,'{\"amount\": \"90000.00\", \"journal_no\": \"JRN-20261205-0006\", \"lines_count\": 2, \"payment_mode\": \"internal\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(7,1,1,'created','wallet_topup','App\\Models\\FinancialTransaction',7,'TXN-20261208-0001','Posted TXN-20261208-0001 (JRN-20261208-0001): Wallet top-up to CSC Digital Seva Portal from State Bank of India — ₹45,000.00',NULL,'{\"amount\": \"45000.00\", \"journal_no\": \"JRN-20261208-0001\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(8,1,1,'created','wallet_topup','App\\Models\\FinancialTransaction',8,'TXN-20261208-0002','Posted TXN-20261208-0002 (JRN-20261208-0002): Wallet top-up to Utility Recharge Wallet from State Bank of India — ₹20,000.00',NULL,'{\"amount\": \"20000.00\", \"journal_no\": \"JRN-20261208-0002\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(9,1,2,'created','wallet_topup','App\\Models\\FinancialTransaction',9,'TXN-20261210-0001','Posted TXN-20261210-0001 (JRN-20261210-0001): Wallet top-up to CSC Digital Seva (MGL) from HDFC Bank — ₹25,000.00',NULL,'{\"amount\": \"25000.00\", \"journal_no\": \"JRN-20261210-0001\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(10,5,1,'created','csc_order','App\\Models\\FinancialTransaction',10,'TXN-20261218-0001','Posted TXN-20261218-0001 (JRN-20261218-0001): Service Order ORD-20261218-0001 - New PAN Card Application (Ramesh Kumar Maurya) — ₹200.00',NULL,'{\"amount\": \"200.00\", \"journal_no\": \"JRN-20261218-0001\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(11,5,1,'created','csc_order','App\\Models\\FinancialTransaction',11,'TXN-20261220-0001','Posted TXN-20261220-0001 (JRN-20261220-0001): Service Order ORD-20261220-0001 - Income Certificate (Sunita Devi) — ₹100.00',NULL,'{\"amount\": \"100.00\", \"journal_no\": \"JRN-20261220-0001\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(12,5,1,'created','csc_order','App\\Models\\FinancialTransaction',12,'TXN-20261222-0001','Posted TXN-20261222-0001 (JRN-20261222-0001): Service Order ORD-20261222-0001 - Electricity Bill Payment (Mohammad Irfan) — ₹20.00',NULL,'{\"amount\": \"20.00\", \"journal_no\": \"JRN-20261222-0001\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(13,5,1,'created','csc_order','App\\Models\\FinancialTransaction',13,'TXN-20261225-0001','Posted TXN-20261225-0001 (JRN-20261225-0001): Service Order ORD-20261225-0001 - Caste Certificate (Geeta Pandey) — ₹100.00',NULL,'{\"amount\": \"100.00\", \"journal_no\": \"JRN-20261225-0001\", \"lines_count\": 4, \"payment_mode\": \"mixed\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(14,5,1,'created','csc_order','App\\Models\\FinancialTransaction',14,'TXN-20261227-0001','Posted TXN-20261227-0001 (JRN-20261227-0001): Service Order ORD-20261227-0001 - PAN Card Correction (Sanjay Vishwakarma) — ₹220.00',NULL,'{\"amount\": \"220.00\", \"journal_no\": \"JRN-20261227-0001\", \"lines_count\": 3, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(15,5,1,'created','csc_order','App\\Models\\FinancialTransaction',15,'TXN-20261228-0001','Posted TXN-20261228-0001 (JRN-20261228-0001): Service Order ORD-20261228-0001 - Two-Wheeler Insurance Renewal (Kamlesh Chauhan) — ₹80.00',NULL,'{\"amount\": \"80.00\", \"journal_no\": \"JRN-20261228-0001\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(16,5,1,'created','csc_order','App\\Models\\FinancialTransaction',16,'TXN-20261230-0001','Posted TXN-20261230-0001 (JRN-20261230-0001): Service Order ORD-20261230-0001 - Ayushman Bharat Card Print (Pooja Srivastava) — ₹40.00',NULL,'{\"amount\": \"40.00\", \"journal_no\": \"JRN-20261230-0001\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(17,5,2,'created','csc_order','App\\Models\\FinancialTransaction',17,'TXN-20261226-0001','Posted TXN-20261226-0001 (JRN-20261226-0001): Service Order ORD-20261226-0001 - New PAN Card Application (Ashok Bind) — ₹200.00',NULL,'{\"amount\": \"200.00\", \"journal_no\": \"JRN-20261226-0001\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(18,5,2,'created','csc_order','App\\Models\\FinancialTransaction',18,'TXN-20261229-0001','Posted TXN-20261229-0001 (JRN-20261229-0001): Service Order ORD-20261229-0001 - Domicile Certificate (Rekha Jaiswal) — ₹100.00',NULL,'{\"amount\": \"100.00\", \"journal_no\": \"JRN-20261229-0001\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:04'),(19,5,2,'created','csc_order','App\\Models\\FinancialTransaction',19,'TXN-20261230-0002','Posted TXN-20261230-0002 (JRN-20261230-0002): Service Order ORD-20261230-0002 - Electricity Bill Payment (Santosh Rajbhar) — ₹20.00',NULL,'{\"amount\": \"20.00\", \"journal_no\": \"JRN-20261230-0002\", \"lines_count\": 2, \"payment_mode\": \"credit\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(20,5,1,'created','aeps','App\\Models\\FinancialTransaction',20,'TXN-20261224-0001','Posted TXN-20261224-0001 (JRN-20261224-0001): AEPS Manual withdrawal (RRN630100112233) - Ramesh Kumar Maurya [XXXX-1234] — ₹5,022.50',NULL,'{\"amount\": \"5022.50\", \"journal_no\": \"JRN-20261224-0001\", \"lines_count\": 4, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(21,5,1,'created','aeps','App\\Models\\FinancialTransaction',21,'TXN-20261226-0002','Posted TXN-20261226-0002 (JRN-20261226-0002): AEPS Manual withdrawal (RRN630100112234) - Sunita Devi [XXXX-5678] — ₹3,009.00',NULL,'{\"amount\": \"3009.00\", \"journal_no\": \"JRN-20261226-0002\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(22,5,1,'created','aeps','App\\Models\\FinancialTransaction',22,'TXN-20261228-0002','Posted TXN-20261228-0002 (JRN-20261228-0002): AEPS Manual deposit (RRN630100112235) - Mohammad Irfan [XXXX-9012] — ₹4,018.00',NULL,'{\"amount\": \"4018.00\", \"journal_no\": \"JRN-20261228-0002\", \"lines_count\": 4, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(23,5,1,'created','aeps','App\\Models\\FinancialTransaction',23,'TXN-20261230-0003','Posted TXN-20261230-0003 (JRN-20261230-0003): AEPS Manual withdrawal (RRN630100112236) - Geeta Pandey [XXXX-3456] — ₹2,006.00',NULL,'{\"amount\": \"2006.00\", \"journal_no\": \"JRN-20261230-0003\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(24,5,2,'created','aeps','App\\Models\\FinancialTransaction',24,'TXN-20261229-0002','Posted TXN-20261229-0002 (JRN-20261229-0002): AEPS Manual withdrawal (RRN630100223344) - Ashok Bind [XXXX-2468] — ₹6,030.00',NULL,'{\"amount\": \"6030.00\", \"journal_no\": \"JRN-20261229-0002\", \"lines_count\": 4, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(25,3,1,'created','loan_disbursement','App\\Models\\FinancialTransaction',25,'TXN-20261025-0001','Posted TXN-20261025-0001 (JRN-20261025-0001): Loan Disbursement LN-20261025-0001 to Ramesh Kumar Maurya — ₹30,000.00',NULL,'{\"amount\": \"30000.00\", \"journal_no\": \"JRN-20261025-0001\", \"lines_count\": 3, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(26,6,1,'created','loan_repayment','App\\Models\\FinancialTransaction',26,'TXN-20261125-0001','Posted TXN-20261125-0001 (JRN-20261125-0001): EMI #1 received for LN-20261025-0001 (Ramesh Kumar Maurya) — ₹2,750.39',NULL,'{\"amount\": \"2750.39\", \"journal_no\": \"JRN-20261125-0001\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(27,3,1,'created','loan_disbursement','App\\Models\\FinancialTransaction',27,'TXN-20261120-0001','Posted TXN-20261120-0001 (JRN-20261120-0001): Loan Disbursement LN-20261120-0001 to Mohammad Irfan — ₹24,000.00',NULL,'{\"amount\": \"24000.00\", \"journal_no\": \"JRN-20261120-0001\", \"lines_count\": 3, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:05'),(28,3,2,'created','loan_disbursement','App\\Models\\FinancialTransaction',28,'TXN-20261220-0002','Posted TXN-20261220-0002 (JRN-20261220-0002): Loan Disbursement LN-20261220-0001 to Ashok Bind — ₹20,000.00',NULL,'{\"amount\": \"20000.00\", \"journal_no\": \"JRN-20261220-0002\", \"lines_count\": 3, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(29,7,1,'created','finance_collection','App\\Models\\FinancialTransaction',29,'TXN-20261227-0002','Posted TXN-20261227-0002 (JRN-20261227-0002): Finance Collection FIN-20261227-0001 - Surya FinCorp NBFC (Raju Yadav, SFN-44102) — ₹4,556.25',NULL,'{\"amount\": \"4556.25\", \"journal_no\": \"JRN-20261227-0002\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(30,7,1,'created','finance_collection','App\\Models\\FinancialTransaction',30,'TXN-20261227-0003','Posted TXN-20261227-0003 (JRN-20261227-0003): Finance Collection FIN-20261227-0002 - Surya FinCorp NBFC (Vinod Kumar, SFN-44219) — ₹3,240.00',NULL,'{\"amount\": \"3240.00\", \"journal_no\": \"JRN-20261227-0003\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(31,7,1,'created','finance_collection','App\\Models\\FinancialTransaction',31,'TXN-20261227-0004','Posted TXN-20261227-0004 (JRN-20261227-0004): Finance Collection FIN-20261227-0003 - Janata MicroCredit Ltd (Kiran Devi, JMC-99812) — ₹2,842.00',NULL,'{\"amount\": \"2842.00\", \"journal_no\": \"JRN-20261227-0004\", \"lines_count\": 3, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(32,4,1,'created','finance_remittance','App\\Models\\FinancialTransaction',32,'TXN-20261229-0003','Posted TXN-20261229-0003 (JRN-20261229-0003): Remittance REM-20261229-0001 to Surya FinCorp NBFC — ₹4,000.00',NULL,'{\"amount\": \"4000.00\", \"journal_no\": \"JRN-20261229-0003\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(33,6,1,'created','bank_transaction','App\\Models\\FinancialTransaction',33,'TXN-20261225-0002','Posted TXN-20261225-0002 (JRN-20261225-0002): Cash deposited into SBI Current Account — ₹25,000.00',NULL,'{\"amount\": \"25000.00\", \"journal_no\": \"JRN-20261225-0002\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(34,4,1,'created','income','App\\Models\\FinancialTransaction',34,'TXN-20261227-0005','Posted TXN-20261227-0005 (JRN-20261227-0005): Xerox & Lamination Income: Daily photocopy & lamination charges — ₹1,450.00',NULL,'{\"amount\": \"1450.00\", \"journal_no\": \"JRN-20261227-0005\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(35,4,1,'created','expense','App\\Models\\FinancialTransaction',35,'TXN-20261215-0001','Posted TXN-20261215-0001 (JRN-20261215-0001): Office Rent: Monthly shop rent - Head Office — ₹8,500.00',NULL,'{\"amount\": \"8500.00\", \"journal_no\": \"JRN-20261215-0001\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(36,4,1,'created','expense','App\\Models\\FinancialTransaction',36,'TXN-20261221-0001','Posted TXN-20261221-0001 (JRN-20261221-0001): Electricity Bill: Electricity bill for office — ₹2,400.00',NULL,'{\"amount\": \"2400.00\", \"journal_no\": \"JRN-20261221-0001\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(37,4,1,'created','expense','App\\Models\\FinancialTransaction',37,'TXN-20261223-0001','Posted TXN-20261223-0001 (JRN-20261223-0001): Broadband / Internet: High-speed office fiber internet — ₹999.00',NULL,'{\"amount\": \"999.00\", \"journal_no\": \"JRN-20261223-0001\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(38,4,1,'created','expense','App\\Models\\FinancialTransaction',38,'TXN-20261228-0003','Posted TXN-20261228-0003 (JRN-20261228-0003): Printer Toner & Paper: A4 reams and laser toner refill — ₹1,250.00',NULL,'{\"amount\": \"1250.00\", \"journal_no\": \"JRN-20261228-0003\", \"lines_count\": 2, \"payment_mode\": \"cash\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(39,4,2,'created','expense','App\\Models\\FinancialTransaction',39,'TXN-20261216-0001','Posted TXN-20261216-0001 (JRN-20261216-0001): Office Rent: Monthly rent - Mughalsarai Branch — ₹6,000.00',NULL,'{\"amount\": \"6000.00\", \"journal_no\": \"JRN-20261216-0001\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(40,4,1,'created','salary_payment','App\\Models\\FinancialTransaction',40,'TXN-20261220-0003','Posted TXN-20261220-0003 (JRN-20261220-0003): Salary paid to Priya Singh for 2026-11 — ₹16,500.00',NULL,'{\"amount\": \"16500.00\", \"journal_no\": \"JRN-20261220-0003\", \"lines_count\": 2, \"payment_mode\": \"bank\"}','127.0.0.1','Symfony','2026-12-30 16:50:06'),(41,5,1,'login','auth','App\\Models\\User',5,NULL,'User Priya Singh (operator@cscerp.local) logged in.',NULL,NULL,'127.0.0.1','','2026-12-30 17:09:35'),(42,5,1,'logout','auth','App\\Models\\User',5,NULL,'User Priya Singh (operator@cscerp.local) logged out.',NULL,NULL,'127.0.0.1','','2026-12-30 17:11:06'),(43,7,1,'login','auth','App\\Models\\User',7,NULL,'User Manoj Yadav (field@cscerp.local) logged in.',NULL,NULL,'127.0.0.1','','2026-12-30 17:11:16'),(44,7,1,'logout','auth','App\\Models\\User',7,NULL,'User Manoj Yadav (field@cscerp.local) logged out.',NULL,NULL,'127.0.0.1','','2026-12-30 17:11:48'),(45,6,1,'login','auth','App\\Models\\User',6,NULL,'User Deepak Gupta (cashier@cscerp.local) logged in.',NULL,NULL,'127.0.0.1','','2026-12-30 17:12:10'),(46,6,1,'exported','receipts','App\\Models\\Receipt',2,'RCP-20261220-0001','Downloaded PDF receipt RCP-20261220-0001',NULL,NULL,'127.0.0.1','','2026-12-30 17:12:36'),(47,6,1,'exported','receipts','App\\Models\\Receipt',2,'RCP-20261220-0001','Downloaded PDF receipt RCP-20261220-0001',NULL,NULL,'127.0.0.1','','2026-12-30 17:12:52'),(48,6,1,'logout','auth','App\\Models\\User',6,NULL,'User Deepak Gupta (cashier@cscerp.local) logged out.',NULL,NULL,'127.0.0.1','','2026-12-30 17:13:33');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `backups`
--

DROP TABLE IF EXISTS `backups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `backups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disk` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local',
  `path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_bytes` bigint unsigned NOT NULL DEFAULT '0',
  `sha256` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mysql',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `backups_filename_unique` (`filename`),
  KEY `backups_created_by_foreign` (`created_by`),
  CONSTRAINT `backups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backups`
--

LOCK TABLES `backups` WRITE;
/*!40000 ALTER TABLE `backups` DISABLE KEYS */;
/*!40000 ALTER TABLE `backups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank_accounts`
--

DROP TABLE IF EXISTS `bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `account_id` bigint unsigned NOT NULL,
  `bank_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_holder` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ifsc_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_type` enum('current','savings','od','settlement') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'current',
  `opening_balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bank_accounts_bank_name_account_number_unique` (`bank_name`,`account_number`),
  KEY `bank_accounts_account_id_foreign` (`account_id`),
  KEY `bank_accounts_branch_id_is_active_index` (`branch_id`,`is_active`),
  CONSTRAINT `bank_accounts_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bank_accounts_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_accounts`
--

LOCK TABLES `bank_accounts` WRITE;
/*!40000 ALTER TABLE `bank_accounts` DISABLE KEYS */;
INSERT INTO `bank_accounts` VALUES (1,1,28,'State Bank of India','Bharat Seva CSC HO','389100450128','SBIN0001234','Varanasi Main','current',350000.00,1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,2,29,'HDFC Bank','Bharat Seva CSC MGL','50200078912345','HDFC0002345','Mughalsarai','current',150000.00,1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,3,30,'Punjab National Bank','Bharat Seva CSC JNP','412000991234','PUNB0041200','Jaunpur Civil Lines','current',90000.00,1,'2026-12-30 16:50:03','2026-12-30 16:50:03');
/*!40000 ALTER TABLE `bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank_transactions`
--

DROP TABLE IF EXISTS `bank_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `bank_account_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `transaction_date` date NOT NULL,
  `type` enum('deposit','withdrawal','transfer_in','transfer_out','charge','interest','adjustment') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `utr_cheque_no` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `counterparty` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reconciled_at` timestamp NULL DEFAULT NULL,
  `reconciled_by` bigint unsigned DEFAULT NULL,
  `status` enum('posted','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bank_transactions_reference_no_unique` (`reference_no`),
  KEY `bank_transactions_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `bank_transactions_reconciled_by_foreign` (`reconciled_by`),
  KEY `bank_transactions_created_by_foreign` (`created_by`),
  KEY `bank_transactions_bank_account_id_transaction_date_index` (`bank_account_id`,`transaction_date`),
  KEY `bank_transactions_branch_id_transaction_date_index` (`branch_id`,`transaction_date`),
  CONSTRAINT `bank_transactions_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bank_transactions_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bank_transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bank_transactions_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bank_transactions_reconciled_by_foreign` FOREIGN KEY (`reconciled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_transactions`
--

LOCK TABLES `bank_transactions` WRITE;
/*!40000 ALTER TABLE `bank_transactions` DISABLE KEYS */;
INSERT INTO `bank_transactions` VALUES (1,'BNK-20261225-0001',1,1,33,'2026-12-25','deposit',25000.00,'CDMSBI00912','Counter Cash Vault','Cash deposited into SBI Current Account','2026-12-26 16:50:06',4,'posted',6,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `bank_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_user`
--

DROP TABLE IF EXISTS `branch_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_user` (
  `branch_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`branch_id`,`user_id`),
  KEY `branch_user_user_id_foreign` (`user_id`),
  CONSTRAINT `branch_user_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `branch_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_user`
--

LOCK TABLES `branch_user` WRITE;
/*!40000 ALTER TABLE `branch_user` DISABLE KEYS */;
INSERT INTO `branch_user` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(2,8),(2,9),(3,10);
/*!40000 ALTER TABLE `branch_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `csc_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gstin` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_head_office` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branches_code_unique` (`code`),
  UNIQUE KEY `branches_csc_id_unique` (`csc_id`),
  KEY `branches_is_active_is_head_office_index` (`is_active`,`is_head_office`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,'HO-VNS','Varanasi Head Office','CSC-UP-VNS-001','9876543210','ho@bharatsevacsc.in','Station Road, Main Market','Varanasi','Uttar Pradesh','221001','09AABCB1234F1Z5',1,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,'BR-MGL','Mughalsarai Branch','CSC-UP-MGL-002','9876543211','mgl@bharatsevacsc.in','GT Road, Near Bus Stand','Chandauli','Uttar Pradesh','232101',NULL,0,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,'BR-JNP','Jaunpur Kendra','CSC-UP-JNP-003','9876543212','jnp@bharatsevacsc.in','Civil Lines Chowk','Jaunpur','Uttar Pradesh','222001',NULL,0,1,'2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('csc-erp-cache-csc_settings_all','a:13:{s:12:\"company_name\";s:30:\"Bharat Seva CSC Kendra Network\";s:15:\"company_tagline\";s:50:\"Trusted Digital Seva, Banking & Financial Services\";s:13:\"company_phone\";s:15:\"+91 98765 43210\";s:13:\"company_email\";s:21:\"info@bharatsevacsc.in\";s:15:\"company_address\";s:59:\"Station Road, Main Market, Varanasi, Uttar Pradesh - 221001\";s:13:\"company_gstin\";s:15:\"09AABCB1234F1Z5\";s:14:\"csc_network_id\";s:16:\"CSC-UP-VNS-HQ001\";s:15:\"currency_symbol\";s:3:\"₹\";s:17:\"fiscal_year_start\";s:5:\"04-01\";s:26:\"expense_approval_threshold\";s:8:\"10000.00\";s:20:\"low_wallet_threshold\";s:7:\"2000.00\";s:14:\"receipt_footer\";s:101:\"Thank you for visiting! Keep this receipt for future reference. AEPS records are manual entries only.\";s:11:\"aeps_notice\";s:105:\"Manual Record Keeping Only — Not live banking execution. Never store Aadhaar biometrics, PINs, or OTPs.\";}',1798631377),('csc-erp-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:50:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"branches.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:15:\"branches.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:10:\"users.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"users.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:14:\"customers.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:16:\"customers.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;i:4;i:7;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:16:\"customers.ledger\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:9:\"cash.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:11:\"cash.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:19:\"cash.closing.submit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:20:\"cash.closing.approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:9:\"aeps.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:11:\"aeps.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:11:\"aeps.settle\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:10:\"loans.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;i:5;i:7;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:12:\"loans.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:13:\"loans.approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:13:\"loans.collect\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;i:4;i:7;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:12:\"finance.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;i:5;i:7;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:14:\"finance.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;i:5;i:7;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:12:\"banking.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:14:\"banking.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:17:\"banking.reconcile\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:13:\"services.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:15:\"services.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:11:\"orders.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:13:\"orders.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:13:\"orders.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:19:\"income_expense.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:21:\"income_expense.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:22:\"income_expense.approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:15:\"accounting.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:18:\"accounting.journal\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:18:\"accounting.reverse\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:12:\"wallets.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:14:\"wallets.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:10:\"staff.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:12:\"staff.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:17:\"attendance.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:14:\"payroll.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:10:\"tasks.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:12:\"tasks.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:16:\"tasks.update_own\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:13:\"receipts.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:14:\"receipts.print\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:12:\"reports.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:6;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:14:\"reports.export\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:10:\"audit.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:14:\"backups.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:15:\"settings.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:7:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"super_admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:14:\"branch_manager\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:10:\"accountant\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:8:\"operator\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:7:\"cashier\";s:1:\"c\";s:3:\"web\";}i:6;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:11:\"field_staff\";s:1:\"c\";s:3:\"web\";}}}',1798717176);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cash_closing_denominations`
--

DROP TABLE IF EXISTS `cash_closing_denominations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash_closing_denominations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cash_closing_id` bigint unsigned NOT NULL,
  `denomination` int unsigned NOT NULL,
  `count` int unsigned NOT NULL DEFAULT '0',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cash_closing_denominations_cash_closing_id_denomination_unique` (`cash_closing_id`,`denomination`),
  CONSTRAINT `cash_closing_denominations_cash_closing_id_foreign` FOREIGN KEY (`cash_closing_id`) REFERENCES `cash_closings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash_closing_denominations`
--

LOCK TABLES `cash_closing_denominations` WRITE;
/*!40000 ALTER TABLE `cash_closing_denominations` DISABLE KEYS */;
INSERT INTO `cash_closing_denominations` VALUES (1,1,500,325,162500.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(2,1,200,0,0.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(3,1,100,1,100.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(4,1,50,1,50.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(5,1,20,0,0.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(6,1,10,0,0.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(7,1,5,1,5.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(8,1,2,1,2.00,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(9,1,1,1,1.00,'2026-12-30 16:50:07','2026-12-30 16:50:07');
/*!40000 ALTER TABLE `cash_closing_denominations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cash_closings`
--

DROP TABLE IF EXISTS `cash_closings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash_closings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `closing_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `closing_date` date NOT NULL,
  `opening_balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_inflow` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_outflow` decimal(15,2) NOT NULL DEFAULT '0.00',
  `expected_closing` decimal(15,2) NOT NULL DEFAULT '0.00',
  `physical_counted` decimal(15,2) NOT NULL DEFAULT '0.00',
  `variance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('draft','submitted','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `manager_notes` text COLLATE utf8mb4_unicode_ci,
  `submitted_by` bigint unsigned NOT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cash_closings_branch_id_closing_date_unique` (`branch_id`,`closing_date`),
  UNIQUE KEY `cash_closings_closing_no_unique` (`closing_no`),
  KEY `cash_closings_submitted_by_foreign` (`submitted_by`),
  KEY `cash_closings_approved_by_foreign` (`approved_by`),
  KEY `cash_closings_status_closing_date_index` (`status`,`closing_date`),
  CONSTRAINT `cash_closings_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cash_closings_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cash_closings_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash_closings`
--

LOCK TABLES `cash_closings` WRITE;
/*!40000 ALTER TABLE `cash_closings` DISABLE KEYS */;
INSERT INTO `cash_closings` VALUES (1,'CLS-20261229-0001',1,'2026-12-29',162658.64,0.00,0.00,162658.64,162658.64,0.00,'approved','Tallied accurately with physical cash box.','Verified and approved.',6,'2026-12-29 19:30:00',3,'2026-12-29 20:00:00','2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `cash_closings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cash_transfers`
--

DROP TABLE IF EXISTS `cash_transfers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash_transfers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transfer_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_branch_id` bigint unsigned NOT NULL,
  `to_branch_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `transfer_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `handed_over_to` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('posted','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cash_transfers_transfer_no_unique` (`transfer_no`),
  KEY `cash_transfers_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `cash_transfers_created_by_foreign` (`created_by`),
  KEY `cash_transfers_from_branch_id_transfer_date_index` (`from_branch_id`,`transfer_date`),
  KEY `cash_transfers_to_branch_id_transfer_date_index` (`to_branch_id`,`transfer_date`),
  CONSTRAINT `cash_transfers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cash_transfers_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cash_transfers_from_branch_id_foreign` FOREIGN KEY (`from_branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cash_transfers_to_branch_id_foreign` FOREIGN KEY (`to_branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash_transfers`
--

LOCK TABLES `cash_transfers` WRITE;
/*!40000 ALTER TABLE `cash_transfers` DISABLE KEYS */;
/*!40000 ALTER TABLE `cash_transfers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_documents`
--

DROP TABLE IF EXISTS `customer_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `document_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned NOT NULL DEFAULT '0',
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_documents_uploaded_by_foreign` (`uploaded_by`),
  KEY `customer_documents_customer_id_index` (`customer_id`),
  CONSTRAINT `customer_documents_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `customer_documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_documents`
--

LOCK TABLES `customer_documents` WRITE;
/*!40000 ALTER TABLE `customer_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_ledger_entries`
--

DROP TABLE IF EXISTS `customer_ledger_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_ledger_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `entry_date` date NOT NULL,
  `reference_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entry_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `credit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `running_balance` decimal(15,2) NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_ledger_entries_created_by_foreign` (`created_by`),
  KEY `customer_ledger_entries_customer_id_entry_date_id_index` (`customer_id`,`entry_date`,`id`),
  KEY `customer_ledger_entries_branch_id_entry_date_index` (`branch_id`,`entry_date`),
  KEY `customer_ledger_entries_financial_transaction_id_index` (`financial_transaction_id`),
  CONSTRAINT `customer_ledger_entries_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `customer_ledger_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `customer_ledger_entries_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `customer_ledger_entries_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_ledger_entries`
--

LOCK TABLES `customer_ledger_entries` WRITE;
/*!40000 ALTER TABLE `customer_ledger_entries` DISABLE KEYS */;
INSERT INTO `customer_ledger_entries` VALUES (1,1,1,10,'2026-12-18','TXN-20261218-0001','service_order','ORD-20261218-0001: New PAN Card Application',200.00,200.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(2,2,1,11,'2026-12-20','TXN-20261220-0001','service_order','ORD-20261220-0001: Income Certificate',100.00,100.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(3,3,1,12,'2026-12-22','TXN-20261222-0001','service_order','ORD-20261222-0001: Electricity Bill Payment',20.00,20.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(4,4,1,13,'2026-12-25','TXN-20261225-0001','service_order','ORD-20261225-0001: Caste Certificate',100.00,50.00,50.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(5,5,1,14,'2026-12-27','TXN-20261227-0001','service_order','ORD-20261227-0001: PAN Card Correction',220.00,220.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,6,1,15,'2026-12-28','TXN-20261228-0001','service_order','ORD-20261228-0001: Two-Wheeler Insurance Renewal',80.00,80.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,7,1,16,'2026-12-30','TXN-20261230-0001','service_order','ORD-20261230-0001: Ayushman Bharat Card Print',40.00,40.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,8,2,17,'2026-12-26','TXN-20261226-0001','service_order','ORD-20261226-0001: New PAN Card Application',200.00,200.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,9,2,18,'2026-12-29','TXN-20261229-0001','service_order','ORD-20261229-0001: Domicile Certificate',100.00,100.00,0.00,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,10,2,19,'2026-12-30','TXN-20261230-0002','service_order','ORD-20261230-0002: Electricity Bill Payment',20.00,0.00,20.00,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(11,1,1,25,'2026-10-25','TXN-20261025-0001','loan_disbursement','Loan disbursed LN-20261025-0001',30000.00,0.00,30000.00,3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(12,1,1,26,'2026-11-25','TXN-20261125-0001','loan_repayment','EMI #1 principal (LN-20261025-0001)',0.00,2300.39,-2300.39,6,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(13,3,1,27,'2026-11-20','TXN-20261120-0001','loan_disbursement','Loan disbursed LN-20261120-0001',24000.00,0.00,24000.00,3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(14,8,2,28,'2026-12-20','TXN-20261220-0002','loan_disbursement','Loan disbursed LN-20261220-0001',20000.00,0.00,20000.00,3,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `customer_ledger_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guardian_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `village_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadhaar_last4` char(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_masked` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kyc_status` enum('pending','verified','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_customer_code_unique` (`customer_code`),
  KEY `customers_created_by_foreign` (`created_by`),
  KEY `customers_branch_id_is_active_index` (`branch_id`,`is_active`),
  KEY `customers_phone_index` (`phone`),
  KEY `customers_full_name_index` (`full_name`),
  CONSTRAINT `customers_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `customers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'CUST-2026-0001',1,'Ramesh Kumar Maurya','Shiv Prasad Maurya','9839100001',NULL,NULL,NULL,NULL,NULL,'Lanka','Varanasi','Uttar Pradesh','221005','1234','ABXXX1234K','Shopkeeper','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(2,'CUST-2026-0002',1,'Sunita Devi','Ram Lakhan','9839100002',NULL,NULL,NULL,NULL,NULL,'Sigra','Varanasi','Uttar Pradesh','221005','5678','BXXXX5678L','Farmer','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(3,'CUST-2026-0003',1,'Mohammad Irfan','Abdul Kalam','9839100003',NULL,NULL,NULL,NULL,NULL,'Madanpura','Varanasi','Uttar Pradesh','221005','9012','CDXXX9012M','Salaried','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(4,'CUST-2026-0004',1,'Geeta Pandey','Dinesh Pandey','9839100004',NULL,NULL,NULL,NULL,NULL,'Bhelupur','Varanasi','Uttar Pradesh','221005','3456',NULL,'Homemaker','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(5,'CUST-2026-0005',1,'Sanjay Vishwakarma','Harish Vishwakarma','9839100005',NULL,NULL,NULL,NULL,NULL,'Sarnath','Varanasi','Uttar Pradesh','221005','7890','EFXXX7890N','Driver','pending',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,'CUST-2026-0006',1,'Kamlesh Chauhan','Bhola Chauhan','9839100006',NULL,NULL,NULL,NULL,NULL,'Ramnagar','Varanasi','Uttar Pradesh','221005','4321',NULL,'Tailor','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,'CUST-2026-0007',1,'Pooja Srivastava','Alok Srivastava','9839100007',NULL,NULL,NULL,NULL,NULL,'Mahmoorganj','Varanasi','Uttar Pradesh','221005','8765','GHXXX8765P','Shopkeeper','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,'CUST-2026-0008',2,'Ashok Bind','Mangal Bind','9839100008',NULL,NULL,NULL,NULL,NULL,'Mughalsarai','Chandauli','Uttar Pradesh','232101','2468',NULL,'Farmer','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,'CUST-2026-0009',2,'Rekha Jaiswal','Prem Jaiswal','9839100009',NULL,NULL,NULL,NULL,NULL,'Chandauli','Chandauli','Uttar Pradesh','232101','1357','JKXXX1357Q','Salaried','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,'CUST-2026-0010',2,'Santosh Rajbhar','Nandlal Rajbhar','9839100010',NULL,NULL,NULL,NULL,NULL,'Ali Nagar','Chandauli','Uttar Pradesh','232101','9753',NULL,'Homemaker','pending',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(11,'CUST-2026-0011',3,'Meena Kumari','Raju Prasad','9839100011',NULL,NULL,NULL,NULL,NULL,'Civil Lines','Jaunpur','Uttar Pradesh','222001','6543',NULL,'Driver','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(12,'CUST-2026-0012',3,'Dharmendra Singh','Vijay Singh','9839100012',NULL,NULL,NULL,NULL,NULL,'Line Bazar','Jaunpur','Uttar Pradesh','222001','3141','NOXXX3141R','Tailor','verified',1,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_collections`
--

DROP TABLE IF EXISTS `finance_collections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `finance_collections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `collection_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `finance_company_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `entry_kind` enum('collection','remittance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'collection',
  `collection_date` date NOT NULL,
  `borrower_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `borrower_phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loan_account_no` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `commission_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_mode` enum('cash','bank') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `reference_utr` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('posted','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `finance_collections_collection_no_unique` (`collection_no`),
  KEY `finance_collections_customer_id_foreign` (`customer_id`),
  KEY `finance_collections_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `finance_collections_bank_account_id_foreign` (`bank_account_id`),
  KEY `finance_collections_created_by_foreign` (`created_by`),
  KEY `fc_company_kind_date_idx` (`finance_company_id`,`entry_kind`,`collection_date`),
  KEY `finance_collections_branch_id_collection_date_index` (`branch_id`,`collection_date`),
  CONSTRAINT `finance_collections_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `finance_collections_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `finance_collections_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `finance_collections_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `finance_collections_finance_company_id_foreign` FOREIGN KEY (`finance_company_id`) REFERENCES `finance_companies` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `finance_collections_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_collections`
--

LOCK TABLES `finance_collections` WRITE;
/*!40000 ALTER TABLE `finance_collections` DISABLE KEYS */;
INSERT INTO `finance_collections` VALUES (1,'FIN-20261227-0001',1,1,NULL,29,NULL,'collection','2026-12-27','Raju Yadav',NULL,'SFN-44102',4500.00,56.25,'cash',NULL,NULL,'posted',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(2,'FIN-20261227-0002',1,1,NULL,30,NULL,'collection','2026-12-27','Vinod Kumar',NULL,'SFN-44219',3200.00,40.00,'cash',NULL,NULL,'posted',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(3,'FIN-20261227-0003',1,2,NULL,31,NULL,'collection','2026-12-27','Kiran Devi',NULL,'JMC-99812',2800.00,42.00,'cash',NULL,NULL,'posted',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(4,'REM-20261229-0001',1,1,NULL,32,1,'remittance','2026-12-29',NULL,NULL,NULL,4000.00,0.00,'bank','NEFT261229004512',NULL,'posted',4,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `finance_collections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_companies`
--

DROP TABLE IF EXISTS `finance_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `finance_companies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commission_percent` decimal(6,2) NOT NULL DEFAULT '1.00',
  `payable_account_id` bigint unsigned NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `finance_companies_code_unique` (`code`),
  KEY `finance_companies_payable_account_id_foreign` (`payable_account_id`),
  CONSTRAINT `finance_companies_payable_account_id_foreign` FOREIGN KEY (`payable_account_id`) REFERENCES `accounts` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_companies`
--

LOCK TABLES `finance_companies` WRITE;
/*!40000 ALTER TABLE `finance_companies` DISABLE KEYS */;
INSERT INTO `finance_companies` VALUES (1,'FC-01','Surya FinCorp NBFC','Mahesh Verma','9820011223','collections@suryafincorp.example',1.25,25,NULL,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,'FC-02','Janata MicroCredit Ltd','Kavita Sharma','9820044556','ops@janatamicro.example',1.50,26,NULL,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,'FC-03','Gramin Vikas Finance','Rakesh Yadav','9820077889','desk@graminvikas.example',1.00,27,NULL,1,'2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `finance_companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `financial_transactions`
--

DROP TABLE IF EXISTS `financial_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `financial_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `transaction_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_mode` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_type` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` bigint unsigned DEFAULT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('posted','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `reversal_of_id` bigint unsigned DEFAULT NULL,
  `reversal_reason` text COLLATE utf8mb4_unicode_ci,
  `reversed_at` timestamp NULL DEFAULT NULL,
  `reversed_by` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `financial_transactions_reference_no_unique` (`reference_no`),
  UNIQUE KEY `financial_transactions_reversal_of_id_unique` (`reversal_of_id`),
  KEY `financial_transactions_reversed_by_foreign` (`reversed_by`),
  KEY `financial_transactions_created_by_foreign` (`created_by`),
  KEY `financial_transactions_branch_id_transaction_date_index` (`branch_id`,`transaction_date`),
  KEY `financial_transactions_transaction_type_status_index` (`transaction_type`,`status`),
  KEY `financial_transactions_source_type_source_id_index` (`source_type`,`source_id`),
  CONSTRAINT `financial_transactions_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `financial_transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `financial_transactions_reversal_of_id_foreign` FOREIGN KEY (`reversal_of_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `financial_transactions_reversed_by_foreign` FOREIGN KEY (`reversed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_transactions`
--

LOCK TABLES `financial_transactions` WRITE;
/*!40000 ALTER TABLE `financial_transactions` DISABLE KEYS */;
INSERT INTO `financial_transactions` VALUES (1,'TXN-20261205-0001',1,'opening_balance','2026-12-05',180000.00,'internal',NULL,NULL,'Opening cash in hand - Varanasi Head Office','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,'TXN-20261205-0002',1,'opening_balance','2026-12-05',350000.00,'internal',NULL,NULL,'Opening SBI Current A/C balance - HO','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,'TXN-20261205-0003',2,'opening_balance','2026-12-05',75000.00,'internal',NULL,NULL,'Opening cash in hand - Mughalsarai Branch','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(4,'TXN-20261205-0004',2,'opening_balance','2026-12-05',150000.00,'internal',NULL,NULL,'Opening HDFC Current A/C balance - MGL','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(5,'TXN-20261205-0005',3,'opening_balance','2026-12-05',45000.00,'internal',NULL,NULL,'Opening cash in hand - Jaunpur Kendra','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,'TXN-20261205-0006',3,'opening_balance','2026-12-05',90000.00,'internal',NULL,NULL,'Opening PNB Current A/C balance - JNP','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,'TXN-20261208-0001',1,'wallet_topup','2026-12-08',45000.00,'bank',NULL,NULL,'Wallet top-up to CSC Digital Seva Portal from State Bank of India','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,'TXN-20261208-0002',1,'wallet_topup','2026-12-08',20000.00,'bank',NULL,NULL,'Wallet top-up to Utility Recharge Wallet from State Bank of India','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,'TXN-20261210-0001',2,'wallet_topup','2026-12-10',25000.00,'bank',NULL,NULL,'Wallet top-up to CSC Digital Seva (MGL) from HDFC Bank','posted',NULL,NULL,NULL,NULL,1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,'TXN-20261218-0001',1,'csc_order','2026-12-18',200.00,'cash',NULL,NULL,'Service Order ORD-20261218-0001 - New PAN Card Application (Ramesh Kumar Maurya)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(11,'TXN-20261220-0001',1,'csc_order','2026-12-20',100.00,'cash',NULL,NULL,'Service Order ORD-20261220-0001 - Income Certificate (Sunita Devi)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(12,'TXN-20261222-0001',1,'csc_order','2026-12-22',20.00,'cash',NULL,NULL,'Service Order ORD-20261222-0001 - Electricity Bill Payment (Mohammad Irfan)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(13,'TXN-20261225-0001',1,'csc_order','2026-12-25',100.00,'mixed',NULL,NULL,'Service Order ORD-20261225-0001 - Caste Certificate (Geeta Pandey)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(14,'TXN-20261227-0001',1,'csc_order','2026-12-27',220.00,'bank',NULL,NULL,'Service Order ORD-20261227-0001 - PAN Card Correction (Sanjay Vishwakarma)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(15,'TXN-20261228-0001',1,'csc_order','2026-12-28',80.00,'cash',NULL,NULL,'Service Order ORD-20261228-0001 - Two-Wheeler Insurance Renewal (Kamlesh Chauhan)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(16,'TXN-20261230-0001',1,'csc_order','2026-12-30',40.00,'cash',NULL,NULL,'Service Order ORD-20261230-0001 - Ayushman Bharat Card Print (Pooja Srivastava)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(17,'TXN-20261226-0001',2,'csc_order','2026-12-26',200.00,'cash',NULL,NULL,'Service Order ORD-20261226-0001 - New PAN Card Application (Ashok Bind)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(18,'TXN-20261229-0001',2,'csc_order','2026-12-29',100.00,'cash',NULL,NULL,'Service Order ORD-20261229-0001 - Domicile Certificate (Rekha Jaiswal)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(19,'TXN-20261230-0002',2,'csc_order','2026-12-30',20.00,'credit',NULL,NULL,'Service Order ORD-20261230-0002 - Electricity Bill Payment (Santosh Rajbhar)','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(20,'TXN-20261224-0001',1,'aeps','2026-12-24',5022.50,'cash',NULL,NULL,'AEPS Manual withdrawal (RRN630100112233) - Ramesh Kumar Maurya [XXXX-1234]','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(21,'TXN-20261226-0002',1,'aeps','2026-12-26',3009.00,'cash',NULL,NULL,'AEPS Manual withdrawal (RRN630100112234) - Sunita Devi [XXXX-5678]','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(22,'TXN-20261228-0002',1,'aeps','2026-12-28',4018.00,'cash',NULL,NULL,'AEPS Manual deposit (RRN630100112235) - Mohammad Irfan [XXXX-9012]','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(23,'TXN-20261230-0003',1,'aeps','2026-12-30',2006.00,'cash',NULL,NULL,'AEPS Manual withdrawal (RRN630100112236) - Geeta Pandey [XXXX-3456]','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(24,'TXN-20261229-0002',2,'aeps','2026-12-29',6030.00,'cash',NULL,NULL,'AEPS Manual withdrawal (RRN630100223344) - Ashok Bind [XXXX-2468]','posted',NULL,NULL,NULL,NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(25,'TXN-20261025-0001',1,'loan_disbursement','2026-10-25',30000.00,'bank',NULL,NULL,'Loan Disbursement LN-20261025-0001 to Ramesh Kumar Maurya','posted',NULL,NULL,NULL,NULL,3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(26,'TXN-20261125-0001',1,'loan_repayment','2026-11-25',2750.39,'cash',NULL,NULL,'EMI #1 received for LN-20261025-0001 (Ramesh Kumar Maurya)','posted',NULL,NULL,NULL,NULL,6,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(27,'TXN-20261120-0001',1,'loan_disbursement','2026-11-20',24000.00,'bank',NULL,NULL,'Loan Disbursement LN-20261120-0001 to Mohammad Irfan','posted',NULL,NULL,NULL,NULL,3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(28,'TXN-20261220-0002',2,'loan_disbursement','2026-12-20',20000.00,'bank',NULL,NULL,'Loan Disbursement LN-20261220-0001 to Ashok Bind','posted',NULL,NULL,NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(29,'TXN-20261227-0002',1,'finance_collection','2026-12-27',4556.25,'cash',NULL,NULL,'Finance Collection FIN-20261227-0001 - Surya FinCorp NBFC (Raju Yadav, SFN-44102)','posted',NULL,NULL,NULL,NULL,7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(30,'TXN-20261227-0003',1,'finance_collection','2026-12-27',3240.00,'cash',NULL,NULL,'Finance Collection FIN-20261227-0002 - Surya FinCorp NBFC (Vinod Kumar, SFN-44219)','posted',NULL,NULL,NULL,NULL,7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(31,'TXN-20261227-0004',1,'finance_collection','2026-12-27',2842.00,'cash',NULL,NULL,'Finance Collection FIN-20261227-0003 - Janata MicroCredit Ltd (Kiran Devi, JMC-99812)','posted',NULL,NULL,NULL,NULL,7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(32,'TXN-20261229-0003',1,'finance_remittance','2026-12-29',4000.00,'bank',NULL,NULL,'Remittance REM-20261229-0001 to Surya FinCorp NBFC','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(33,'TXN-20261225-0002',1,'bank_transaction','2026-12-25',25000.00,'cash',NULL,NULL,'Cash deposited into SBI Current Account','posted',NULL,NULL,NULL,NULL,6,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(34,'TXN-20261227-0005',1,'income','2026-12-27',1450.00,'cash',NULL,NULL,'Xerox & Lamination Income: Daily photocopy & lamination charges','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(35,'TXN-20261215-0001',1,'expense','2026-12-15',8500.00,'bank',NULL,NULL,'Office Rent: Monthly shop rent - Head Office','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(36,'TXN-20261221-0001',1,'expense','2026-12-21',2400.00,'cash',NULL,NULL,'Electricity Bill: Electricity bill for office','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(37,'TXN-20261223-0001',1,'expense','2026-12-23',999.00,'bank',NULL,NULL,'Broadband / Internet: High-speed office fiber internet','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(38,'TXN-20261228-0003',1,'expense','2026-12-28',1250.00,'cash',NULL,NULL,'Printer Toner & Paper: A4 reams and laser toner refill','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(39,'TXN-20261216-0001',2,'expense','2026-12-16',6000.00,'bank',NULL,NULL,'Office Rent: Monthly rent - Mughalsarai Branch','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(40,'TXN-20261220-0003',1,'salary_payment','2026-12-20',16500.00,'bank',NULL,NULL,'Salary paid to Priya Singh for 2026-11','posted',NULL,NULL,NULL,NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `financial_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `income_expense_categories`
--

DROP TABLE IF EXISTS `income_expense_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `income_expense_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('income','expense') COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_id` bigint unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `income_expense_categories_name_type_unique` (`name`,`type`),
  KEY `income_expense_categories_account_id_foreign` (`account_id`),
  CONSTRAINT `income_expense_categories_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `income_expense_categories`
--

LOCK TABLES `income_expense_categories` WRITE;
/*!40000 ALTER TABLE `income_expense_categories` DISABLE KEYS */;
INSERT INTO `income_expense_categories` VALUES (1,'Xerox & Lamination Income','income',17,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,'Form Filling & Typing','income',12,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,'Portal Incentive / Bonus','income',17,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(4,'Office Rent','expense',19,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(5,'Electricity Bill','expense',20,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(6,'Broadband / Internet','expense',20,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(7,'Printer Toner & Paper','expense',21,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(8,'Field Staff Travel','expense',22,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(9,'Bank Charges','expense',23,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(10,'Tea, Refreshments & Misc','expense',24,1,'2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `income_expense_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `income_expense_entries`
--

DROP TABLE IF EXISTS `income_expense_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `income_expense_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `entry_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned DEFAULT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `wallet_id` bigint unsigned DEFAULT NULL,
  `type` enum('income','expense') COLLATE utf8mb4_unicode_ci NOT NULL,
  `entry_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_mode` enum('cash','bank','wallet') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `party_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bill_reference` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending_approval','posted','rejected','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `income_expense_entries_entry_no_unique` (`entry_no`),
  KEY `income_expense_entries_category_id_foreign` (`category_id`),
  KEY `income_expense_entries_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `income_expense_entries_bank_account_id_foreign` (`bank_account_id`),
  KEY `income_expense_entries_wallet_id_foreign` (`wallet_id`),
  KEY `income_expense_entries_approved_by_foreign` (`approved_by`),
  KEY `income_expense_entries_created_by_foreign` (`created_by`),
  KEY `income_expense_entries_branch_id_type_entry_date_index` (`branch_id`,`type`,`entry_date`),
  KEY `income_expense_entries_status_entry_date_index` (`status`,`entry_date`),
  CONSTRAINT `income_expense_entries_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `income_expense_entries_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `income_expense_entries_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `income_expense_entries_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `income_expense_categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `income_expense_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `income_expense_entries_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `income_expense_entries_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `income_expense_entries`
--

LOCK TABLES `income_expense_entries` WRITE;
/*!40000 ALTER TABLE `income_expense_entries` DISABLE KEYS */;
INSERT INTO `income_expense_entries` VALUES (1,'IE-20261227-0001',1,1,34,NULL,NULL,'income','2026-12-27',1450.00,'cash','Walk-in Customers',NULL,NULL,'Daily photocopy & lamination charges','posted',3,'2026-12-27 00:00:00',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(2,'IE-20261215-0001',1,4,35,1,NULL,'expense','2026-12-15',8500.00,'bank','Shree Ram Complex',NULL,NULL,'Monthly shop rent - Head Office','posted',3,'2026-12-15 00:00:00',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(3,'IE-20261221-0001',1,5,36,NULL,NULL,'expense','2026-12-21',2400.00,'cash','PUVVNL Discom',NULL,NULL,'Electricity bill for office','posted',3,'2026-12-21 00:00:00',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(4,'IE-20261223-0001',1,6,37,1,NULL,'expense','2026-12-23',999.00,'bank','JioFiber',NULL,NULL,'High-speed office fiber internet','posted',3,'2026-12-23 00:00:00',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(5,'IE-20261228-0001',1,7,38,NULL,NULL,'expense','2026-12-28',1250.00,'cash','Kashi Stationers',NULL,NULL,'A4 reams and laser toner refill','posted',3,'2026-12-28 00:00:00',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(6,'IE-20261216-0001',2,4,39,2,NULL,'expense','2026-12-16',6000.00,'bank','Chandauli Plaza',NULL,NULL,'Monthly rent - Mughalsarai Branch','posted',3,'2026-12-16 00:00:00',4,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `income_expense_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journal_entries`
--

DROP TABLE IF EXISTS `journal_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `journal_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `entry_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `entry_date` date NOT NULL,
  `narration` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_debit` decimal(15,2) NOT NULL,
  `total_credit` decimal(15,2) NOT NULL,
  `status` enum('posted','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `reversal_of_id` bigint unsigned DEFAULT NULL,
  `posted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `journal_entries_entry_no_unique` (`entry_no`),
  UNIQUE KEY `journal_entries_reversal_of_id_unique` (`reversal_of_id`),
  KEY `journal_entries_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `journal_entries_created_by_foreign` (`created_by`),
  KEY `journal_entries_branch_id_entry_date_index` (`branch_id`,`entry_date`),
  KEY `journal_entries_status_entry_date_index` (`status`,`entry_date`),
  CONSTRAINT `journal_entries_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `journal_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `journal_entries_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `journal_entries_reversal_of_id_foreign` FOREIGN KEY (`reversal_of_id`) REFERENCES `journal_entries` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journal_entries`
--

LOCK TABLES `journal_entries` WRITE;
/*!40000 ALTER TABLE `journal_entries` DISABLE KEYS */;
INSERT INTO `journal_entries` VALUES (1,'JRN-20261205-0001',1,1,'2026-12-05','Opening cash in hand - Varanasi Head Office',180000.00,180000.00,'posted',NULL,'2026-12-30 16:50:03',1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,'JRN-20261205-0002',2,1,'2026-12-05','Opening SBI Current A/C balance - HO',350000.00,350000.00,'posted',NULL,'2026-12-30 16:50:03',1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,'JRN-20261205-0003',3,2,'2026-12-05','Opening cash in hand - Mughalsarai Branch',75000.00,75000.00,'posted',NULL,'2026-12-30 16:50:03',1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(4,'JRN-20261205-0004',4,2,'2026-12-05','Opening HDFC Current A/C balance - MGL',150000.00,150000.00,'posted',NULL,'2026-12-30 16:50:03',1,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(5,'JRN-20261205-0005',5,3,'2026-12-05','Opening cash in hand - Jaunpur Kendra',45000.00,45000.00,'posted',NULL,'2026-12-30 16:50:04',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,'JRN-20261205-0006',6,3,'2026-12-05','Opening PNB Current A/C balance - JNP',90000.00,90000.00,'posted',NULL,'2026-12-30 16:50:04',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,'JRN-20261208-0001',7,1,'2026-12-08','Wallet top-up to CSC Digital Seva Portal from State Bank of India',45000.00,45000.00,'posted',NULL,'2026-12-30 16:50:04',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,'JRN-20261208-0002',8,1,'2026-12-08','Wallet top-up to Utility Recharge Wallet from State Bank of India',20000.00,20000.00,'posted',NULL,'2026-12-30 16:50:04',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,'JRN-20261210-0001',9,2,'2026-12-10','Wallet top-up to CSC Digital Seva (MGL) from HDFC Bank',25000.00,25000.00,'posted',NULL,'2026-12-30 16:50:04',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,'JRN-20261218-0001',10,1,'2026-12-18','Service Order ORD-20261218-0001 - New PAN Card Application (Ramesh Kumar Maurya)',200.00,200.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(11,'JRN-20261220-0001',11,1,'2026-12-20','Service Order ORD-20261220-0001 - Income Certificate (Sunita Devi)',100.00,100.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(12,'JRN-20261222-0001',12,1,'2026-12-22','Service Order ORD-20261222-0001 - Electricity Bill Payment (Mohammad Irfan)',20.00,20.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(13,'JRN-20261225-0001',13,1,'2026-12-25','Service Order ORD-20261225-0001 - Caste Certificate (Geeta Pandey)',100.00,100.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(14,'JRN-20261227-0001',14,1,'2026-12-27','Service Order ORD-20261227-0001 - PAN Card Correction (Sanjay Vishwakarma)',220.00,220.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(15,'JRN-20261228-0001',15,1,'2026-12-28','Service Order ORD-20261228-0001 - Two-Wheeler Insurance Renewal (Kamlesh Chauhan)',80.00,80.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(16,'JRN-20261230-0001',16,1,'2026-12-30','Service Order ORD-20261230-0001 - Ayushman Bharat Card Print (Pooja Srivastava)',40.00,40.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(17,'JRN-20261226-0001',17,2,'2026-12-26','Service Order ORD-20261226-0001 - New PAN Card Application (Ashok Bind)',200.00,200.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(18,'JRN-20261229-0001',18,2,'2026-12-29','Service Order ORD-20261229-0001 - Domicile Certificate (Rekha Jaiswal)',100.00,100.00,'posted',NULL,'2026-12-30 16:50:04',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(19,'JRN-20261230-0002',19,2,'2026-12-30','Service Order ORD-20261230-0002 - Electricity Bill Payment (Santosh Rajbhar)',20.00,20.00,'posted',NULL,'2026-12-30 16:50:05',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(20,'JRN-20261224-0001',20,1,'2026-12-24','AEPS Manual withdrawal (RRN630100112233) - Ramesh Kumar Maurya [XXXX-1234]',5022.50,5022.50,'posted',NULL,'2026-12-30 16:50:05',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(21,'JRN-20261226-0002',21,1,'2026-12-26','AEPS Manual withdrawal (RRN630100112234) - Sunita Devi [XXXX-5678]',3009.00,3009.00,'posted',NULL,'2026-12-30 16:50:05',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(22,'JRN-20261228-0002',22,1,'2026-12-28','AEPS Manual deposit (RRN630100112235) - Mohammad Irfan [XXXX-9012]',4018.00,4018.00,'posted',NULL,'2026-12-30 16:50:05',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(23,'JRN-20261230-0003',23,1,'2026-12-30','AEPS Manual withdrawal (RRN630100112236) - Geeta Pandey [XXXX-3456]',2006.00,2006.00,'posted',NULL,'2026-12-30 16:50:05',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(24,'JRN-20261229-0002',24,2,'2026-12-29','AEPS Manual withdrawal (RRN630100223344) - Ashok Bind [XXXX-2468]',6030.00,6030.00,'posted',NULL,'2026-12-30 16:50:05',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(25,'JRN-20261025-0001',25,1,'2026-10-25','Loan Disbursement LN-20261025-0001 to Ramesh Kumar Maurya',30000.00,30000.00,'posted',NULL,'2026-12-30 16:50:05',3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(26,'JRN-20261125-0001',26,1,'2026-11-25','EMI #1 received for LN-20261025-0001 (Ramesh Kumar Maurya)',2750.39,2750.39,'posted',NULL,'2026-12-30 16:50:05',6,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(27,'JRN-20261120-0001',27,1,'2026-11-20','Loan Disbursement LN-20261120-0001 to Mohammad Irfan',24000.00,24000.00,'posted',NULL,'2026-12-30 16:50:05',3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(28,'JRN-20261220-0002',28,2,'2026-12-20','Loan Disbursement LN-20261220-0001 to Ashok Bind',20000.00,20000.00,'posted',NULL,'2026-12-30 16:50:06',3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(29,'JRN-20261227-0002',29,1,'2026-12-27','Finance Collection FIN-20261227-0001 - Surya FinCorp NBFC (Raju Yadav, SFN-44102)',4556.25,4556.25,'posted',NULL,'2026-12-30 16:50:06',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(30,'JRN-20261227-0003',30,1,'2026-12-27','Finance Collection FIN-20261227-0002 - Surya FinCorp NBFC (Vinod Kumar, SFN-44219)',3240.00,3240.00,'posted',NULL,'2026-12-30 16:50:06',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(31,'JRN-20261227-0004',31,1,'2026-12-27','Finance Collection FIN-20261227-0003 - Janata MicroCredit Ltd (Kiran Devi, JMC-99812)',2842.00,2842.00,'posted',NULL,'2026-12-30 16:50:06',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(32,'JRN-20261229-0003',32,1,'2026-12-29','Remittance REM-20261229-0001 to Surya FinCorp NBFC',4000.00,4000.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(33,'JRN-20261225-0002',33,1,'2026-12-25','Cash deposited into SBI Current Account',25000.00,25000.00,'posted',NULL,'2026-12-30 16:50:06',6,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(34,'JRN-20261227-0005',34,1,'2026-12-27','Xerox & Lamination Income: Daily photocopy & lamination charges',1450.00,1450.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(35,'JRN-20261215-0001',35,1,'2026-12-15','Office Rent: Monthly shop rent - Head Office',8500.00,8500.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(36,'JRN-20261221-0001',36,1,'2026-12-21','Electricity Bill: Electricity bill for office',2400.00,2400.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(37,'JRN-20261223-0001',37,1,'2026-12-23','Broadband / Internet: High-speed office fiber internet',999.00,999.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(38,'JRN-20261228-0003',38,1,'2026-12-28','Printer Toner & Paper: A4 reams and laser toner refill',1250.00,1250.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(39,'JRN-20261216-0001',39,2,'2026-12-16','Office Rent: Monthly rent - Mughalsarai Branch',6000.00,6000.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(40,'JRN-20261220-0003',40,1,'2026-12-20','Salary paid to Priya Singh for 2026-11',16500.00,16500.00,'posted',NULL,'2026-12-30 16:50:06',4,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `journal_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journal_lines`
--

DROP TABLE IF EXISTS `journal_lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `journal_lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `journal_entry_id` bigint unsigned NOT NULL,
  `account_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `credit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `memo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `journal_lines_branch_id_foreign` (`branch_id`),
  KEY `journal_lines_account_id_branch_id_index` (`account_id`,`branch_id`),
  KEY `journal_lines_journal_entry_id_index` (`journal_entry_id`),
  CONSTRAINT `journal_lines_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `journal_lines_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `journal_lines_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journal_lines`
--

LOCK TABLES `journal_lines` WRITE;
/*!40000 ALTER TABLE `journal_lines` DISABLE KEYS */;
INSERT INTO `journal_lines` VALUES (1,1,1,1,180000.00,0.00,'Opening cash in hand - Varanasi Head Office','2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,1,10,1,0.00,180000.00,'Owner capital contribution','2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,2,28,1,350000.00,0.00,'Opening SBI Current A/C balance - HO','2026-12-30 16:50:03','2026-12-30 16:50:03'),(4,2,10,1,0.00,350000.00,'Owner capital contribution','2026-12-30 16:50:03','2026-12-30 16:50:03'),(5,3,1,2,75000.00,0.00,'Opening cash in hand - Mughalsarai Branch','2026-12-30 16:50:03','2026-12-30 16:50:03'),(6,3,10,2,0.00,75000.00,'Owner capital contribution','2026-12-30 16:50:03','2026-12-30 16:50:03'),(7,4,29,2,150000.00,0.00,'Opening HDFC Current A/C balance - MGL','2026-12-30 16:50:03','2026-12-30 16:50:03'),(8,4,10,2,0.00,150000.00,'Owner capital contribution','2026-12-30 16:50:03','2026-12-30 16:50:03'),(9,5,1,3,45000.00,0.00,'Opening cash in hand - Jaunpur Kendra','2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,5,10,3,0.00,45000.00,'Owner capital contribution','2026-12-30 16:50:04','2026-12-30 16:50:04'),(11,6,30,3,90000.00,0.00,'Opening PNB Current A/C balance - JNP','2026-12-30 16:50:04','2026-12-30 16:50:04'),(12,6,10,3,0.00,90000.00,'Owner capital contribution','2026-12-30 16:50:04','2026-12-30 16:50:04'),(13,7,31,1,45000.00,0.00,'Wallet load','2026-12-30 16:50:04','2026-12-30 16:50:04'),(14,7,28,1,0.00,45000.00,'Bank transfer to wallet','2026-12-30 16:50:04','2026-12-30 16:50:04'),(15,8,32,1,20000.00,0.00,'Wallet load','2026-12-30 16:50:04','2026-12-30 16:50:04'),(16,8,28,1,0.00,20000.00,'Bank transfer to wallet','2026-12-30 16:50:04','2026-12-30 16:50:04'),(17,9,33,2,25000.00,0.00,'Wallet load','2026-12-30 16:50:04','2026-12-30 16:50:04'),(18,9,29,2,0.00,25000.00,'Bank transfer to wallet','2026-12-30 16:50:04','2026-12-30 16:50:04'),(19,10,1,1,200.00,0.00,'Payment received for New PAN Card Application','2026-12-30 16:50:04','2026-12-30 16:50:04'),(20,10,31,1,0.00,107.00,'Portal wallet govt fee deduction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(21,10,12,1,0.00,93.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(22,11,1,1,100.00,0.00,'Payment received for Income Certificate','2026-12-30 16:50:04','2026-12-30 16:50:04'),(23,11,31,1,0.00,30.00,'Portal wallet govt fee deduction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(24,11,12,1,0.00,70.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(25,12,1,1,20.00,0.00,'Payment received for Electricity Bill Payment','2026-12-30 16:50:04','2026-12-30 16:50:04'),(26,12,12,1,0.00,20.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(27,13,1,1,50.00,0.00,'Payment received for Caste Certificate','2026-12-30 16:50:04','2026-12-30 16:50:04'),(28,13,4,1,50.00,0.00,'Credit receivable from Geeta Pandey','2026-12-30 16:50:04','2026-12-30 16:50:04'),(29,13,31,1,0.00,30.00,'Portal wallet govt fee deduction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(30,13,12,1,0.00,70.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(31,14,28,1,220.00,0.00,'Payment received for PAN Card Correction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(32,14,31,1,0.00,107.00,'Portal wallet govt fee deduction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(33,14,12,1,0.00,113.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(34,15,1,1,80.00,0.00,'Payment received for Two-Wheeler Insurance Renewal','2026-12-30 16:50:04','2026-12-30 16:50:04'),(35,15,12,1,0.00,80.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(36,16,1,1,40.00,0.00,'Payment received for Ayushman Bharat Card Print','2026-12-30 16:50:04','2026-12-30 16:50:04'),(37,16,12,1,0.00,40.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(38,17,1,2,200.00,0.00,'Payment received for New PAN Card Application','2026-12-30 16:50:04','2026-12-30 16:50:04'),(39,17,33,2,0.00,107.00,'Portal wallet govt fee deduction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(40,17,12,2,0.00,93.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(41,18,1,2,100.00,0.00,'Payment received for Domicile Certificate','2026-12-30 16:50:04','2026-12-30 16:50:04'),(42,18,33,2,0.00,30.00,'Portal wallet govt fee deduction','2026-12-30 16:50:04','2026-12-30 16:50:04'),(43,18,12,2,0.00,70.00,'CSC service fee income','2026-12-30 16:50:04','2026-12-30 16:50:04'),(44,19,4,2,20.00,0.00,'Credit receivable from Santosh Rajbhar','2026-12-30 16:50:05','2026-12-30 16:50:05'),(45,19,12,2,0.00,20.00,'CSC service fee income','2026-12-30 16:50:05','2026-12-30 16:50:05'),(46,20,6,1,5012.50,0.00,'AEPS settlement receivable (RRN630100112233)','2026-12-30 16:50:05','2026-12-30 16:50:05'),(47,20,1,1,10.00,0.00,'AEPS customer service fee','2026-12-30 16:50:05','2026-12-30 16:50:05'),(48,20,1,1,0.00,5000.00,'Cash disbursed to customer','2026-12-30 16:50:05','2026-12-30 16:50:05'),(49,20,13,1,0.00,22.50,'AEPS commission & fee earned','2026-12-30 16:50:05','2026-12-30 16:50:05'),(50,21,6,1,3009.00,0.00,'AEPS settlement receivable (RRN630100112234)','2026-12-30 16:50:05','2026-12-30 16:50:05'),(51,21,1,1,0.00,3000.00,'Cash disbursed to customer','2026-12-30 16:50:05','2026-12-30 16:50:05'),(52,21,13,1,0.00,9.00,'AEPS commission & fee earned','2026-12-30 16:50:05','2026-12-30 16:50:05'),(53,22,1,1,4010.00,0.00,'Cash received for AEPS deposit','2026-12-30 16:50:05','2026-12-30 16:50:05'),(54,22,6,1,8.00,0.00,'AEPS deposit commission receivable','2026-12-30 16:50:05','2026-12-30 16:50:05'),(55,22,6,1,0.00,4000.00,'AEPS deposit settlement (RRN630100112235)','2026-12-30 16:50:05','2026-12-30 16:50:05'),(56,22,13,1,0.00,18.00,'AEPS commission & fee earned','2026-12-30 16:50:05','2026-12-30 16:50:05'),(57,23,6,1,2006.00,0.00,'AEPS settlement receivable (RRN630100112236)','2026-12-30 16:50:05','2026-12-30 16:50:05'),(58,23,1,1,0.00,2000.00,'Cash disbursed to customer','2026-12-30 16:50:05','2026-12-30 16:50:05'),(59,23,13,1,0.00,6.00,'AEPS commission & fee earned','2026-12-30 16:50:05','2026-12-30 16:50:05'),(60,24,6,2,6015.00,0.00,'AEPS settlement receivable (RRN630100223344)','2026-12-30 16:50:05','2026-12-30 16:50:05'),(61,24,1,2,15.00,0.00,'AEPS customer service fee','2026-12-30 16:50:05','2026-12-30 16:50:05'),(62,24,1,2,0.00,6000.00,'Cash disbursed to customer','2026-12-30 16:50:05','2026-12-30 16:50:05'),(63,24,13,2,0.00,30.00,'AEPS commission & fee earned','2026-12-30 16:50:05','2026-12-30 16:50:05'),(64,25,5,1,30000.00,0.00,'Loan disbursement LN-20261025-0001','2026-12-30 16:50:05','2026-12-30 16:50:05'),(65,25,28,1,0.00,29550.00,'Net loan disbursed','2026-12-30 16:50:05','2026-12-30 16:50:05'),(66,25,15,1,0.00,450.00,'Loan processing fee','2026-12-30 16:50:05','2026-12-30 16:50:05'),(67,26,1,1,2750.39,0.00,'EMI cash collected','2026-12-30 16:50:05','2026-12-30 16:50:05'),(68,26,5,1,0.00,2300.39,'Principal recovery','2026-12-30 16:50:05','2026-12-30 16:50:05'),(69,26,14,1,0.00,450.00,'Interest income','2026-12-30 16:50:05','2026-12-30 16:50:05'),(70,27,5,1,24000.00,0.00,'Loan disbursement LN-20261120-0001','2026-12-30 16:50:05','2026-12-30 16:50:05'),(71,27,28,1,0.00,23760.00,'Net loan disbursed','2026-12-30 16:50:05','2026-12-30 16:50:05'),(72,27,15,1,0.00,240.00,'Loan processing fee','2026-12-30 16:50:05','2026-12-30 16:50:05'),(73,28,5,2,20000.00,0.00,'Loan disbursement LN-20261220-0001','2026-12-30 16:50:06','2026-12-30 16:50:06'),(74,28,29,2,0.00,19700.00,'Net loan disbursed','2026-12-30 16:50:06','2026-12-30 16:50:06'),(75,28,15,2,0.00,300.00,'Loan processing fee','2026-12-30 16:50:06','2026-12-30 16:50:06'),(76,29,1,1,4556.25,0.00,'Cash collected incl. commission','2026-12-30 16:50:06','2026-12-30 16:50:06'),(77,29,25,1,0.00,4500.00,'Payable to Surya FinCorp NBFC','2026-12-30 16:50:06','2026-12-30 16:50:06'),(78,29,16,1,0.00,56.25,'Collection commission earned','2026-12-30 16:50:06','2026-12-30 16:50:06'),(79,30,1,1,3240.00,0.00,'Cash collected incl. commission','2026-12-30 16:50:06','2026-12-30 16:50:06'),(80,30,25,1,0.00,3200.00,'Payable to Surya FinCorp NBFC','2026-12-30 16:50:06','2026-12-30 16:50:06'),(81,30,16,1,0.00,40.00,'Collection commission earned','2026-12-30 16:50:06','2026-12-30 16:50:06'),(82,31,1,1,2842.00,0.00,'Cash collected incl. commission','2026-12-30 16:50:06','2026-12-30 16:50:06'),(83,31,26,1,0.00,2800.00,'Payable to Janata MicroCredit Ltd','2026-12-30 16:50:06','2026-12-30 16:50:06'),(84,31,16,1,0.00,42.00,'Collection commission earned','2026-12-30 16:50:06','2026-12-30 16:50:06'),(85,32,25,1,4000.00,0.00,'Settlement paid to Surya FinCorp NBFC','2026-12-30 16:50:06','2026-12-30 16:50:06'),(86,32,28,1,0.00,4000.00,'Bank NEFT settlement','2026-12-30 16:50:06','2026-12-30 16:50:06'),(87,33,28,1,25000.00,0.00,'Cash deposit to SBI','2026-12-30 16:50:06','2026-12-30 16:50:06'),(88,33,1,1,0.00,25000.00,'Cash withdrawn for bank deposit','2026-12-30 16:50:06','2026-12-30 16:50:06'),(89,34,1,1,1450.00,0.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(90,34,17,1,0.00,1450.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(91,35,19,1,8500.00,0.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(92,35,28,1,0.00,8500.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(93,36,20,1,2400.00,0.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(94,36,1,1,0.00,2400.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(95,37,20,1,999.00,0.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(96,37,28,1,0.00,999.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(97,38,21,1,1250.00,0.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(98,38,1,1,0.00,1250.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(99,39,19,2,6000.00,0.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(100,39,29,2,0.00,6000.00,NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(101,40,18,1,16500.00,0.00,'Staff salary 2026-11','2026-12-30 16:50:06','2026-12-30 16:50:06'),(102,40,28,1,0.00,16500.00,'Salary NEFT transfer','2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `journal_lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loan_products`
--

DROP TABLE IF EXISTS `loan_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loan_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `interest_type` enum('flat','reducing') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reducing',
  `annual_interest_rate` decimal(6,2) NOT NULL,
  `processing_fee_percent` decimal(6,2) NOT NULL DEFAULT '1.00',
  `late_fee_percent` decimal(6,2) NOT NULL DEFAULT '2.00',
  `min_amount` decimal(15,2) NOT NULL DEFAULT '1000.00',
  `max_amount` decimal(15,2) NOT NULL DEFAULT '200000.00',
  `default_tenure_months` int unsigned NOT NULL DEFAULT '12',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loan_products_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loan_products`
--

LOCK TABLES `loan_products` WRITE;
/*!40000 ALTER TABLE `loan_products` DISABLE KEYS */;
INSERT INTO `loan_products` VALUES (1,'LP-MICRO','Micro Business Loan','reducing',18.00,1.50,2.00,5000.00,100000.00,12,1,'Short-term working capital loan for local shopkeepers and micro-entrepreneurs.','2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,'LP-AGRI','Agri & Seasonal Support Loan','flat',14.00,1.00,1.50,10000.00,150000.00,12,1,'Flat-interest seasonal assistance loan for farmers.','2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,'LP-PERS','Personal Emergency Loan','reducing',20.00,2.00,2.50,3000.00,50000.00,6,1,'Quick personal loan with flexible monthly EMIs.','2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `loan_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loan_repayments`
--

DROP TABLE IF EXISTS `loan_repayments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loan_repayments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `repayment_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `loan_id` bigint unsigned NOT NULL,
  `loan_schedule_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `payment_date` date NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `principal_amount` decimal(15,2) NOT NULL,
  `interest_amount` decimal(15,2) NOT NULL,
  `penalty_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_mode` enum('cash','bank') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('posted','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'posted',
  `collected_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loan_repayments_repayment_no_unique` (`repayment_no`),
  KEY `loan_repayments_loan_schedule_id_foreign` (`loan_schedule_id`),
  KEY `loan_repayments_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `loan_repayments_bank_account_id_foreign` (`bank_account_id`),
  KEY `loan_repayments_collected_by_foreign` (`collected_by`),
  KEY `loan_repayments_loan_id_payment_date_index` (`loan_id`,`payment_date`),
  KEY `loan_repayments_branch_id_payment_date_index` (`branch_id`,`payment_date`),
  CONSTRAINT `loan_repayments_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `loan_repayments_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loan_repayments_collected_by_foreign` FOREIGN KEY (`collected_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loan_repayments_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loan_repayments_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loan_repayments_loan_schedule_id_foreign` FOREIGN KEY (`loan_schedule_id`) REFERENCES `loan_schedules` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loan_repayments`
--

LOCK TABLES `loan_repayments` WRITE;
/*!40000 ALTER TABLE `loan_repayments` DISABLE KEYS */;
INSERT INTO `loan_repayments` VALUES (1,'REP-20261125-0001',1,1,1,26,NULL,'2026-11-25',2750.39,2300.39,450.00,0.00,'cash',NULL,'posted',6,'2026-12-30 16:50:05','2026-12-30 16:50:05');
/*!40000 ALTER TABLE `loan_repayments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loan_schedules`
--

DROP TABLE IF EXISTS `loan_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loan_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `loan_id` bigint unsigned NOT NULL,
  `installment_no` int unsigned NOT NULL,
  `due_date` date NOT NULL,
  `opening_principal` decimal(15,2) NOT NULL,
  `principal_component` decimal(15,2) NOT NULL,
  `interest_component` decimal(15,2) NOT NULL,
  `emi_amount` decimal(15,2) NOT NULL,
  `closing_principal` decimal(15,2) NOT NULL,
  `paid_principal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_interest` decimal(15,2) NOT NULL DEFAULT '0.00',
  `penalty_charged` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_penalty` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','partial','paid','overdue') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loan_schedules_loan_id_installment_no_unique` (`loan_id`,`installment_no`),
  KEY `loan_schedules_status_due_date_index` (`status`,`due_date`),
  CONSTRAINT `loan_schedules_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loan_schedules`
--

LOCK TABLES `loan_schedules` WRITE;
/*!40000 ALTER TABLE `loan_schedules` DISABLE KEYS */;
INSERT INTO `loan_schedules` VALUES (1,1,1,'2026-11-25',30000.00,2300.39,450.00,2750.39,27699.61,2300.39,450.00,0.00,0.00,'paid','2026-11-25','2026-12-30 16:50:05','2026-12-30 16:50:05'),(2,1,2,'2026-12-25',27699.61,2334.90,415.49,2750.39,25364.71,0.00,0.00,0.00,0.00,'overdue',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(3,1,3,'2027-01-25',25364.71,2369.92,380.47,2750.39,22994.79,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(4,1,4,'2027-02-25',22994.79,2405.47,344.92,2750.39,20589.32,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(5,1,5,'2027-03-25',20589.32,2441.56,308.83,2750.39,18147.76,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(6,1,6,'2027-04-25',18147.76,2478.18,272.21,2750.39,15669.58,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(7,1,7,'2027-05-25',15669.58,2515.35,235.04,2750.39,13154.23,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(8,1,8,'2027-06-25',13154.23,2553.08,197.31,2750.39,10601.15,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(9,1,9,'2027-07-25',10601.15,2591.38,159.01,2750.39,8009.77,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(10,1,10,'2027-08-25',8009.77,2630.25,120.14,2750.39,5379.52,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(11,1,11,'2027-09-25',5379.52,2669.70,80.69,2750.39,2709.82,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(12,1,12,'2027-10-25',2709.82,2709.82,40.64,2750.46,0.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(13,2,1,'2026-12-20',24000.00,2000.00,280.00,2280.00,22000.00,0.00,0.00,0.00,0.00,'overdue',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(14,2,2,'2027-01-20',22000.00,2000.00,280.00,2280.00,20000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(15,2,3,'2027-02-20',20000.00,2000.00,280.00,2280.00,18000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(16,2,4,'2027-03-20',18000.00,2000.00,280.00,2280.00,16000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(17,2,5,'2027-04-20',16000.00,2000.00,280.00,2280.00,14000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(18,2,6,'2027-05-20',14000.00,2000.00,280.00,2280.00,12000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(19,2,7,'2027-06-20',12000.00,2000.00,280.00,2280.00,10000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(20,2,8,'2027-07-20',10000.00,2000.00,280.00,2280.00,8000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(21,2,9,'2027-08-20',8000.00,2000.00,280.00,2280.00,6000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(22,2,10,'2027-09-20',6000.00,2000.00,280.00,2280.00,4000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(23,2,11,'2027-10-20',4000.00,2000.00,280.00,2280.00,2000.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(24,2,12,'2027-11-20',2000.00,2000.00,280.00,2280.00,0.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(25,3,1,'2027-01-20',20000.00,1868.68,300.00,2168.68,18131.32,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(26,3,2,'2027-02-20',18131.32,1896.72,271.96,2168.68,16234.60,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(27,3,3,'2027-03-20',16234.60,1925.17,243.51,2168.68,14309.43,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(28,3,4,'2027-04-20',14309.43,1954.04,214.64,2168.68,12355.39,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(29,3,5,'2027-05-20',12355.39,1983.35,185.33,2168.68,10372.04,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(30,3,6,'2027-06-20',10372.04,2013.10,155.58,2168.68,8358.94,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(31,3,7,'2027-07-20',8358.94,2043.30,125.38,2168.68,6315.64,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(32,3,8,'2027-08-20',6315.64,2073.95,94.73,2168.68,4241.69,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(33,3,9,'2027-09-20',4241.69,2105.06,63.62,2168.68,2136.63,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(34,3,10,'2027-10-20',2136.63,2136.63,32.04,2168.67,0.00,0.00,0.00,0.00,0.00,'pending',NULL,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `loan_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loans`
--

DROP TABLE IF EXISTS `loans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `loan_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `loan_product_id` bigint unsigned NOT NULL,
  `disbursement_transaction_id` bigint unsigned DEFAULT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `principal_amount` decimal(15,2) NOT NULL,
  `interest_type` enum('flat','reducing') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reducing',
  `annual_interest_rate` decimal(6,2) NOT NULL,
  `tenure_months` int unsigned NOT NULL,
  `processing_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `emi_amount` decimal(15,2) NOT NULL,
  `total_interest` decimal(15,2) NOT NULL,
  `total_payable` decimal(15,2) NOT NULL,
  `principal_paid` decimal(15,2) NOT NULL DEFAULT '0.00',
  `interest_paid` decimal(15,2) NOT NULL DEFAULT '0.00',
  `penalty_paid` decimal(15,2) NOT NULL DEFAULT '0.00',
  `disbursement_mode` enum('cash','bank') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `application_date` date NOT NULL,
  `disbursed_date` date DEFAULT NULL,
  `first_emi_date` date DEFAULT NULL,
  `guarantor_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guarantor_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','active','closed','rejected','defaulted') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loans_loan_no_unique` (`loan_no`),
  KEY `loans_loan_product_id_foreign` (`loan_product_id`),
  KEY `loans_disbursement_transaction_id_foreign` (`disbursement_transaction_id`),
  KEY `loans_bank_account_id_foreign` (`bank_account_id`),
  KEY `loans_approved_by_foreign` (`approved_by`),
  KEY `loans_created_by_foreign` (`created_by`),
  KEY `loans_branch_id_status_index` (`branch_id`,`status`),
  KEY `loans_customer_id_status_index` (`customer_id`,`status`),
  CONSTRAINT `loans_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `loans_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `loans_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loans_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loans_disbursement_transaction_id_foreign` FOREIGN KEY (`disbursement_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `loans_loan_product_id_foreign` FOREIGN KEY (`loan_product_id`) REFERENCES `loan_products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loans`
--

LOCK TABLES `loans` WRITE;
/*!40000 ALTER TABLE `loans` DISABLE KEYS */;
INSERT INTO `loans` VALUES (1,'LN-20261025-0001',1,1,1,25,1,30000.00,'reducing',18.00,12,450.00,2750.39,3004.75,33004.75,2300.39,450.00,0.00,'bank','2026-10-22','2026-10-25','2026-11-25','Local Guarantor','9800099881','Shop expansion & working capital','active',NULL,3,3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(2,'LN-20261120-0001',1,3,2,27,1,24000.00,'flat',14.00,12,240.00,2280.00,3360.00,27360.00,0.00,0.00,0.00,'bank','2026-11-17','2026-11-20','2026-12-20','Local Guarantor','9800099881','Shop expansion & working capital','active',NULL,3,3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(3,'LN-20261220-0001',2,8,1,28,2,20000.00,'reducing',18.00,10,300.00,2168.68,1686.79,21686.79,0.00,0.00,0.00,'bank','2026-12-17','2026-12-20','2027-01-20','Local Guarantor','9800099881','Shop expansion & working capital','active',NULL,3,3,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `loans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_30_101105_create_permission_tables',1),(5,'2026_12_30_110001_create_branches_and_extend_users_table',1),(6,'2026_12_30_110002_create_accounting_tables',1),(7,'2026_12_30_110003_create_customers_and_receipts_tables',1),(8,'2026_12_30_110004_create_cash_banking_wallet_tables',1),(9,'2026_12_30_110005_create_aeps_and_services_tables',1),(10,'2026_12_30_110006_create_loans_and_finance_tables',1),(11,'2026_12_30_110007_create_income_expense_staff_tasks_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',2),(3,'App\\Models\\User',3),(4,'App\\Models\\User',4),(5,'App\\Models\\User',5),(6,'App\\Models\\User',6),(7,'App\\Models\\User',7),(3,'App\\Models\\User',8),(5,'App\\Models\\User',9),(5,'App\\Models\\User',10);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES ('2d8e23ad-55ff-43cc-9be9-2c7e0f90020c','App\\Notifications\\SystemAlertNotification','App\\Models\\User',1,'{\"title\":\"Welcome to CSC ERP\",\"message\":\"All double-entry ledgers, multi-branch accounts, and compliance rules are live and balanced.\",\"category\":\"success\",\"action_url\":\"http:\\/\\/localhost:8000\\/accounting\\/statements\",\"branch_id\":1}',NULL,'2026-12-30 16:50:07','2026-12-30 16:50:07'),('4fec7546-0257-4b0c-8ad7-b5e0e70b998a','App\\Notifications\\SystemAlertNotification','App\\Models\\User',7,'{\"title\":\"New Field Collection Assigned\",\"message\":\"Please collect overdue EMI from Mohammad Irfan (Loan LN-20261120-0001).\",\"category\":\"info\",\"action_url\":\"http:\\/\\/localhost:8000\\/tasks\",\"branch_id\":1}',NULL,'2026-12-30 16:50:07','2026-12-30 16:50:07');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'branches.view','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(2,'branches.manage','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(3,'users.view','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(4,'users.manage','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(5,'customers.view','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(6,'customers.manage','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(7,'customers.ledger','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(8,'cash.view','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(9,'cash.manage','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(10,'cash.closing.submit','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(11,'cash.closing.approve','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(12,'aeps.view','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(13,'aeps.create','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(14,'aeps.settle','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(15,'loans.view','web','2026-12-30 16:49:59','2026-12-30 16:49:59'),(16,'loans.create','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(17,'loans.approve','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(18,'loans.collect','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(19,'finance.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(20,'finance.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(21,'banking.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(22,'banking.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(23,'banking.reconcile','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(24,'services.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(25,'services.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(26,'orders.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(27,'orders.create','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(28,'orders.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(29,'income_expense.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(30,'income_expense.create','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(31,'income_expense.approve','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(32,'accounting.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(33,'accounting.journal','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(34,'accounting.reverse','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(35,'wallets.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(36,'wallets.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(37,'staff.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(38,'staff.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(39,'attendance.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(40,'payroll.manage','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(41,'tasks.view','web','2026-12-30 16:50:00','2026-12-30 16:50:00'),(42,'tasks.manage','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(43,'tasks.update_own','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(44,'receipts.view','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(45,'receipts.print','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(46,'reports.view','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(47,'reports.export','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(48,'audit.view','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(49,'backups.manage','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(50,'settings.manage','web','2026-12-30 16:50:01','2026-12-30 16:50:01');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipts`
--

DROP TABLE IF EXISTS `receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `receipt_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payer_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payer_phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_mode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `receipt_date` date NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `line_items` json DEFAULT NULL,
  `print_count` int unsigned NOT NULL DEFAULT '0',
  `last_printed_at` timestamp NULL DEFAULT NULL,
  `verification_code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('valid','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'valid',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipts_receipt_no_unique` (`receipt_no`),
  UNIQUE KEY `receipts_verification_code_unique` (`verification_code`),
  KEY `receipts_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `receipts_created_by_foreign` (`created_by`),
  KEY `receipts_branch_id_receipt_date_index` (`branch_id`,`receipt_date`),
  KEY `receipts_customer_id_receipt_date_index` (`customer_id`,`receipt_date`),
  KEY `receipts_receipt_type_index` (`receipt_type`),
  CONSTRAINT `receipts_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `receipts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `receipts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `receipts_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts`
--

LOCK TABLES `receipts` WRITE;
/*!40000 ALTER TABLE `receipts` DISABLE KEYS */;
INSERT INTO `receipts` VALUES (1,'RCP-20261218-0001',1,10,1,'service_order','Ramesh Kumar Maurya','9839100001',200.00,'cash','2026-12-18','Order ORD-20261218-0001: New PAN Card Application','[{\"label\": \"New PAN Card Application (Govt Fee)\", \"amount\": \"107.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"93.00\"}]',0,NULL,'IOV4XIUGYWQS','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(2,'RCP-20261220-0001',1,11,2,'service_order','Sunita Devi','9839100002',100.00,'cash','2026-12-20','Order ORD-20261220-0001: Income Certificate','[{\"label\": \"Income Certificate (Govt Fee)\", \"amount\": \"30.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"70.00\"}]',2,'2026-12-30 17:12:52','J2IGUKBFEPBY','valid',5,'2026-12-30 16:50:04','2026-12-30 17:12:52'),(3,'RCP-20261222-0001',1,12,3,'service_order','Mohammad Irfan','9839100003',20.00,'cash','2026-12-22','Order ORD-20261222-0001: Electricity Bill Payment','[{\"label\": \"Electricity Bill Payment (Govt Fee)\", \"amount\": \"0.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"20.00\"}]',0,NULL,'WLA0WFJAS07T','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(4,'RCP-20261225-0001',1,13,4,'service_order','Geeta Pandey','9839100004',50.00,'mixed','2026-12-25','Order ORD-20261225-0001: Caste Certificate','[{\"label\": \"Caste Certificate (Govt Fee)\", \"amount\": \"30.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"70.00\"}]',0,NULL,'C7MZKSFWIWRS','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(5,'RCP-20261227-0001',1,14,5,'service_order','Sanjay Vishwakarma','9839100005',220.00,'bank','2026-12-27','Order ORD-20261227-0001: PAN Card Correction','[{\"label\": \"PAN Card Correction (Govt Fee)\", \"amount\": \"107.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"113.00\"}]',0,NULL,'GBMA5AD6E5OP','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,'RCP-20261228-0001',1,15,6,'service_order','Kamlesh Chauhan','9839100006',80.00,'cash','2026-12-28','Order ORD-20261228-0001: Two-Wheeler Insurance Renewal','[{\"label\": \"Two-Wheeler Insurance Renewal (Govt Fee)\", \"amount\": \"0.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"80.00\"}]',0,NULL,'Z5XU1NI3SEJT','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,'RCP-20261230-0001',1,16,7,'service_order','Pooja Srivastava','9839100007',40.00,'cash','2026-12-30','Order ORD-20261230-0001: Ayushman Bharat Card Print','[{\"label\": \"Ayushman Bharat Card Print (Govt Fee)\", \"amount\": \"0.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"40.00\"}]',0,NULL,'5AE3WWOSTFZP','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,'RCP-20261226-0001',2,17,8,'service_order','Ashok Bind','9839100008',200.00,'cash','2026-12-26','Order ORD-20261226-0001: New PAN Card Application','[{\"label\": \"New PAN Card Application (Govt Fee)\", \"amount\": \"107.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"93.00\"}]',0,NULL,'MCEAKBRAKNLO','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,'RCP-20261229-0001',2,18,9,'service_order','Rekha Jaiswal','9839100009',100.00,'cash','2026-12-29','Order ORD-20261229-0001: Domicile Certificate','[{\"label\": \"Domicile Certificate (Govt Fee)\", \"amount\": \"30.00\"}, {\"label\": \"CSC Service Fee\", \"amount\": \"70.00\"}]',0,NULL,'ERCLLJUBEV5V','valid',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,'RCP-20261224-0001',1,20,1,'aeps','Ramesh Kumar Maurya','9839100001',5000.00,'cash','2026-12-24','Manual AEPS WITHDRAWAL | Bank: State Bank of India | RRN: RRN630100112233 | Aadhaar: XXXX-1234',NULL,0,NULL,'PWPVZBTQPLZP','valid',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(11,'RCP-20261226-0002',1,21,2,'aeps','Sunita Devi','9839100002',3000.00,'cash','2026-12-26','Manual AEPS WITHDRAWAL | Bank: Union Bank of India | RRN: RRN630100112234 | Aadhaar: XXXX-5678',NULL,0,NULL,'7BWP697PSQEC','valid',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(12,'RCP-20261228-0002',1,22,3,'aeps','Mohammad Irfan','9839100003',4000.00,'cash','2026-12-28','Manual AEPS DEPOSIT | Bank: Bank of Baroda | RRN: RRN630100112235 | Aadhaar: XXXX-9012',NULL,0,NULL,'LCSTE1NIJNGM','valid',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(13,'RCP-20261230-0002',1,23,4,'aeps','Geeta Pandey','9839100004',2000.00,'cash','2026-12-30','Manual AEPS WITHDRAWAL | Bank: Punjab National Bank | RRN: RRN630100112236 | Aadhaar: XXXX-3456',NULL,0,NULL,'6ALYKKJZ1DRY','valid',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(14,'RCP-20261229-0002',2,24,8,'aeps','Ashok Bind','9839100008',6000.00,'cash','2026-12-29','Manual AEPS WITHDRAWAL | Bank: HDFC Bank | RRN: RRN630100223344 | Aadhaar: XXXX-2468',NULL,0,NULL,'6ZU4OCXWGGYO','valid',5,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(15,'RCP-20261025-0001',1,25,1,'loan_disbursement','Ramesh Kumar Maurya','9839100001',30000.00,'bank','2026-10-25','Loan Disbursement LN-20261025-0001 (Processing Fee: ₹450.00)',NULL,0,NULL,'OHBNTE6MHRCU','valid',3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(16,'RCP-20261125-0001',1,26,1,'loan_repayment','Ramesh Kumar Maurya','9839100001',2750.39,'cash','2026-11-25','Loan LN-20261025-0001 EMI #1',NULL,0,NULL,'OGOBPO4KGZW0','valid',6,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(17,'RCP-20261120-0001',1,27,3,'loan_disbursement','Mohammad Irfan','9839100003',24000.00,'bank','2026-11-20','Loan Disbursement LN-20261120-0001 (Processing Fee: ₹240.00)',NULL,0,NULL,'CDFURRAG1QYI','valid',3,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(18,'RCP-20261220-0002',2,28,8,'loan_disbursement','Ashok Bind','9839100008',20000.00,'bank','2026-12-20','Loan Disbursement LN-20261220-0001 (Processing Fee: ₹300.00)',NULL,0,NULL,'WEOVHTGFU4DI','valid',3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(19,'RCP-20261227-0002',1,29,NULL,'finance_collection','Raju Yadav',NULL,4500.00,'cash','2026-12-27','Surya FinCorp NBFC Loan A/C SFN-44102 Collection',NULL,0,NULL,'K72X0Z8XCJE9','valid',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(20,'RCP-20261227-0003',1,30,NULL,'finance_collection','Vinod Kumar',NULL,3200.00,'cash','2026-12-27','Surya FinCorp NBFC Loan A/C SFN-44219 Collection',NULL,0,NULL,'S86GP3HLPNEJ','valid',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(21,'RCP-20261227-0004',1,31,NULL,'finance_collection','Kiran Devi',NULL,2800.00,'cash','2026-12-27','Janata MicroCredit Ltd Loan A/C JMC-99812 Collection',NULL,0,NULL,'QBKNB2MPHVCO','valid',7,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(22,'RCP-20261227-0005',1,34,NULL,'income','Walk-in Customers',NULL,1450.00,'cash','2026-12-27','Daily photocopy & lamination charges',NULL,0,NULL,'8OXJSEJRLLKT','valid',4,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reference_sequences`
--

DROP TABLE IF EXISTS `reference_sequences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reference_sequences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `prefix` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_number` bigint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference_sequences_prefix_period_unique` (`prefix`,`period`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reference_sequences`
--

LOCK TABLES `reference_sequences` WRITE;
/*!40000 ALTER TABLE `reference_sequences` DISABLE KEYS */;
INSERT INTO `reference_sequences` VALUES (1,'TXN','20261205',6,'2026-12-30 16:50:03','2026-12-30 16:50:04'),(2,'JRN','20261205',6,'2026-12-30 16:50:03','2026-12-30 16:50:04'),(3,'TXN','20261208',2,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(4,'JRN','20261208',2,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(5,'TXN','20261210',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,'JRN','20261210',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,'ORD','20261218',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,'TXN','20261218',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,'JRN','20261218',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,'RCP','20261218',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(11,'ORD','20261220',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(12,'TXN','20261220',3,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(13,'JRN','20261220',3,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(14,'RCP','20261220',2,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(15,'ORD','20261222',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(16,'TXN','20261222',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(17,'JRN','20261222',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(18,'RCP','20261222',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(19,'ORD','20261225',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(20,'TXN','20261225',2,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(21,'JRN','20261225',2,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(22,'RCP','20261225',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(23,'ORD','20261227',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(24,'TXN','20261227',5,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(25,'JRN','20261227',5,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(26,'RCP','20261227',5,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(27,'ORD','20261228',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(28,'TXN','20261228',3,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(29,'JRN','20261228',3,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(30,'RCP','20261228',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(31,'ORD','20261230',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(32,'TXN','20261230',3,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(33,'JRN','20261230',3,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(34,'RCP','20261230',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(35,'ORD','20261226',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(36,'TXN','20261226',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(37,'JRN','20261226',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(38,'RCP','20261226',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(39,'ORD','20261229',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(40,'TXN','20261229',3,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(41,'JRN','20261229',3,'2026-12-30 16:50:04','2026-12-30 16:50:06'),(42,'RCP','20261229',2,'2026-12-30 16:50:04','2026-12-30 16:50:05'),(43,'AEPS','20261224',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(44,'TXN','20261224',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(45,'JRN','20261224',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(46,'RCP','20261224',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(47,'AEPS','20261226',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(48,'AEPS','20261228',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(49,'AEPS','20261230',2,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(50,'AEPS','20261229',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(51,'LN','20261025',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(52,'TXN','20261025',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(53,'JRN','20261025',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(54,'RCP','20261025',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(55,'REP','20261125',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(56,'TXN','20261125',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(57,'JRN','20261125',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(58,'RCP','20261125',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(59,'LN','20261120',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(60,'TXN','20261120',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(61,'JRN','20261120',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(62,'RCP','20261120',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(63,'LN','20261220',1,'2026-12-30 16:50:05','2026-12-30 16:50:05'),(64,'FIN','20261227',3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(65,'REM','20261229',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(66,'BNK','20261225',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(67,'IE','20261227',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(68,'IE','20261215',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(69,'TXN','20261215',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(70,'JRN','20261215',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(71,'IE','20261221',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(72,'TXN','20261221',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(73,'JRN','20261221',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(74,'IE','20261223',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(75,'TXN','20261223',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(76,'JRN','20261223',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(77,'IE','20261228',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(78,'IE','20261216',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(79,'TXN','20261216',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(80,'JRN','20261216',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(81,'PAY','202611',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(82,'CLS','20261229',1,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(83,'TSK','20261230',4,'2026-12-30 16:50:07','2026-12-30 16:50:07');
/*!40000 ALTER TABLE `reference_sequences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(1,2),(2,2),(3,2),(4,2),(5,2),(6,2),(7,2),(8,2),(9,2),(10,2),(11,2),(12,2),(13,2),(14,2),(15,2),(16,2),(17,2),(18,2),(19,2),(20,2),(21,2),(22,2),(23,2),(24,2),(25,2),(26,2),(27,2),(28,2),(29,2),(30,2),(31,2),(32,2),(33,2),(34,2),(35,2),(36,2),(37,2),(38,2),(39,2),(40,2),(41,2),(42,2),(43,2),(44,2),(45,2),(46,2),(47,2),(48,2),(50,2),(1,3),(5,3),(6,3),(7,3),(8,3),(9,3),(10,3),(11,3),(12,3),(13,3),(14,3),(15,3),(16,3),(17,3),(18,3),(19,3),(20,3),(21,3),(22,3),(24,3),(26,3),(27,3),(28,3),(29,3),(30,3),(31,3),(32,3),(34,3),(35,3),(36,3),(37,3),(39,3),(41,3),(42,3),(43,3),(44,3),(45,3),(46,3),(47,3),(48,3),(1,4),(5,4),(7,4),(8,4),(11,4),(12,4),(14,4),(15,4),(19,4),(20,4),(21,4),(22,4),(23,4),(26,4),(29,4),(30,4),(31,4),(32,4),(33,4),(34,4),(35,4),(36,4),(37,4),(40,4),(41,4),(43,4),(44,4),(45,4),(46,4),(47,4),(48,4),(5,5),(6,5),(7,5),(12,5),(13,5),(24,5),(26,5),(27,5),(28,5),(35,5),(41,5),(43,5),(44,5),(45,5),(5,6),(7,6),(8,6),(9,6),(10,6),(15,6),(18,6),(19,6),(20,6),(26,6),(29,6),(30,6),(41,6),(43,6),(44,6),(45,6),(46,6),(5,7),(6,7),(15,7),(18,7),(19,7),(20,7),(41,7),(43,7),(44,7),(45,7);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(2,'admin','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(3,'branch_manager','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(4,'accountant','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(5,'operator','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(6,'cashier','web','2026-12-30 16:50:01','2026-12-30 16:50:01'),(7,'field_staff','web','2026-12-30 16:50:01','2026-12-30 16:50:01');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salary_records`
--

DROP TABLE IF EXISTS `salary_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salary_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payroll_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `staff_profile_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned DEFAULT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `salary_month` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_salary` decimal(15,2) NOT NULL,
  `commission_bonus` decimal(15,2) NOT NULL DEFAULT '0.00',
  `deductions` decimal(15,2) NOT NULL DEFAULT '0.00',
  `net_salary` decimal(15,2) NOT NULL,
  `present_days` int unsigned NOT NULL DEFAULT '0',
  `absent_days` int unsigned NOT NULL DEFAULT '0',
  `payment_mode` enum('cash','bank') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bank',
  `payment_date` date DEFAULT NULL,
  `status` enum('draft','paid','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `remarks` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `salary_records_staff_profile_id_salary_month_unique` (`staff_profile_id`,`salary_month`),
  UNIQUE KEY `salary_records_payroll_no_unique` (`payroll_no`),
  KEY `salary_records_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `salary_records_bank_account_id_foreign` (`bank_account_id`),
  KEY `salary_records_created_by_foreign` (`created_by`),
  KEY `salary_records_branch_id_salary_month_index` (`branch_id`,`salary_month`),
  CONSTRAINT `salary_records_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `salary_records_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `salary_records_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `salary_records_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `salary_records_staff_profile_id_foreign` FOREIGN KEY (`staff_profile_id`) REFERENCES `staff_profiles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salary_records`
--

LOCK TABLES `salary_records` WRITE;
/*!40000 ALTER TABLE `salary_records` DISABLE KEYS */;
INSERT INTO `salary_records` VALUES (1,'PAY-202611-0001',5,1,40,1,'2026-11',16000.00,500.00,0.00,16500.00,26,0,'bank','2026-12-20','paid',NULL,4,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `salary_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_categories`
--

DROP TABLE IF EXISTS `service_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_categories_name_unique` (`name`),
  UNIQUE KEY `service_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_categories`
--

LOCK TABLES `service_categories` WRITE;
/*!40000 ALTER TABLE `service_categories` DISABLE KEYS */;
INSERT INTO `service_categories` VALUES (1,'Identity & Certificates','identity-certificates',NULL,1,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,'Utility & Bill Payments','utility-bill-payments',NULL,2,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,'Govt Schemes & Registration','govt-schemes-registration',NULL,3,1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(4,'Travel, Insurance & Printing','travel-insurance-printing',NULL,4,1,'2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `service_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_order_logs`
--

DROP TABLE IF EXISTS `service_order_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_order_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_order_id` bigint unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `service_order_logs_created_by_foreign` (`created_by`),
  KEY `service_order_logs_service_order_id_index` (`service_order_id`),
  CONSTRAINT `service_order_logs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_order_logs_service_order_id_foreign` FOREIGN KEY (`service_order_id`) REFERENCES `service_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_order_logs`
--

LOCK TABLES `service_order_logs` WRITE;
/*!40000 ALTER TABLE `service_order_logs` DISABLE KEYS */;
INSERT INTO `service_order_logs` VALUES (1,1,'completed','Order recorded with payment mode cash.',5,'2026-12-18 00:00:00'),(2,2,'completed','Order recorded with payment mode cash.',5,'2026-12-20 00:00:00'),(3,3,'completed','Order recorded with payment mode cash.',5,'2026-12-22 00:00:00'),(4,4,'in_progress','Order recorded with payment mode mixed.',5,'2026-12-25 00:00:00'),(5,5,'submitted','Order recorded with payment mode bank.',5,'2026-12-27 00:00:00'),(6,6,'completed','Order recorded with payment mode cash.',5,'2026-12-28 00:00:00'),(7,7,'pending','Order recorded with payment mode cash.',5,'2026-12-30 00:00:00'),(8,8,'completed','Order recorded with payment mode cash.',5,'2026-12-26 00:00:00'),(9,9,'in_progress','Order recorded with payment mode cash.',5,'2026-12-29 00:00:00'),(10,10,'pending','Order recorded with payment mode credit.',5,'2026-12-30 00:00:00');
/*!40000 ALTER TABLE `service_order_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_orders`
--

DROP TABLE IF EXISTS `service_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `service_id` bigint unsigned NOT NULL,
  `assigned_to` bigint unsigned DEFAULT NULL,
  `wallet_id` bigint unsigned DEFAULT NULL,
  `bank_account_id` bigint unsigned DEFAULT NULL,
  `financial_transaction_id` bigint unsigned DEFAULT NULL,
  `order_date` date NOT NULL,
  `expected_date` date DEFAULT NULL,
  `application_ref` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `govt_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `service_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `due_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_mode` enum('cash','bank','credit','mixed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `status` enum('pending','in_progress','submitted','completed','cancelled','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_orders_order_no_unique` (`order_no`),
  KEY `service_orders_service_id_foreign` (`service_id`),
  KEY `service_orders_wallet_id_foreign` (`wallet_id`),
  KEY `service_orders_bank_account_id_foreign` (`bank_account_id`),
  KEY `service_orders_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `service_orders_created_by_foreign` (`created_by`),
  KEY `service_orders_branch_id_order_date_index` (`branch_id`,`order_date`),
  KEY `service_orders_customer_id_status_index` (`customer_id`,`status`),
  KEY `service_orders_assigned_to_status_index` (`assigned_to`,`status`),
  CONSTRAINT `service_orders_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_orders_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_orders_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `service_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `service_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `service_orders_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `service_orders_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `service_orders_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_orders`
--

LOCK TABLES `service_orders` WRITE;
/*!40000 ALTER TABLE `service_orders` DISABLE KEYS */;
INSERT INTO `service_orders` VALUES (1,'ORD-20261218-0001',1,1,1,5,1,NULL,10,'2026-12-18','2026-12-25','ACKB71AE1A2',107.00,93.00,0.00,200.00,200.00,0.00,'cash','completed',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(2,'ORD-20261220-0001',1,2,3,5,1,NULL,11,'2026-12-20','2026-12-27','ACKEF3F5C00',30.00,70.00,0.00,100.00,100.00,0.00,'cash','completed',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(3,'ORD-20261222-0001',1,3,7,5,2,NULL,12,'2026-12-22','2026-12-23','ACK5399D5CA',0.00,20.00,0.00,20.00,20.00,0.00,'cash','completed',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(4,'ORD-20261225-0001',1,4,4,5,1,NULL,13,'2026-12-25','2027-01-01','ACK3D46D753',30.00,70.00,0.00,100.00,50.00,50.00,'mixed','in_progress',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(5,'ORD-20261227-0001',1,5,2,5,1,NULL,14,'2026-12-27','2027-01-06','ACK6FA2A33D',107.00,113.00,0.00,220.00,220.00,0.00,'bank','submitted',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,'ORD-20261228-0001',1,6,13,5,2,NULL,15,'2026-12-28','2026-12-29','ACK01734A5F',0.00,80.00,0.00,80.00,80.00,0.00,'cash','completed',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,'ORD-20261230-0001',1,7,11,5,1,NULL,16,'2026-12-30','2026-12-31','ACKB9F699AF',0.00,40.00,0.00,40.00,40.00,0.00,'cash','pending',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,'ORD-20261226-0001',2,8,1,9,3,NULL,17,'2026-12-26','2027-01-02','ACK622D4CF2',107.00,93.00,0.00,200.00,200.00,0.00,'cash','completed',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,'ORD-20261229-0001',2,9,5,9,3,NULL,18,'2026-12-29','2027-01-05','ACK5430FD9E',30.00,70.00,0.00,100.00,100.00,0.00,'cash','in_progress',NULL,5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(10,'ORD-20261230-0002',2,10,7,9,3,NULL,19,'2026-12-30','2026-12-31','ACK7AFCDE50',0.00,20.00,0.00,20.00,0.00,20.00,'credit','pending',NULL,5,'2026-12-30 16:50:05','2026-12-30 16:50:05');
/*!40000 ALTER TABLE `service_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_category_id` bigint unsigned NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `govt_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `service_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `uses_wallet` tinyint(1) NOT NULL DEFAULT '1',
  `turnaround_days` int unsigned NOT NULL DEFAULT '1',
  `required_documents` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_code_unique` (`code`),
  KEY `services_service_category_id_is_active_index` (`service_category_id`,`is_active`),
  CONSTRAINT `services_service_category_id_foreign` FOREIGN KEY (`service_category_id`) REFERENCES `service_categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,1,'PAN-NEW','New PAN Card Application',107.00,93.00,1,7,'Photo, Address Proof, DOB Proof',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,1,'PAN-COR','PAN Card Correction',107.00,113.00,1,10,'Existing PAN Copy, Correction Proof',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,1,'CERT-INC','Income Certificate',30.00,70.00,1,7,'Self Declaration, Ration Card/ID',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(4,1,'CERT-CST','Caste Certificate',30.00,70.00,1,7,'Family Proof, Self Declaration',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(5,1,'CERT-DOM','Domicile Certificate',30.00,70.00,1,7,'Address Proof, Photo',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(6,1,'VOT-UPD','Voter ID Assist / Correction',0.00,60.00,0,15,'Address Proof, Age Proof',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(7,2,'BILL-ELC','Electricity Bill Payment',0.00,20.00,1,1,'Consumer Number / Bill Copy',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(8,2,'BILL-WTR','Water / Gas Bill Payment',0.00,20.00,1,1,'Account / Customer ID',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(9,2,'MOB-RCH','Mobile / DTH Recharge',0.00,5.00,1,1,'Mobile / Subscriber ID',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(10,3,'PMK-REG','PM-Kisan Registration / KYC Assist',0.00,50.00,0,3,'Land Record, Bank Passbook',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(11,3,'AYU-CRD','Ayushman Bharat Card Print',0.00,40.00,1,1,'Family ID / Ration Card',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(12,3,'ESH-REG','e-Shram Card Registration',0.00,40.00,0,1,'Bank Account Details, Phone',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(13,4,'INS-MOT','Two-Wheeler Insurance Renewal',0.00,80.00,1,1,'RC Copy, Previous Policy',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(14,4,'TRV-RLY','Railway / Bus Ticket Assistance',0.00,40.00,1,1,'Passenger Details',1,'2026-12-30 16:50:02','2026-12-30 16:50:02'),(15,4,'DOC-PRT','Scanning, Lamination & Printing',0.00,30.00,0,1,'Original Document',1,'2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('fLljJYZAgRqUJmbtLYY06eq2AeP1hr4S1QaEev2O',NULL,'127.0.0.1','curl/8.5.0','eyJfdG9rZW4iOiJ2VW44bVlmdmV3eWo4QWlTV0laQU1pekZtYTh2d3U1d3dWVlRpZTYxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798630732),('PP7TDuZL00BoiM7ELjpV3uLnr3OS5JzbrrRNK7zy',NULL,'127.0.0.1','','eyJfdG9rZW4iOiJSZEdKYkQwN1hGZWpvYWhYTkVKbjZYMTRhcDU2alJkZ01kNWl0OU50IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798630349),('pYnNH9Lk7jV1XpnWE6DdSzXdzv9tGma6l5CxaL6y',NULL,'127.0.0.1','','eyJfdG9rZW4iOiJYSjJkbGo3UVdsZ2JCZ0RWZ2swd290M0dVYlBsRFNMVUt2WVRHa3I3IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1798631145);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_group_index` (`group`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'general','company_name','Bharat Seva CSC Kendra Network','string','Organization display name','2026-12-30 16:50:02','2026-12-30 16:50:02'),(2,'general','company_tagline','Trusted Digital Seva, Banking & Financial Services','string','Printed on receipts and headers','2026-12-30 16:50:02','2026-12-30 16:50:02'),(3,'general','company_phone','+91 98765 43210','string','Support contact phone','2026-12-30 16:50:02','2026-12-30 16:50:02'),(4,'general','company_email','info@bharatsevacsc.in','string','Support contact email','2026-12-30 16:50:02','2026-12-30 16:50:02'),(5,'general','company_address','Station Road, Main Market, Varanasi, Uttar Pradesh - 221001','string','Head office address','2026-12-30 16:50:02','2026-12-30 16:50:02'),(6,'general','company_gstin','09AABCB1234F1Z5','string','GSTIN registration number','2026-12-30 16:50:02','2026-12-30 16:50:02'),(7,'general','csc_network_id','CSC-UP-VNS-HQ001','string','Primary CSC network ID','2026-12-30 16:50:02','2026-12-30 16:50:02'),(8,'finance','currency_symbol','₹','string','Currency symbol','2026-12-30 16:50:02','2026-12-30 16:50:02'),(9,'finance','fiscal_year_start','04-01','string','Financial year start (MM-DD)','2026-12-30 16:50:02','2026-12-30 16:50:02'),(10,'finance','expense_approval_threshold','10000.00','decimal','Expenses above this amount require manager approval','2026-12-30 16:50:02','2026-12-30 16:50:02'),(11,'finance','low_wallet_threshold','2000.00','decimal','Default low wallet balance alert','2026-12-30 16:50:02','2026-12-30 16:50:02'),(12,'receipts','receipt_footer','Thank you for visiting! Keep this receipt for future reference. AEPS records are manual entries only.','string','Footer printed on receipts','2026-12-30 16:50:02','2026-12-30 16:50:02'),(13,'compliance','aeps_notice','Manual Record Keeping Only — Not live banking execution. Never store Aadhaar biometrics, PINs, or OTPs.','string','AEPS compliance notice','2026-12-30 16:50:02','2026-12-30 16:50:02');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_attendances`
--

DROP TABLE IF EXISTS `staff_attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `staff_profile_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent','half_day','leave','holiday') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'present',
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marked_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_attendances_staff_profile_id_attendance_date_unique` (`staff_profile_id`,`attendance_date`),
  KEY `staff_attendances_marked_by_foreign` (`marked_by`),
  KEY `staff_attendances_branch_id_attendance_date_index` (`branch_id`,`attendance_date`),
  CONSTRAINT `staff_attendances_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `staff_attendances_marked_by_foreign` FOREIGN KEY (`marked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `staff_attendances_staff_profile_id_foreign` FOREIGN KEY (`staff_profile_id`) REFERENCES `staff_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_attendances`
--

LOCK TABLES `staff_attendances` WRITE;
/*!40000 ALTER TABLE `staff_attendances` DISABLE KEYS */;
INSERT INTO `staff_attendances` VALUES (1,1,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(2,2,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(3,3,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(4,4,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(5,5,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(6,6,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(7,7,1,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(8,8,2,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(9,9,2,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06'),(10,10,3,'2026-12-30','present','09:30:00',NULL,NULL,3,'2026-12-30 16:50:06','2026-12-30 16:50:06');
/*!40000 ALTER TABLE `staff_attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_profiles`
--

DROP TABLE IF EXISTS `staff_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `employee_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `joining_date` date NOT NULL,
  `base_salary` decimal(15,2) NOT NULL DEFAULT '0.00',
  `commission_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `emergency_contact` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `bank_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account_last4` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','on_leave','resigned','terminated') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_profiles_user_id_unique` (`user_id`),
  UNIQUE KEY `staff_profiles_employee_code_unique` (`employee_code`),
  KEY `staff_profiles_branch_id_status_index` (`branch_id`,`status`),
  CONSTRAINT `staff_profiles_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `staff_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_profiles`
--

LOCK TABLES `staff_profiles` WRITE;
/*!40000 ALTER TABLE `staff_profiles` DISABLE KEYS */;
INSERT INTO `staff_profiles` VALUES (1,1,1,'EMP-001','Managing Director','2025-05-30',45000.00,0.00,'Family Contact','9900000001',NULL,'State Bank of India','0001','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,2,1,'EMP-002','Operations Admin','2026-01-30',35000.00,0.00,'Family Contact','9900000002',NULL,'State Bank of India','0002','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,3,1,'EMP-003','Branch Manager (HO)','2025-09-30',28000.00,0.00,'Family Contact','9900000003',NULL,'State Bank of India','0003','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(4,4,1,'EMP-004','Senior Accountant','2026-05-30',26000.00,0.00,'Family Contact','9900000004',NULL,'State Bank of India','0004','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(5,5,1,'EMP-005','CSC Operator','2026-03-30',16000.00,1.00,'Family Contact','9900000005',NULL,'State Bank of India','0005','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(6,6,1,'EMP-006','Counter Cashier','2024-12-30',15000.00,0.00,'Family Contact','9900000006',NULL,'State Bank of India','0006','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(7,7,1,'EMP-007','Field Collection Officer','2025-03-02',14000.00,2.00,'Family Contact','9900000007',NULL,'State Bank of India','0007','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(8,8,2,'EMP-008','Branch Manager (MGL)','2025-12-30',25000.00,0.00,'Family Contact','9900000008',NULL,'State Bank of India','0008','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(9,9,2,'EMP-009','CSC Operator (MGL)','2025-04-30',15000.00,1.00,'Family Contact','9900000009',NULL,'State Bank of India','0009','active','2026-12-30 16:50:03','2026-12-30 16:50:03'),(10,10,3,'EMP-010','CSC Operator (JNP)','2025-12-30',14500.00,1.00,'Family Contact','9900000010',NULL,'State Bank of India','0010','active','2026-12-30 16:50:03','2026-12-30 16:50:03');
/*!40000 ALTER TABLE `staff_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_employee_code_unique` (`employee_code`),
  KEY `users_branch_id_is_active_index` (`branch_id`,`is_active`),
  CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Rajesh Tiwari','EMP-001','superadmin@cscerp.local','9800000001','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,1,'Anita Mishra','EMP-002','admin@cscerp.local','9800000002','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,1,'Vikas Dubey','EMP-003','manager@cscerp.local','9800000003','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(4,1,'Suresh Agarwal','EMP-004','accountant@cscerp.local','9800000004','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(5,1,'Priya Singh','EMP-005','operator@cscerp.local','9800000005','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,'2026-12-30 17:09:35','127.0.0.1',NULL,'2026-12-30 16:50:03','2026-12-30 17:09:35'),(6,1,'Deepak Gupta','EMP-006','cashier@cscerp.local','9800000006','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,'2026-12-30 17:12:10','127.0.0.1',NULL,'2026-12-30 16:50:03','2026-12-30 17:12:10'),(7,1,'Manoj Yadav','EMP-007','field@cscerp.local','9800000007','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,'2026-12-30 17:11:16','127.0.0.1',NULL,'2026-12-30 16:50:03','2026-12-30 17:11:16'),(8,2,'Neha Verma','EMP-008','manager.mgl@cscerp.local','9800000008','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(9,2,'Amit Patel','EMP-009','operator.mgl@cscerp.local','9800000009','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(10,3,'Rohan Kumar','EMP-010','operator.jnp@cscerp.local','9800000010','2026-12-30 16:50:03','$2y$12$LTxTFZMXCfhUsPpKiVKzGOe2nrmU4VANNyc2iFbWvQMo2o/NhAHim',1,NULL,NULL,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallet_ledger_entries`
--

DROP TABLE IF EXISTS `wallet_ledger_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wallet_ledger_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `wallet_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `financial_transaction_id` bigint unsigned NOT NULL,
  `entry_date` date NOT NULL,
  `reference_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entry_type` enum('topup','usage','commission','refund','adjustment','reversal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `credit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `running_balance` decimal(15,2) NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wallet_ledger_entries_financial_transaction_id_foreign` (`financial_transaction_id`),
  KEY `wallet_ledger_entries_created_by_foreign` (`created_by`),
  KEY `wallet_ledger_entries_wallet_id_entry_date_id_index` (`wallet_id`,`entry_date`,`id`),
  KEY `wallet_ledger_entries_branch_id_entry_date_index` (`branch_id`,`entry_date`),
  CONSTRAINT `wallet_ledger_entries_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `wallet_ledger_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `wallet_ledger_entries_financial_transaction_id_foreign` FOREIGN KEY (`financial_transaction_id`) REFERENCES `financial_transactions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `wallet_ledger_entries_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallet_ledger_entries`
--

LOCK TABLES `wallet_ledger_entries` WRITE;
/*!40000 ALTER TABLE `wallet_ledger_entries` DISABLE KEYS */;
INSERT INTO `wallet_ledger_entries` VALUES (1,1,1,7,'2026-12-08','TXN-20261208-0001','topup',45000.00,0.00,45000.00,'Top-up via State Bank of India',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(2,2,1,8,'2026-12-08','TXN-20261208-0002','topup',20000.00,0.00,20000.00,'Top-up via State Bank of India',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(3,3,2,9,'2026-12-10','TXN-20261210-0001','topup',25000.00,0.00,25000.00,'Top-up via HDFC Bank',1,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(4,1,1,10,'2026-12-18','TXN-20261218-0001','usage',0.00,107.00,44893.00,'Govt fee for ORD-20261218-0001 (PAN-NEW)',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(5,1,1,11,'2026-12-20','TXN-20261220-0001','usage',0.00,30.00,44863.00,'Govt fee for ORD-20261220-0001 (CERT-INC)',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(6,1,1,13,'2026-12-25','TXN-20261225-0001','usage',0.00,30.00,44833.00,'Govt fee for ORD-20261225-0001 (CERT-CST)',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(7,1,1,14,'2026-12-27','TXN-20261227-0001','usage',0.00,107.00,44726.00,'Govt fee for ORD-20261227-0001 (PAN-COR)',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(8,3,2,17,'2026-12-26','TXN-20261226-0001','usage',0.00,107.00,24893.00,'Govt fee for ORD-20261226-0001 (PAN-NEW)',5,'2026-12-30 16:50:04','2026-12-30 16:50:04'),(9,3,2,18,'2026-12-29','TXN-20261229-0001','usage',0.00,30.00,24863.00,'Govt fee for ORD-20261229-0001 (CERT-DOM)',5,'2026-12-30 16:50:04','2026-12-30 16:50:04');
/*!40000 ALTER TABLE `wallet_ledger_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallets`
--

DROP TABLE IF EXISTS `wallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wallets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `account_id` bigint unsigned NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wallet_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `low_balance_threshold` decimal(15,2) NOT NULL DEFAULT '2000.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallets_wallet_code_unique` (`wallet_code`),
  KEY `wallets_account_id_foreign` (`account_id`),
  KEY `wallets_branch_id_is_active_index` (`branch_id`,`is_active`),
  CONSTRAINT `wallets_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `wallets_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallets`
--

LOCK TABLES `wallets` WRITE;
/*!40000 ALTER TABLE `wallets` DISABLE KEYS */;
INSERT INTO `wallets` VALUES (1,1,31,'CSC Digital Seva Portal','Digital Seva','WL-HO-DSC',5000.00,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(2,1,32,'Utility Recharge Wallet','BBPS / PayNearby','WL-HO-RCH',3000.00,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03'),(3,2,33,'CSC Digital Seva (MGL)','Digital Seva','WL-MGL-DSC',4000.00,1,NULL,'2026-12-30 16:50:03','2026-12-30 16:50:03');
/*!40000 ALTER TABLE `wallets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_assignment_comments`
--

DROP TABLE IF EXISTS `work_assignment_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_assignment_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `work_assignment_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_assignment_comments_user_id_foreign` (`user_id`),
  KEY `work_assignment_comments_work_assignment_id_index` (`work_assignment_id`),
  CONSTRAINT `work_assignment_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `work_assignment_comments_work_assignment_id_foreign` FOREIGN KEY (`work_assignment_id`) REFERENCES `work_assignments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_assignment_comments`
--

LOCK TABLES `work_assignment_comments` WRITE;
/*!40000 ALTER TABLE `work_assignment_comments` DISABLE KEYS */;
INSERT INTO `work_assignment_comments` VALUES (1,2,5,'Called customer; address proof copy requested for tomorrow morning.','2026-12-30 16:50:07','2026-12-30 16:50:07');
/*!40000 ALTER TABLE `work_assignment_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_assignments`
--

DROP TABLE IF EXISTS `work_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `task_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `task_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `assigned_to` bigint unsigned NOT NULL,
  `assigned_by` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `service_order_id` bigint unsigned DEFAULT NULL,
  `loan_id` bigint unsigned DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `work_assignments_task_no_unique` (`task_no`),
  KEY `work_assignments_assigned_by_foreign` (`assigned_by`),
  KEY `work_assignments_customer_id_foreign` (`customer_id`),
  KEY `work_assignments_service_order_id_foreign` (`service_order_id`),
  KEY `work_assignments_loan_id_foreign` (`loan_id`),
  KEY `work_assignments_branch_id_status_index` (`branch_id`,`status`),
  KEY `work_assignments_assigned_to_status_index` (`assigned_to`,`status`),
  KEY `work_assignments_due_date_status_index` (`due_date`,`status`),
  CONSTRAINT `work_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `work_assignments_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `work_assignments_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `work_assignments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_assignments_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_assignments_service_order_id_foreign` FOREIGN KEY (`service_order_id`) REFERENCES `service_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_assignments`
--

LOCK TABLES `work_assignments` WRITE;
/*!40000 ALTER TABLE `work_assignments` DISABLE KEYS */;
INSERT INTO `work_assignments` VALUES (1,'TSK-20261230-0001',1,'Collect overdue EMI from Mohammad Irfan','Assigned operational task: Collect overdue EMI from Mohammad Irfan. Update status upon completion.','field_collection',7,3,3,NULL,2,'high','pending','2026-12-31',NULL,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(2,'TSK-20261230-0002',1,'Complete KYC verification for Sanjay Vishwakarma','Assigned operational task: Complete KYC verification for Sanjay Vishwakarma. Update status upon completion.','kyc_verification',5,3,5,NULL,NULL,'medium','in_progress','2027-01-01',NULL,'2026-12-30 16:50:07','2026-12-30 16:50:07'),(3,'TSK-20261230-0003',1,'Deliver completed PAN Card to Ramesh Kumar Maurya','Assigned operational task: Deliver completed PAN Card to Ramesh Kumar Maurya. Update status upon completion.','document_delivery',7,3,1,NULL,NULL,'low','completed','2026-12-29','2026-12-29 16:50:07','2026-12-30 16:50:07','2026-12-30 16:50:07'),(4,'TSK-20261230-0004',1,'Deposit excess counter cash into SBI Current A/C','Assigned operational task: Deposit excess counter cash into SBI Current A/C. Update status upon completion.','bank_deposit',6,3,NULL,NULL,NULL,'urgent','pending','2026-12-30',NULL,'2026-12-30 16:50:07','2026-12-30 16:50:07');
/*!40000 ALTER TABLE `work_assignments` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30 11:46:10
