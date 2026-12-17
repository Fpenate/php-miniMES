-- MySQL dump 10.13  Distrib 8.0.21, for Win64 (x86_64)
--
-- Host: 10.0.48.209    Database: slip_production_control_db
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `ajuste_binder_lotes`
--

DROP TABLE IF EXISTS `ajuste_binder_lotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ajuste_binder_lotes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ajuste_id` int unsigned NOT NULL,
  `lote_binder_id` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_abl_ajuste_idx` (`ajuste_id`),
  KEY `fk_abl_binder_idx` (`lote_binder_id`),
  CONSTRAINT `fk_abl_ajuste` FOREIGN KEY (`ajuste_id`) REFERENCES `ajustes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_abl_binder` FOREIGN KEY (`lote_binder_id`) REFERENCES `lotes_binder` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ajuste_binder_lotes`
--

LOCK TABLES `ajuste_binder_lotes` WRITE;
/*!40000 ALTER TABLE `ajuste_binder_lotes` DISABLE KEYS */;
/*!40000 ALTER TABLE `ajuste_binder_lotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ajuste_retrabajo`
--

DROP TABLE IF EXISTS `ajuste_retrabajo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ajuste_retrabajo` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `body_id` int unsigned NOT NULL,
  `loi_inicial` decimal(6,2) NOT NULL DEFAULT '0.00',
  `lote_bcpm` varchar(50) NOT NULL,
  `cantidad_bcpm` decimal(8,2) NOT NULL,
  `peso_final` decimal(8,2) NOT NULL,
  `fecha` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_ajuste_retrabajo_body_idx` (`body_id`),
  CONSTRAINT `fk_ajuste_retrabajo_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ajuste_retrabajo`
--

LOCK TABLES `ajuste_retrabajo` WRITE;
/*!40000 ALTER TABLE `ajuste_retrabajo` DISABLE KEYS */;
/*!40000 ALTER TABLE `ajuste_retrabajo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ajuste_retrabajo_lotes`
--

DROP TABLE IF EXISTS `ajuste_retrabajo_lotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ajuste_retrabajo_lotes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `ajuste_retrabajo_id` int unsigned NOT NULL,
  `retrabajo_id` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_arl_ajuste_idx` (`ajuste_retrabajo_id`),
  KEY `fk_arl_retrabajo_idx` (`retrabajo_id`),
  CONSTRAINT `fk_arl_ajuste` FOREIGN KEY (`ajuste_retrabajo_id`) REFERENCES `ajuste_retrabajo` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_arl_retrabajo` FOREIGN KEY (`retrabajo_id`) REFERENCES `retrabajo` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ajuste_retrabajo_lotes`
--

LOCK TABLES `ajuste_retrabajo_lotes` WRITE;
/*!40000 ALTER TABLE `ajuste_retrabajo_lotes` DISABLE KEYS */;
/*!40000 ALTER TABLE `ajuste_retrabajo_lotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ajustes`
--

DROP TABLE IF EXISTS `ajustes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ajustes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slip_id` int unsigned NOT NULL,
  `fecha_ajuste` date NOT NULL,
  `loi_ajuste` decimal(6,2) NOT NULL,
  `peso_slurry` decimal(8,2) NOT NULL,
  `tipo_binder_id` int unsigned NOT NULL,
  `lod_binder` decimal(6,2) NOT NULL,
  `cantidad_binder` decimal(8,2) NOT NULL,
  `cantidad_bcpm` decimal(8,2) NOT NULL,
  `Usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_ajuste_slip_idx` (`lote_slip_id`),
  KEY `fk_ajuste_typo_binder_idx` (`tipo_binder_id`),
  CONSTRAINT `fk_ajuste_slip` FOREIGN KEY (`lote_slip_id`) REFERENCES `lotes_slip_filtrado_olla` (`id`),
  CONSTRAINT `fk_ajuste_typo_binder` FOREIGN KEY (`tipo_binder_id`) REFERENCES `cat_tipo_binder` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ajustes`
--

LOCK TABLES `ajustes` WRITE;
/*!40000 ALTER TABLE `ajustes` DISABLE KEYS */;
/*!40000 ALTER TABLE `ajustes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `calidad_final`
--

DROP TABLE IF EXISTS `calidad_final`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calidad_final` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `body_id` int unsigned NOT NULL,
  `tipo_prueba` enum('SLIP_VIRGEN','SLIP_COMBINADO','RETRABAJO') NOT NULL,
  `lote_tipo` enum('SLIP','COMBINADO','RETRABAJO') NOT NULL,
  `lote_id` int unsigned NOT NULL,
  `lod` decimal(6,2) NOT NULL,
  `loi` decimal(6,2) NOT NULL,
  `nvo` decimal(6,2) NOT NULL,
  `visc_44` decimal(6,2) NOT NULL,
  `visc_800` decimal(6,2) NOT NULL,
  `peso_total` decimal(8,2) NOT NULL,
  `liberar_asi` tinyint NOT NULL DEFAULT '0',
  `fecha_finalizacion` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_calidad_body_idx` (`body_id`),
  CONSTRAINT `fk_calidad_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calidad_final`
--

LOCK TABLES `calidad_final` WRITE;
/*!40000 ALTER TABLE `calidad_final` DISABLE KEYS */;
/*!40000 ALTER TABLE `calidad_final` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_almacenamiento`
--

DROP TABLE IF EXISTS `cat_almacenamiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_almacenamiento` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `tipo` enum('BULK_TANK','BARRIL') NOT NULL,
  `activo` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_almacenamiento`
--

LOCK TABLES `cat_almacenamiento` WRITE;
/*!40000 ALTER TABLE `cat_almacenamiento` DISABLE KEYS */;
/*!40000 ALTER TABLE `cat_almacenamiento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_body`
--

DROP TABLE IF EXISTS `cat_body`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_body` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(10) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_body`
--

LOCK TABLES `cat_body` WRITE;
/*!40000 ALTER TABLE `cat_body` DISABLE KEYS */;
INSERT INTO `cat_body` VALUES (1,'304','Body 304',1),(2,'530','Body 530',1),(3,'C6A','Body C6A',1);
/*!40000 ALTER TABLE `cat_body` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_tipo_binder`
--

DROP TABLE IF EXISTS `cat_tipo_binder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_tipo_binder` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `activo` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_tipo_binder`
--

LOCK TABLES `cat_tipo_binder` WRITE;
/*!40000 ALTER TABLE `cat_tipo_binder` DISABLE KEYS */;
/*!40000 ALTER TABLE `cat_tipo_binder` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `correlativos`
--

DROP TABLE IF EXISTS `correlativos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `correlativos` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `tipo_lote` varchar(20) NOT NULL,
  `body_id` tinyint unsigned DEFAULT NULL,
  `anio` smallint unsigned NOT NULL,
  `ultimo_numero` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_correlativo` (`tipo_lote`,`body_id`,`anio`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `correlativos`
--

LOCK TABLES `correlativos` WRITE;
/*!40000 ALTER TABLE `correlativos` DISABLE KEYS */;
INSERT INTO `correlativos` VALUES (1,'ZEPHRYM',0,26,2),(2,'SLURRY',1,26,5),(3,'SLURRY',2,26,1),(4,'SLURRY',3,26,2);
/*!40000 ALTER TABLE `correlativos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `entrega_bu`
--

DROP TABLE IF EXISTS `entrega_bu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `entrega_bu` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `body_id` int unsigned NOT NULL,
  `lote_tipo` enum('SLIP','COMBINADO','RETRABAJO') NOT NULL,
  `lote_id` int unsigned NOT NULL,
  `peso_total` decimal(8,2) NOT NULL,
  `numero_bink_tank` int unsigned NOT NULL,
  `loi` int unsigned NOT NULL,
  `fecha` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) DEFAULT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_entrega_body_idx` (`body_id`),
  CONSTRAINT `fk_entrega_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `entrega_bu`
--

LOCK TABLES `entrega_bu` WRITE;
/*!40000 ALTER TABLE `entrega_bu` DISABLE KEYS */;
/*!40000 ALTER TABLE `entrega_bu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lote_combinado_slip`
--

DROP TABLE IF EXISTS `lote_combinado_slip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lote_combinado_slip` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_combinado_id` int unsigned NOT NULL,
  `lote_slip_id` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_lcs_combinado_idx` (`lote_combinado_id`),
  KEY `fk_lcs_slip_idx` (`lote_slip_id`),
  CONSTRAINT `fk_lcs_combinado` FOREIGN KEY (`lote_combinado_id`) REFERENCES `lotes_combinados` (`id`),
  CONSTRAINT `fk_lcs_slip` FOREIGN KEY (`lote_slip_id`) REFERENCES `lotes_slip_filtrado_olla` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lote_combinado_slip`
--

LOCK TABLES `lote_combinado_slip` WRITE;
/*!40000 ALTER TABLE `lote_combinado_slip` DISABLE KEYS */;
/*!40000 ALTER TABLE `lote_combinado_slip` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lote_slip_slurry`
--

DROP TABLE IF EXISTS `lote_slip_slurry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lote_slip_slurry` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lotes_slip_filtrado_olla_id` int unsigned NOT NULL,
  `lotes_slurry_id` int unsigned NOT NULL,
  `peso_filtrado` decimal(8,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slip_slurry` (`lotes_slip_filtrado_olla_id`,`lotes_slurry_id`),
  KEY `fk_lote_slip_slurry_lotes_slip_filtrado_olla1_idx` (`lotes_slip_filtrado_olla_id`),
  KEY `fk_lote_slip_slurry_lotes_slurry1_idx` (`lotes_slurry_id`),
  CONSTRAINT `fk_lote_slip` FOREIGN KEY (`lotes_slip_filtrado_olla_id`) REFERENCES `lotes_slip_filtrado_olla` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lote_slurry` FOREIGN KEY (`lotes_slurry_id`) REFERENCES `lotes_slurry` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lote_slip_slurry`
--

LOCK TABLES `lote_slip_slurry` WRITE;
/*!40000 ALTER TABLE `lote_slip_slurry` DISABLE KEYS */;
/*!40000 ALTER TABLE `lote_slip_slurry` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lotes_binder`
--

DROP TABLE IF EXISTS `lotes_binder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lotes_binder` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_binder` varchar(30) NOT NULL,
  `tipo_binder_id` int unsigned NOT NULL,
  `lote_polvo_binder` varchar(50) NOT NULL,
  `lote_bcpm` varchar(50) NOT NULL,
  `lod` decimal(6,2) NOT NULL,
  `visc_10` decimal(6,2) NOT NULL,
  `visc_100` decimal(6,2) NOT NULL,
  `fecha` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lote_binder` (`lote_binder`),
  KEY `fk_binder_tipo` (`tipo_binder_id`),
  CONSTRAINT `fk_binder_tipo` FOREIGN KEY (`tipo_binder_id`) REFERENCES `cat_tipo_binder` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lotes_binder`
--

LOCK TABLES `lotes_binder` WRITE;
/*!40000 ALTER TABLE `lotes_binder` DISABLE KEYS */;
/*!40000 ALTER TABLE `lotes_binder` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lotes_combinados`
--

DROP TABLE IF EXISTS `lotes_combinados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lotes_combinados` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_combinado` varchar(20) NOT NULL,
  `body_id` int unsigned NOT NULL,
  `destino` enum('BULK_TANK','BARRIL') NOT NULL,
  `almacenamiento_id` int unsigned NOT NULL,
  `cerrar_bulk_tank` tinyint NOT NULL DEFAULT '0',
  `fecha_cierre` date DEFAULT NULL,
  `fecha_listo` date DEFAULT NULL,
  `estado` enum('LLENANDO','RECIRCULACION','LISTO') NOT NULL DEFAULT 'LLENANDO',
  `fecha` date DEFAULT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lote_combinado_UNIQUE` (`lote_combinado`),
  KEY `fk_cob_body_idx` (`body_id`) /*!80000 INVISIBLE */,
  KEY `fk_comb_almac_idx` (`almacenamiento_id`),
  KEY `idx_comb_estado` (`estado`) /*!80000 INVISIBLE */,
  KEY `idxcombinado_fecha_listo` (`fecha_listo`),
  CONSTRAINT `fk_comb_almac` FOREIGN KEY (`almacenamiento_id`) REFERENCES `cat_almacenamiento` (`id`),
  CONSTRAINT `fk_comb_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lotes_combinados`
--

LOCK TABLES `lotes_combinados` WRITE;
/*!40000 ALTER TABLE `lotes_combinados` DISABLE KEYS */;
/*!40000 ALTER TABLE `lotes_combinados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lotes_slip_filtrado_olla`
--

DROP TABLE IF EXISTS `lotes_slip_filtrado_olla`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lotes_slip_filtrado_olla` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slip` varchar(25) NOT NULL,
  `body_id` int unsigned NOT NULL,
  `es_combinado` tinyint NOT NULL DEFAULT '0',
  `peso_filtrado_total` decimal(8,2) NOT NULL,
  `estado` enum('ACTIVO','EN_AJUSTE','AJUSTADO','EN_RECIRCULACION','LISTO') NOT NULL DEFAULT 'ACTIVO',
  `fecha` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lote_slip_UNIQUE` (`lote_slip`),
  KEY `fk_slip_body_idx` (`body_id`) /*!80000 INVISIBLE */,
  KEY `idx_slip_estado` (`estado`),
  KEY `idx_slip_body_estado` (`body_id`,`estado`),
  CONSTRAINT `fk_slip_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lotes_slip_filtrado_olla`
--

LOCK TABLES `lotes_slip_filtrado_olla` WRITE;
/*!40000 ALTER TABLE `lotes_slip_filtrado_olla` DISABLE KEYS */;
INSERT INTO `lotes_slip_filtrado_olla` VALUES (1,'304-26-0003',1,1,10.00,'ACTIVO','2026-11-26','fernando.penate','61999','2026-11-26 22:22:33'),(2,'304-26-0002',1,1,15.00,'ACTIVO','2026-11-26','fernando.penate','61999','2026-11-26 22:22:33');
/*!40000 ALTER TABLE `lotes_slip_filtrado_olla` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lotes_slurry`
--

DROP TABLE IF EXISTS `lotes_slurry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lotes_slurry` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slurry` varchar(45) NOT NULL,
  `body_id` int unsigned NOT NULL,
  `generacion` tinyint unsigned NOT NULL,
  `lote_bcpm` varchar(50) NOT NULL,
  `lote_zephrym_id` int unsigned DEFAULT NULL,
  `lotes_ceramica` varchar(200) NOT NULL,
  `lotes_glasfrit` varchar(200) NOT NULL,
  `lote_y2o3` varchar(50) DEFAULT NULL,
  `lote_baco3` varchar(50) DEFAULT NULL,
  `lote_mgo` varchar(50) DEFAULT NULL,
  `lote_mnco3` varchar(50) DEFAULT NULL,
  `estado` enum('ACTIVO','MOLIENDA','PROCESADO','FILTRADO') NOT NULL DEFAULT 'ACTIVO',
  `fecha` date NOT NULL,
  `turno` enum('T1','T2','T3','T4') NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lote_slurry_UNIQUE` (`lote_slurry`),
  KEY `fk_slurry_body_idx` (`body_id`),
  KEY `fk_slurryzephrym_idx` (`lote_zephrym_id`),
  CONSTRAINT `fk_slurry_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_slurryzephrym` FOREIGN KEY (`lote_zephrym_id`) REFERENCES `lotes_zephrym` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lotes_slurry`
--

LOCK TABLES `lotes_slurry` WRITE;
/*!40000 ALTER TABLE `lotes_slurry` DISABLE KEYS */;
INSERT INTO `lotes_slurry` VALUES (1,'304-26-0001',1,55,'1111111111',1,'5555555','7777777777','YS-RO-P3000','007H9998','10-4-458','107K2587','PROCESADO','2026-11-17','T2','fernando.penate','61999','2026-11-17 20:46:22'),(2,'530-26-0001',2,99,'31135896',1,'5555555','GLAS FRIT 2','25252525','23232323','21212121','20202020','PROCESADO','2026-11-17','T2','fernando.penate','61999','2026-11-17 20:48:58'),(3,'C6A-26-0001',3,99,'31135896',1,'5555555','GLAS FRIT 2','25252525','23232323','21212121','20202020','PROCESADO','2026-11-17','T2','fernando.penate','61999','2026-11-17 21:20:25'),(4,'304-26-0002',1,99,'31135896',1,'5555555','GLAS FRIT 2','25252525','23232323','21212121','20202020','PROCESADO','2026-11-24','T2','fernando.penate','61999','2026-11-24 15:38:45'),(5,'304-26-0003',1,99,'31135896',1,'5555555','GLAS FRIT 2','25252525','23232323','21212121','20202020','PROCESADO','2026-11-24','T2','fernando.penate','61999','2026-11-24 22:08:39'),(6,'304-26-0004',1,99,'31135896',1,'5555555','GLAS FRIT 2','25252525','23232323','21212121','20202020','MOLIENDA','2026-11-24','T2','fernando.penate','61999','2026-11-24 22:10:22'),(7,'304-26-0005',1,99,'31135896',1,'5555555','GLAS FRIT 2','25252525','23232323','21212121','20202020','MOLIENDA','2026-11-24','T2','fernando.penate','61999','2026-11-24 22:22:32'),(8,'C6A-26-0002',3,99,'31135896',2,'5555555, 5555555','GLAS FRIT 2, GLAS FRIT 3','25252525','23232323','21212121','20202020','MOLIENDA','2026-11-26','T2','fernando.penate','61999','2026-11-26 17:43:07');
/*!40000 ALTER TABLE `lotes_slurry` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lotes_zephrym`
--

DROP TABLE IF EXISTS `lotes_zephrym`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lotes_zephrym` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_zephrym` varchar(20) NOT NULL,
  `lote_bcpm` varchar(50) NOT NULL,
  `lote_hypermer_mp` varchar(50) NOT NULL,
  `lod` decimal(6,2) NOT NULL,
  `visc_44` decimal(6,2) NOT NULL,
  `visc_800` decimal(6,2) NOT NULL,
  `fecha` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lote_zephrym` (`lote_zephrym`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lotes_zephrym`
--

LOCK TABLES `lotes_zephrym` WRITE;
/*!40000 ALTER TABLE `lotes_zephrym` DISABLE KEYS */;
INSERT INTO `lotes_zephrym` VALUES (1,'26-0001','14145','LOT445',145.00,100.00,200.00,'2026-11-17','fernando.penate','61999','2026-11-17 20:46:00','2026-11-17 20:46:00'),(2,'26-0002','1321654687654','15',51.00,15.00,51.00,'2026-11-26','fernando.penate','61999','2026-11-26 15:39:50','2026-11-26 15:39:50');
/*!40000 ALTER TABLE `lotes_zephrym` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `molienda_slurry`
--

DROP TABLE IF EXISTS `molienda_slurry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `molienda_slurry` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slurry_id` int unsigned NOT NULL,
  `tipo_molino` enum('NETZSCH','SWECO') NOT NULL,
  `fecha_inicio` date NOT NULL,
  `psa_d50_inicial` decimal(6,4) NOT NULL,
  `psa_d10_inicial` decimal(6,4) NOT NULL,
  `psa_d90_inicial` decimal(6,4) NOT NULL,
  `loi_inicial` decimal(6,2) NOT NULL,
  `rpm_bomba` smallint unsigned DEFAULT NULL,
  `rpm_agitador` smallint unsigned DEFAULT NULL,
  `temperatura` decimal(6,2) DEFAULT NULL,
  `presion` decimal(6,2) DEFAULT NULL,
  `potencia` decimal(6,2) DEFAULT NULL,
  `tiempo_llenado_jarra` decimal(6,2) DEFAULT NULL,
  `flujo` decimal(10,8) DEFAULT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_molienda_slurry_idx` (`lote_slurry_id`),
  CONSTRAINT `fk_molienda_slurry` FOREIGN KEY (`lote_slurry_id`) REFERENCES `lotes_slurry` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `molienda_slurry`
--

LOCK TABLES `molienda_slurry` WRITE;
/*!40000 ALTER TABLE `molienda_slurry` DISABLE KEYS */;
INSERT INTO `molienda_slurry` VALUES (1,1,'NETZSCH','2026-11-17',10.0000,10.0000,10.0000,10.00,10,10,10.00,10.00,10.00,10.00,0.10000000,'fernando.penate','61999','2026-11-17 20:47:31'),(2,2,'SWECO','2026-11-17',20.0000,20.0000,20.0000,20.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'fernando.penate','61999','2026-11-17 20:57:37'),(3,3,'NETZSCH','2026-11-23',10.0000,10.0000,10.0000,10.00,10,10,1.00,1.00,10.00,10.00,0.10000000,'fernando.penate','61999','2026-11-23 15:55:25'),(4,4,'NETZSCH','2026-11-24',50.0000,50.0000,50.0000,50.00,50,50,5.00,50.00,50.00,50.00,0.02000000,'fernando.penate','61999','2026-11-24 15:39:27'),(5,5,'NETZSCH','2026-11-24',1.0000,1.0000,1.0000,1.00,1,1,1.00,1.00,1.00,1.00,1.00000000,'fernando.penate','61999','2026-11-24 22:08:59'),(6,6,'NETZSCH','2026-11-24',1.0000,1.0000,1.0000,10.00,15,15,15.22,1.10,1.58,41.00,0.02439024,'fernando.penate','61999','2026-11-24 22:11:09'),(7,7,'NETZSCH','2026-11-24',1.0001,0.0011,0.1111,1.00,10,15,18.00,12.50,1.50,1.51,0.66225166,'fernando.penate','61999','2026-11-24 22:25:25'),(8,8,'SWECO','2026-11-26',50.0000,50.0000,50.0000,50.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'fernando.penate','61999','2026-11-26 17:43:46');
/*!40000 ALTER TABLE `molienda_slurry` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resultados_psa`
--

DROP TABLE IF EXISTS `resultados_psa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resultados_psa` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slurry_id` int unsigned NOT NULL,
  `fecha_pruebas` date NOT NULL,
  `horas` tinyint unsigned NOT NULL,
  `minutos` tinyint NOT NULL,
  `tiempo_molido` decimal(6,2) NOT NULL,
  `psa_d50_final` decimal(6,4) NOT NULL,
  `psa_d10_final` decimal(6,4) NOT NULL,
  `psa_d90_final` decimal(6,4) NOT NULL,
  `spam` decimal(6,4) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_psa_slurry_idx` (`lote_slurry_id`),
  CONSTRAINT `fk_psa_slurry` FOREIGN KEY (`lote_slurry_id`) REFERENCES `lotes_slurry` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resultados_psa`
--

LOCK TABLES `resultados_psa` WRITE;
/*!40000 ALTER TABLE `resultados_psa` DISABLE KEYS */;
INSERT INTO `resultados_psa` VALUES (1,1,'2026-11-18',2,30,32.00,1.0505,1.5050,0.5050,-1.0000,'fernando.penate','2026-11-18 22:17:23'),(2,1,'2026-11-18',2,50,52.00,2.5050,0.5050,5.5050,5.0000,'fernando.penate','2026-11-18 22:19:40'),(3,1,'2026-11-19',3,30,3.50,4.0000,1.0000,5.0000,4.0000,'fernando.penate','2026-11-19 15:38:57'),(4,2,'2026-11-19',4,45,4.75,1.0000,1.0000,3.0000,2.0000,'fernando.penate','2026-11-19 15:41:29'),(5,1,'2026-11-19',5,55,5.92,1.0000,1.0000,3.0000,2.0000,'fernando.penate','2026-11-19 15:48:49'),(6,1,'2026-11-19',7,55,7.55,1.0000,3.0000,1.0000,-2.0000,'fernando.penate','2026-11-19 15:52:50'),(7,1,'2026-11-19',5,60,6.00,1.0000,1.0000,3.0000,2.0000,'fernando.penate','2026-11-19 15:54:45'),(10,1,'2026-11-20',4,40,4.67,2.0000,3.0000,1.0000,-2.0000,'fernando.penate','2026-11-20 16:13:36'),(15,2,'2026-11-20',8,45,8.75,3.0000,2.0000,1.0000,-1.0000,'fernando.penate','2026-11-20 16:39:37'),(16,4,'2026-11-24',10,10,10.17,10.0000,10.0000,10.0000,0.0000,'fernando.penate','2026-11-24 15:39:46'),(17,3,'2026-11-26',10,10,10.17,10.0000,10.0000,10.0000,0.0000,'fernando.penate','2026-11-26 17:45:28'),(18,5,'2026-11-26',10,1,10.02,1.0000,1.0000,10.0000,9.0000,'fernando.penate','2026-11-26 19:26:33');
/*!40000 ALTER TABLE `resultados_psa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retrabajo`
--

DROP TABLE IF EXISTS `retrabajo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `retrabajo` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_retrabajo` varchar(20) NOT NULL,
  `body_id` int unsigned NOT NULL,
  `peso_total` decimal(8,2) NOT NULL DEFAULT '0.00',
  `estado` enum('ACTIVO','EN_AJUSTE','AJUSTADO') NOT NULL DEFAULT 'ACTIVO',
  `fecha` date NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lote_retrabajo_UNIQUE` (`lote_retrabajo`),
  KEY `fk_retrabajo_body_idx` (`body_id`),
  KEY `idx_retrabajo_estado` (`estado`),
  CONSTRAINT `fk_retrabajo_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retrabajo`
--

LOCK TABLES `retrabajo` WRITE;
/*!40000 ALTER TABLE `retrabajo` DISABLE KEYS */;
/*!40000 ALTER TABLE `retrabajo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retrabajo_ollas`
--

DROP TABLE IF EXISTS `retrabajo_ollas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `retrabajo_ollas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `retrabajo_id` int unsigned NOT NULL,
  `numero_olla` int unsigned NOT NULL,
  `peso` decimal(8,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ollas_retrabajo_idx` (`retrabajo_id`),
  CONSTRAINT `fk_ollas_retrabajo` FOREIGN KEY (`retrabajo_id`) REFERENCES `retrabajo` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retrabajo_ollas`
--

LOCK TABLES `retrabajo_ollas` WRITE;
/*!40000 ALTER TABLE `retrabajo_ollas` DISABLE KEYS */;
/*!40000 ALTER TABLE `retrabajo_ollas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slurry_ceramica`
--

DROP TABLE IF EXISTS `slurry_ceramica`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `slurry_ceramica` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slurry_id` int unsigned NOT NULL,
  `orden` tinyint unsigned NOT NULL,
  `lote_ceramica` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ceramica_orden` (`lote_slurry_id`,`orden`),
  KEY `fk_ceramica_slurry_idx` (`lote_slurry_id`),
  CONSTRAINT `fk_ceramica_slurry` FOREIGN KEY (`lote_slurry_id`) REFERENCES `lotes_slurry` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slurry_ceramica`
--

LOCK TABLES `slurry_ceramica` WRITE;
/*!40000 ALTER TABLE `slurry_ceramica` DISABLE KEYS */;
/*!40000 ALTER TABLE `slurry_ceramica` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slurry_glasfrit`
--

DROP TABLE IF EXISTS `slurry_glasfrit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `slurry_glasfrit` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lote_slurry_id` int unsigned NOT NULL,
  `orden` tinyint unsigned NOT NULL,
  `lote_glasfrit` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_glasfrit_orden` (`lote_slurry_id`,`orden`),
  KEY `fk_glasfrit_slurry_idx` (`lote_slurry_id`),
  CONSTRAINT `fk_glasfrit_slurry` FOREIGN KEY (`lote_slurry_id`) REFERENCES `lotes_slurry` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slurry_glasfrit`
--

LOCK TABLES `slurry_glasfrit` WRITE;
/*!40000 ALTER TABLE `slurry_glasfrit` DISABLE KEYS */;
/*!40000 ALTER TABLE `slurry_glasfrit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitud_buildup`
--

DROP TABLE IF EXISTS `solicitud_buildup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitud_buildup` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `turno` enum('T1','T2','T3','T4') NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `badge` varchar(10) NOT NULL,
  `create_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitud_buildup`
--

LOCK TABLES `solicitud_buildup` WRITE;
/*!40000 ALTER TABLE `solicitud_buildup` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitud_buildup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitud_buildup_detalle`
--

DROP TABLE IF EXISTS `solicitud_buildup_detalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitud_buildup_detalle` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `solicitud_id` int unsigned NOT NULL,
  `body_id` int unsigned NOT NULL,
  `generacion` int unsigned NOT NULL,
  `cantidad_bink_tanks` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_solbu_solicitud_idx` (`solicitud_id`),
  KEY `fk_soldbu_body_idx` (`body_id`),
  CONSTRAINT `fk_solbu_solicitud` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitud_buildup` (`id`),
  CONSTRAINT `fk_soldbu_body` FOREIGN KEY (`body_id`) REFERENCES `cat_body` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitud_buildup_detalle`
--

LOCK TABLES `solicitud_buildup_detalle` WRITE;
/*!40000 ALTER TABLE `solicitud_buildup_detalle` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitud_buildup_detalle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'slip_production_control_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 16:34:05
