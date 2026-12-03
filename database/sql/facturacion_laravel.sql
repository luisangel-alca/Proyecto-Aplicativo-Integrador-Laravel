-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: facturacion_laravel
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
-- Current Database: `facturacion_laravel`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `facturacion_laravel` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `facturacion_laravel`;

--
-- Table structure for table `articulos`
--

DROP TABLE IF EXISTS `articulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articulos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `tipo_articulo_id` bigint(20) unsigned NOT NULL,
  `proveedor_id` bigint(20) unsigned NOT NULL,
  `precio_costo` decimal(10,2) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `stock_minimo` int(10) unsigned NOT NULL DEFAULT 5,
  `fecha_ingreso` date NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articulos_codigo_unique` (`codigo`),
  KEY `articulos_tipo_articulo_id_foreign` (`tipo_articulo_id`),
  KEY `articulos_proveedor_id_foreign` (`proveedor_id`),
  CONSTRAINT `articulos_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`),
  CONSTRAINT `articulos_tipo_articulo_id_foreign` FOREIGN KEY (`tipo_articulo_id`) REFERENCES `tipos_articulo` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articulos`
--

LOCK TABLES `articulos` WRITE;
/*!40000 ALTER TABLE `articulos` DISABLE KEYS */;
INSERT INTO `articulos` VALUES (1,'ABA-001','Arroz extra Costeño 5 kg',1,5,18.50,22.90,47,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-20 16:45:00',NULL),(2,'ABA-002','Aceite vegetal Primor 900 ml',1,1,7.80,9.50,66,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-21 00:31:00',NULL),(3,'ABA-003','Fideo spaghetti Don Vittorio 500 g',1,1,2.60,3.40,105,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-17 19:31:00',NULL),(4,'ABA-004','Azúcar rubia Cartavio 1 kg',1,5,3.40,4.20,84,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-24 18:15:00',NULL),(5,'ABA-005','Atún Florida en trozos 170 g',1,5,4.80,6.20,4,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(6,'BEB-001','Gaseosa Inca Kola 1.5 L',2,3,4.90,6.50,61,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-04 14:34:00',NULL),(7,'BEB-002','Gaseosa Coca-Cola 1.5 L',2,3,4.90,6.50,49,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-21 00:31:00',NULL),(8,'BEB-003','Agua San Luis sin gas 625 ml',2,3,1.10,1.80,140,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-22 13:53:00',NULL),(9,'LAC-001','Leche evaporada Gloria 400 g',5,2,3.30,4.10,194,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-04 14:34:00',NULL),(10,'LAC-002','Yogurt Gloria fresa 1 kg',5,2,5.60,7.20,3,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(11,'LAC-003','Mantequilla Gloria 200 g',5,2,6.10,7.90,27,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-24 18:15:00',NULL),(12,'LIM-001','Detergente Bolívar 2.6 kg',3,1,24.00,29.90,12,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-22 13:53:00',NULL),(13,'LIM-002','Lejía Clorox 1 L',3,5,3.20,4.50,24,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-29 23:59:00',NULL),(14,'LIM-003','Lavavajilla Ayudín 900 g',3,1,6.30,8.20,2,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(15,'CUI-001','Shampoo Head & Shoulders 375 ml',4,4,15.20,19.90,19,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-20 16:45:00',NULL),(16,'CUI-002','Pasta dental Oral-B 75 ml',4,4,4.10,5.50,38,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-21 00:31:00',NULL),(17,'CUI-003','Jabón Protex 3 unidades',4,4,7.40,9.80,28,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(18,'SNA-001','Galletas Soda Field 6 unidades',6,1,2.90,3.80,81,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-20 16:45:00',NULL),(19,'SNA-002','Papas Lay\'s clásicas 150 g',6,5,5.20,6.90,43,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-24 18:15:00',NULL),(20,'OFI-001','Cuaderno A4 cuadriculado 100 hojas',7,5,4.50,6.00,52,5,'2026-10-24',NULL,'2026-12-03 05:29:53','2026-11-22 13:53:00',NULL);
/*!40000 ALTER TABLE `articulos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('sistema-de-facturacion-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:28:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"dashboard.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"clientes.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:14:\"clientes.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:15:\"clientes.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:17:\"clientes.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"proveedores.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:17:\"proveedores.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:18:\"proveedores.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:20:\"proveedores.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:13:\"articulos.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:15:\"articulos.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:16:\"articulos.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:18:\"articulos.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:20:\"articulos.ver-costos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:14:\"inventario.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:21:\"inventario.actualizar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:12:\"facturas.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:18:\"facturas.ver-todas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:14:\"facturas.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:15:\"facturas.anular\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:16:\"devoluciones.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:18:\"devoluciones.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:15:\"reportes.ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:19:\"reportes.inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:17:\"reportes.exportar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:19:\"catalogos.gestionar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:18:\"usuarios.gestionar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:15:\"roles.gestionar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"Administrador\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:8:\"Vendedor\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:10:\"Almacenero\";s:1:\"c\";s:3:\"web\";}}}',1796362378);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `ciudades`
--

DROP TABLE IF EXISTS `ciudades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ciudades` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ciudades_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ciudades`
--

LOCK TABLES `ciudades` WRITE;
/*!40000 ALTER TABLE `ciudades` DISABLE KEYS */;
INSERT INTO `ciudades` VALUES (1,'Arequipa','2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'Lima','2026-12-03 05:29:52','2026-12-03 05:29:52'),(3,'Cusco','2026-12-03 05:29:52','2026-12-03 05:29:52'),(4,'Puno','2026-12-03 05:29:52','2026-12-03 05:29:52'),(5,'Tacna','2026-12-03 05:29:52','2026-12-03 05:29:52'),(6,'Moquegua','2026-12-03 05:29:52','2026-12-03 05:29:52'),(7,'Juliaca','2026-12-03 05:29:52','2026-12-03 05:29:52'),(8,'Camaná','2026-12-03 05:29:52','2026-12-03 05:29:52'),(9,'Mollendo','2026-12-03 05:29:52','2026-12-03 05:29:52'),(10,'Ica','2026-12-03 05:29:52','2026-12-03 05:29:52');
/*!40000 ALTER TABLE `ciudades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clientes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tipo_documento_id` bigint(20) unsigned NOT NULL,
  `numero_documento` varchar(15) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `ciudad_id` bigint(20) unsigned NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clientes_tipo_documento_id_numero_documento_unique` (`tipo_documento_id`,`numero_documento`),
  KEY `clientes_ciudad_id_foreign` (`ciudad_id`),
  CONSTRAINT `clientes_ciudad_id_foreign` FOREIGN KEY (`ciudad_id`) REFERENCES `ciudades` (`id`),
  CONSTRAINT `clientes_tipo_documento_id_foreign` FOREIGN KEY (`tipo_documento_id`) REFERENCES `tipos_documento` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (1,1,'45781236','María Elena','Quispe Mamani','Calle Mercaderes 372',1,'995510803',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(2,1,'70123456','José Luis','Huamán Ccori','Calle Mercaderes 377',1,'915301132',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(3,1,'41237895','Rosa Angélica','Flores Condori','Calle Mercaderes 629',1,'928725153',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(4,1,'72589631','Carlos Alberto','Pari Apaza','Calle Mercaderes 709',1,'965331652',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(5,1,'46985213','Lucía Fernanda','Medina Torres','Calle Mercaderes 469',1,'913773524',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(6,2,'20601234567','Bodega San Martín E.I.R.L.',NULL,'Calle Mercaderes 259',1,'958441890',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(7,2,'20456789123','Minimarket La Económica S.A.C.',NULL,'Calle Mercaderes 706',1,'925055403',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(8,2,'10457812369','Ramos Ticona Juan Pablo',NULL,'Calle Mercaderes 327',1,'957151165',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(9,1,'73214569','Ana Sofía','Vargas Llerena','Calle Mercaderes 581',1,'966541232',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(10,1,'00000000','Cliente','Varios','Calle Mercaderes 637',1,'920036424',NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53',NULL);
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_facturas`
--

DROP TABLE IF EXISTS `detalle_facturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalle_facturas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `factura_id` bigint(20) unsigned NOT NULL,
  `articulo_id` bigint(20) unsigned NOT NULL,
  `cantidad` int(10) unsigned NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `cantidad_devuelta` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `detalle_facturas_factura_id_articulo_id_unique` (`factura_id`,`articulo_id`),
  KEY `detalle_facturas_articulo_id_foreign` (`articulo_id`),
  CONSTRAINT `detalle_facturas_articulo_id_foreign` FOREIGN KEY (`articulo_id`) REFERENCES `articulos` (`id`),
  CONSTRAINT `detalle_facturas_factura_id_foreign` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_facturas`
--

LOCK TABLES `detalle_facturas` WRITE;
/*!40000 ALTER TABLE `detalle_facturas` DISABLE KEYS */;
INSERT INTO `detalle_facturas` VALUES (1,1,6,4,6.50,26.00,0,'2026-11-30 19:48:00','2026-11-30 19:48:00'),(2,1,16,1,5.50,5.50,0,'2026-11-30 19:48:00','2026-11-30 19:48:00'),(3,1,18,3,3.80,11.40,0,'2026-11-30 19:48:00','2026-11-30 19:48:00'),(4,2,1,2,22.90,45.80,0,'2026-11-29 15:27:00','2026-11-29 15:27:00'),(5,2,9,2,4.10,8.20,0,'2026-11-29 15:27:00','2026-11-29 15:27:00'),(6,3,4,1,4.20,4.20,0,'2026-12-01 00:39:00','2026-12-01 00:39:00'),(7,3,18,4,3.80,15.20,0,'2026-12-01 00:39:00','2026-12-01 00:39:00'),(8,3,19,3,6.90,20.70,0,'2026-12-01 00:39:00','2026-12-01 00:39:00'),(9,4,19,3,6.90,20.70,0,'2026-11-19 17:09:00','2026-11-19 17:09:00'),(10,5,7,3,6.50,19.50,0,'2026-11-14 16:35:00','2026-11-14 16:35:00'),(11,5,11,3,7.90,23.70,0,'2026-11-14 16:35:00','2026-11-14 16:35:00'),(12,5,12,3,29.90,89.70,0,'2026-11-14 16:35:00','2026-11-14 16:35:00'),(13,5,15,2,19.90,39.80,0,'2026-11-14 16:35:00','2026-11-14 16:35:00'),(14,6,15,1,19.90,19.90,0,'2026-11-09 22:37:00','2026-11-09 22:37:00'),(15,6,16,2,5.50,11.00,0,'2026-11-09 22:37:00','2026-11-09 22:37:00'),(16,7,2,4,9.50,38.00,0,'2026-12-01 23:51:00','2026-12-01 23:51:00'),(17,7,8,1,1.80,1.80,0,'2026-12-01 23:51:00','2026-12-01 23:51:00'),(18,7,15,2,19.90,39.80,0,'2026-12-01 23:51:00','2026-12-01 23:51:00'),(19,7,18,1,3.80,3.80,0,'2026-12-01 23:51:00','2026-12-01 23:51:00'),(20,8,1,3,22.90,68.70,0,'2026-11-22 17:26:00','2026-11-22 17:26:00'),(21,8,11,2,7.90,15.80,0,'2026-11-22 17:26:00','2026-11-22 17:26:00'),(22,9,2,4,9.50,38.00,0,'2026-11-15 15:49:00','2026-11-15 15:49:00'),(23,9,7,2,6.50,13.00,0,'2026-11-15 15:49:00','2026-11-15 15:49:00'),(24,9,8,4,1.80,7.20,0,'2026-11-15 15:49:00','2026-11-15 15:49:00'),(25,10,3,4,3.40,13.60,0,'2026-11-19 20:43:00','2026-11-19 20:43:00'),(26,11,6,1,6.50,6.50,0,'2026-12-02 17:58:00','2026-12-02 17:58:00'),(27,11,12,4,29.90,119.60,0,'2026-12-02 17:58:00','2026-12-02 17:58:00'),(28,11,20,1,6.00,6.00,0,'2026-12-02 17:58:00','2026-12-02 17:58:00'),(29,12,2,2,9.50,19.00,0,'2026-11-04 14:34:00','2026-11-04 14:34:00'),(30,12,6,4,6.50,26.00,0,'2026-11-04 14:34:00','2026-11-04 14:34:00'),(31,12,9,4,4.10,16.40,0,'2026-11-04 14:34:00','2026-11-04 14:34:00'),(32,12,18,4,3.80,15.20,0,'2026-11-04 14:34:00','2026-11-04 14:34:00'),(33,13,12,2,29.90,59.80,0,'2026-11-05 13:42:00','2026-11-05 13:42:00'),(34,13,13,2,4.50,9.00,0,'2026-11-05 13:42:00','2026-11-05 13:42:00'),(35,13,20,4,6.00,24.00,0,'2026-11-05 13:42:00','2026-11-05 13:42:00'),(36,14,1,3,22.90,68.70,0,'2026-12-01 18:53:00','2026-12-01 18:53:00'),(37,14,7,4,6.50,26.00,0,'2026-12-01 18:53:00','2026-12-01 18:53:00'),(38,14,16,1,5.50,5.50,0,'2026-12-01 18:53:00','2026-12-01 18:53:00'),(39,14,18,2,3.80,7.60,0,'2026-12-01 18:53:00','2026-12-01 18:53:00'),(40,15,3,4,3.40,13.60,0,'2026-11-13 21:56:00','2026-11-13 21:56:00'),(41,15,4,3,4.20,12.60,0,'2026-11-13 21:56:00','2026-11-13 21:56:00'),(42,15,13,1,4.50,4.50,0,'2026-11-13 21:56:00','2026-11-13 21:56:00'),(43,15,18,1,3.80,3.80,0,'2026-11-13 21:56:00','2026-11-13 21:56:00'),(44,16,4,2,4.20,8.40,0,'2026-11-24 18:15:00','2026-11-24 18:15:00'),(45,16,11,3,7.90,23.70,0,'2026-11-24 18:15:00','2026-11-24 18:15:00'),(46,16,12,1,29.90,29.90,0,'2026-11-24 18:15:00','2026-11-24 18:15:00'),(47,16,19,1,6.90,6.90,0,'2026-11-24 18:15:00','2026-11-24 18:15:00'),(48,17,3,3,3.40,10.20,0,'2026-11-11 22:51:00','2026-11-11 22:51:00'),(49,18,8,3,1.80,5.40,0,'2026-11-27 13:48:00','2026-11-27 13:48:00'),(50,18,13,4,4.50,18.00,0,'2026-11-27 13:48:00','2026-11-27 13:48:00'),(51,18,20,2,6.00,12.00,0,'2026-11-27 13:48:00','2026-11-27 13:48:00'),(52,19,7,3,6.50,19.50,0,'2026-11-17 23:18:00','2026-11-17 23:18:00'),(53,19,13,4,4.50,18.00,0,'2026-11-17 23:18:00','2026-11-17 23:18:00'),(54,19,18,3,3.80,11.40,0,'2026-11-17 23:18:00','2026-11-17 23:18:00'),(55,20,7,3,6.50,19.50,0,'2026-11-21 17:59:00','2026-11-21 17:59:00'),(56,21,1,4,22.90,91.60,0,'2026-11-17 19:31:00','2026-11-17 19:31:00'),(57,21,3,4,3.40,13.60,0,'2026-11-17 19:31:00','2026-11-17 19:31:00'),(58,21,15,4,19.90,79.60,0,'2026-11-17 19:31:00','2026-11-17 19:31:00'),(59,22,1,1,22.90,22.90,0,'2026-11-20 16:45:00','2026-11-20 16:45:00'),(60,22,15,2,19.90,39.80,0,'2026-11-20 16:45:00','2026-11-20 16:45:00'),(61,22,18,1,3.80,3.80,0,'2026-11-20 16:45:00','2026-11-20 16:45:00'),(62,23,8,2,1.80,3.60,0,'2026-11-22 13:53:00','2026-11-22 13:53:00'),(63,23,12,3,29.90,89.70,0,'2026-11-22 13:53:00','2026-11-22 13:53:00'),(64,23,13,1,4.50,4.50,0,'2026-11-22 13:53:00','2026-11-22 13:53:00'),(65,23,20,1,6.00,6.00,0,'2026-11-22 13:53:00','2026-11-22 13:53:00'),(66,24,13,4,4.50,18.00,0,'2026-11-29 23:59:00','2026-11-29 23:59:00'),(67,25,2,4,9.50,38.00,0,'2026-11-21 00:31:00','2026-11-21 00:31:00'),(68,25,7,1,6.50,6.50,0,'2026-11-21 00:31:00','2026-11-21 00:31:00'),(69,25,16,3,5.50,16.50,0,'2026-11-21 00:31:00','2026-11-21 00:31:00');
/*!40000 ALTER TABLE `detalle_facturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `devoluciones`
--

DROP TABLE IF EXISTS `devoluciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `devoluciones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `detalle_factura_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `cantidad` int(10) unsigned NOT NULL,
  `motivo` varchar(150) NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `fecha_devolucion` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `devoluciones_detalle_factura_id_foreign` (`detalle_factura_id`),
  KEY `devoluciones_user_id_foreign` (`user_id`),
  CONSTRAINT `devoluciones_detalle_factura_id_foreign` FOREIGN KEY (`detalle_factura_id`) REFERENCES `detalle_facturas` (`id`),
  CONSTRAINT `devoluciones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `devoluciones`
--

LOCK TABLES `devoluciones` WRITE;
/*!40000 ALTER TABLE `devoluciones` DISABLE KEYS */;
/*!40000 ALTER TABLE `devoluciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturas`
--

DROP TABLE IF EXISTS `facturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facturas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numero` varchar(20) NOT NULL,
  `cliente_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `forma_pago_id` bigint(20) unsigned NOT NULL,
  `fecha_facturacion` datetime NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `igv` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `estado` varchar(10) NOT NULL DEFAULT 'emitida',
  `observacion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `facturas_numero_unique` (`numero`),
  KEY `facturas_cliente_id_foreign` (`cliente_id`),
  KEY `facturas_user_id_foreign` (`user_id`),
  KEY `facturas_forma_pago_id_foreign` (`forma_pago_id`),
  KEY `facturas_fecha_facturacion_index` (`fecha_facturacion`),
  CONSTRAINT `facturas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  CONSTRAINT `facturas_forma_pago_id_foreign` FOREIGN KEY (`forma_pago_id`) REFERENCES `formas_pago` (`id`),
  CONSTRAINT `facturas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturas`
--

LOCK TABLES `facturas` WRITE;
/*!40000 ALTER TABLE `facturas` DISABLE KEYS */;
INSERT INTO `facturas` VALUES (1,'F001-00000001',9,3,5,'2026-11-30 14:48:00',42.90,7.72,50.62,'emitida',NULL,'2026-11-30 19:48:00','2026-11-30 19:48:00'),(2,'F001-00000002',10,2,5,'2026-11-29 10:27:00',54.00,9.72,63.72,'emitida',NULL,'2026-11-29 15:27:00','2026-11-29 15:27:00'),(3,'F001-00000003',7,2,1,'2026-11-30 19:39:00',40.10,7.22,47.32,'emitida',NULL,'2026-12-01 00:39:00','2026-12-01 00:39:00'),(4,'F001-00000004',1,3,5,'2026-11-19 12:09:00',20.70,3.73,24.43,'emitida',NULL,'2026-11-19 17:09:00','2026-11-19 17:09:00'),(5,'F001-00000005',2,2,1,'2026-11-14 11:35:00',172.70,31.09,203.79,'emitida',NULL,'2026-11-14 16:35:00','2026-11-14 16:35:00'),(6,'F001-00000006',5,3,2,'2026-11-09 17:37:00',30.90,5.56,36.46,'emitida',NULL,'2026-11-09 22:37:00','2026-11-09 22:37:00'),(7,'F001-00000007',7,2,2,'2026-12-01 18:51:00',83.40,15.01,98.41,'emitida',NULL,'2026-12-01 23:51:00','2026-12-01 23:51:00'),(8,'F001-00000008',2,3,5,'2026-11-22 12:26:00',84.50,15.21,99.71,'emitida',NULL,'2026-11-22 17:26:00','2026-11-22 17:26:00'),(9,'F001-00000009',8,3,4,'2026-11-15 10:49:00',58.20,10.48,68.68,'emitida',NULL,'2026-11-15 15:49:00','2026-11-15 15:49:00'),(10,'F001-00000010',4,3,1,'2026-11-19 15:43:00',13.60,2.45,16.05,'emitida',NULL,'2026-11-19 20:43:00','2026-11-19 20:43:00'),(11,'F001-00000011',10,3,5,'2026-12-02 12:58:00',132.10,23.78,155.88,'emitida',NULL,'2026-12-02 17:58:00','2026-12-02 17:58:00'),(12,'F001-00000012',4,3,1,'2026-11-04 09:34:00',76.60,13.79,90.39,'emitida',NULL,'2026-11-04 14:34:00','2026-11-04 14:34:00'),(13,'F001-00000013',10,3,1,'2026-11-05 08:42:00',92.80,16.70,109.50,'emitida',NULL,'2026-11-05 13:42:00','2026-11-05 13:42:00'),(14,'F001-00000014',8,2,1,'2026-12-01 13:53:00',107.80,19.40,127.20,'emitida',NULL,'2026-12-01 18:53:00','2026-12-01 18:53:00'),(15,'F001-00000015',9,2,2,'2026-11-13 16:56:00',34.50,6.21,40.71,'emitida',NULL,'2026-11-13 21:56:00','2026-11-13 21:56:00'),(16,'F001-00000016',4,2,3,'2026-11-24 13:15:00',68.90,12.40,81.30,'emitida',NULL,'2026-11-24 18:15:00','2026-11-24 18:15:00'),(17,'F001-00000017',8,3,2,'2026-11-11 17:51:00',10.20,1.84,12.04,'emitida',NULL,'2026-11-11 22:51:00','2026-11-11 22:51:00'),(18,'F001-00000018',1,3,1,'2026-11-27 08:48:00',35.40,6.37,41.77,'emitida',NULL,'2026-11-27 13:48:00','2026-11-27 13:48:00'),(19,'F001-00000019',7,3,3,'2026-11-17 18:18:00',48.90,8.80,57.70,'emitida',NULL,'2026-11-17 23:18:00','2026-11-17 23:18:00'),(20,'F001-00000020',9,2,5,'2026-11-21 12:59:00',19.50,3.51,23.01,'emitida',NULL,'2026-11-21 17:59:00','2026-11-21 17:59:00'),(21,'F001-00000021',2,2,5,'2026-11-17 14:31:00',184.80,33.26,218.06,'emitida',NULL,'2026-11-17 19:31:00','2026-11-17 19:31:00'),(22,'F001-00000022',5,3,1,'2026-11-20 11:45:00',66.50,11.97,78.47,'emitida',NULL,'2026-11-20 16:45:00','2026-11-20 16:45:00'),(23,'F001-00000023',2,3,4,'2026-11-22 08:53:00',103.80,18.68,122.48,'emitida',NULL,'2026-11-22 13:53:00','2026-11-22 13:53:00'),(24,'F001-00000024',5,2,4,'2026-11-29 18:59:00',18.00,3.24,21.24,'emitida',NULL,'2026-11-29 23:59:00','2026-11-29 23:59:00'),(25,'F001-00000025',6,2,4,'2026-11-20 19:31:00',61.00,10.98,71.98,'emitida',NULL,'2026-11-21 00:31:00','2026-11-21 00:31:00');
/*!40000 ALTER TABLE `facturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `formas_pago`
--

DROP TABLE IF EXISTS `formas_pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `formas_pago` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(40) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `formas_pago_descripcion_unique` (`descripcion`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `formas_pago`
--

LOCK TABLES `formas_pago` WRITE;
/*!40000 ALTER TABLE `formas_pago` DISABLE KEYS */;
INSERT INTO `formas_pago` VALUES (1,'Efectivo','2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'Tarjeta de débito','2026-12-03 05:29:52','2026-12-03 05:29:52'),(3,'Tarjeta de crédito','2026-12-03 05:29:52','2026-12-03 05:29:52'),(4,'Yape / Plin','2026-12-03 05:29:52','2026-12-03 05:29:52'),(5,'Transferencia bancaria','2026-12-03 05:29:52','2026-12-03 05:29:52');
/*!40000 ALTER TABLE `formas_pago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_03_000050_create_permission_tables',1),(5,'2026_12_03_000060_create_personal_access_tokens_table',1),(6,'2026_12_03_000100_create_catalogos_tables',1),(7,'2026_12_03_000200_create_clientes_table',1),(8,'2026_12_03_000300_create_proveedores_table',1),(9,'2026_12_03_000400_create_articulos_table',1),(10,'2026_12_03_000500_create_facturas_table',1),(11,'2026_12_03_000600_create_devoluciones_table',1),(12,'2026_12_03_000700_create_movimientos_inventario_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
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
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',2),(2,'App\\Models\\User',3),(3,'App\\Models\\User',4);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimientos_inventario`
--

DROP TABLE IF EXISTS `movimientos_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimientos_inventario` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `articulo_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `tipo` varchar(12) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `stock_anterior` int(10) unsigned NOT NULL,
  `stock_nuevo` int(10) unsigned NOT NULL,
  `motivo` varchar(150) DEFAULT NULL,
  `referencia` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `movimientos_inventario_user_id_foreign` (`user_id`),
  KEY `movimientos_inventario_articulo_id_created_at_index` (`articulo_id`,`created_at`),
  CONSTRAINT `movimientos_inventario_articulo_id_foreign` FOREIGN KEY (`articulo_id`) REFERENCES `articulos` (`id`),
  CONSTRAINT `movimientos_inventario_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimientos_inventario`
--

LOCK TABLES `movimientos_inventario` WRITE;
/*!40000 ALTER TABLE `movimientos_inventario` DISABLE KEYS */;
INSERT INTO `movimientos_inventario` VALUES (1,6,3,'venta',-4,70,66,'Venta','F001-00000001','2026-11-30 19:48:00','2026-11-30 19:48:00'),(2,16,3,'venta',-1,45,44,'Venta','F001-00000001','2026-11-30 19:48:00','2026-11-30 19:48:00'),(3,18,3,'venta',-3,100,97,'Venta','F001-00000001','2026-11-30 19:48:00','2026-11-30 19:48:00'),(4,1,2,'venta',-2,60,58,'Venta','F001-00000002','2026-11-29 15:27:00','2026-11-29 15:27:00'),(5,9,2,'venta',-2,200,198,'Venta','F001-00000002','2026-11-29 15:27:00','2026-11-29 15:27:00'),(6,4,2,'venta',-1,90,89,'Venta','F001-00000003','2026-12-01 00:39:00','2026-12-01 00:39:00'),(7,18,2,'venta',-4,97,93,'Venta','F001-00000003','2026-12-01 00:39:00','2026-12-01 00:39:00'),(8,19,2,'venta',-3,50,47,'Venta','F001-00000003','2026-12-01 00:39:00','2026-12-01 00:39:00'),(9,19,3,'venta',-3,47,44,'Venta','F001-00000004','2026-11-19 17:09:00','2026-11-19 17:09:00'),(10,7,2,'venta',-3,65,62,'Venta','F001-00000005','2026-11-14 16:35:00','2026-11-14 16:35:00'),(11,11,2,'venta',-3,35,32,'Venta','F001-00000005','2026-11-14 16:35:00','2026-11-14 16:35:00'),(12,12,2,'venta',-3,25,22,'Venta','F001-00000005','2026-11-14 16:35:00','2026-11-14 16:35:00'),(13,15,2,'venta',-2,30,28,'Venta','F001-00000005','2026-11-14 16:35:00','2026-11-14 16:35:00'),(14,15,3,'venta',-1,28,27,'Venta','F001-00000006','2026-11-09 22:37:00','2026-11-09 22:37:00'),(15,16,3,'venta',-2,44,42,'Venta','F001-00000006','2026-11-09 22:37:00','2026-11-09 22:37:00'),(16,2,2,'venta',-4,80,76,'Venta','F001-00000007','2026-12-01 23:51:00','2026-12-01 23:51:00'),(17,8,2,'venta',-1,150,149,'Venta','F001-00000007','2026-12-01 23:51:00','2026-12-01 23:51:00'),(18,15,2,'venta',-2,27,25,'Venta','F001-00000007','2026-12-01 23:51:00','2026-12-01 23:51:00'),(19,18,2,'venta',-1,93,92,'Venta','F001-00000007','2026-12-01 23:51:00','2026-12-01 23:51:00'),(20,1,3,'venta',-3,58,55,'Venta','F001-00000008','2026-11-22 17:26:00','2026-11-22 17:26:00'),(21,11,3,'venta',-2,32,30,'Venta','F001-00000008','2026-11-22 17:26:00','2026-11-22 17:26:00'),(22,2,3,'venta',-4,76,72,'Venta','F001-00000009','2026-11-15 15:49:00','2026-11-15 15:49:00'),(23,7,3,'venta',-2,62,60,'Venta','F001-00000009','2026-11-15 15:49:00','2026-11-15 15:49:00'),(24,8,3,'venta',-4,149,145,'Venta','F001-00000009','2026-11-15 15:49:00','2026-11-15 15:49:00'),(25,3,3,'venta',-4,120,116,'Venta','F001-00000010','2026-11-19 20:43:00','2026-11-19 20:43:00'),(26,6,3,'venta',-1,66,65,'Venta','F001-00000011','2026-12-02 17:58:00','2026-12-02 17:58:00'),(27,12,3,'venta',-4,22,18,'Venta','F001-00000011','2026-12-02 17:58:00','2026-12-02 17:58:00'),(28,20,3,'venta',-1,60,59,'Venta','F001-00000011','2026-12-02 17:58:00','2026-12-02 17:58:00'),(29,2,3,'venta',-2,72,70,'Venta','F001-00000012','2026-11-04 14:34:00','2026-11-04 14:34:00'),(30,6,3,'venta',-4,65,61,'Venta','F001-00000012','2026-11-04 14:34:00','2026-11-04 14:34:00'),(31,9,3,'venta',-4,198,194,'Venta','F001-00000012','2026-11-04 14:34:00','2026-11-04 14:34:00'),(32,18,3,'venta',-4,92,88,'Venta','F001-00000012','2026-11-04 14:34:00','2026-11-04 14:34:00'),(33,12,3,'venta',-2,18,16,'Venta','F001-00000013','2026-11-05 13:42:00','2026-11-05 13:42:00'),(34,13,3,'venta',-2,40,38,'Venta','F001-00000013','2026-11-05 13:42:00','2026-11-05 13:42:00'),(35,20,3,'venta',-4,59,55,'Venta','F001-00000013','2026-11-05 13:42:00','2026-11-05 13:42:00'),(36,1,2,'venta',-3,55,52,'Venta','F001-00000014','2026-12-01 18:53:00','2026-12-01 18:53:00'),(37,7,2,'venta',-4,60,56,'Venta','F001-00000014','2026-12-01 18:53:00','2026-12-01 18:53:00'),(38,16,2,'venta',-1,42,41,'Venta','F001-00000014','2026-12-01 18:53:00','2026-12-01 18:53:00'),(39,18,2,'venta',-2,88,86,'Venta','F001-00000014','2026-12-01 18:53:00','2026-12-01 18:53:00'),(40,3,2,'venta',-4,116,112,'Venta','F001-00000015','2026-11-13 21:56:00','2026-11-13 21:56:00'),(41,4,2,'venta',-3,89,86,'Venta','F001-00000015','2026-11-13 21:56:00','2026-11-13 21:56:00'),(42,13,2,'venta',-1,38,37,'Venta','F001-00000015','2026-11-13 21:56:00','2026-11-13 21:56:00'),(43,18,2,'venta',-1,86,85,'Venta','F001-00000015','2026-11-13 21:56:00','2026-11-13 21:56:00'),(44,4,2,'venta',-2,86,84,'Venta','F001-00000016','2026-11-24 18:15:00','2026-11-24 18:15:00'),(45,11,2,'venta',-3,30,27,'Venta','F001-00000016','2026-11-24 18:15:00','2026-11-24 18:15:00'),(46,12,2,'venta',-1,16,15,'Venta','F001-00000016','2026-11-24 18:15:00','2026-11-24 18:15:00'),(47,19,2,'venta',-1,44,43,'Venta','F001-00000016','2026-11-24 18:15:00','2026-11-24 18:15:00'),(48,3,3,'venta',-3,112,109,'Venta','F001-00000017','2026-11-11 22:51:00','2026-11-11 22:51:00'),(49,8,3,'venta',-3,145,142,'Venta','F001-00000018','2026-11-27 13:48:00','2026-11-27 13:48:00'),(50,13,3,'venta',-4,37,33,'Venta','F001-00000018','2026-11-27 13:48:00','2026-11-27 13:48:00'),(51,20,3,'venta',-2,55,53,'Venta','F001-00000018','2026-11-27 13:48:00','2026-11-27 13:48:00'),(52,7,3,'venta',-3,56,53,'Venta','F001-00000019','2026-11-17 23:18:00','2026-11-17 23:18:00'),(53,13,3,'venta',-4,33,29,'Venta','F001-00000019','2026-11-17 23:18:00','2026-11-17 23:18:00'),(54,18,3,'venta',-3,85,82,'Venta','F001-00000019','2026-11-17 23:18:00','2026-11-17 23:18:00'),(55,7,2,'venta',-3,53,50,'Venta','F001-00000020','2026-11-21 17:59:00','2026-11-21 17:59:00'),(56,1,2,'venta',-4,52,48,'Venta','F001-00000021','2026-11-17 19:31:00','2026-11-17 19:31:00'),(57,3,2,'venta',-4,109,105,'Venta','F001-00000021','2026-11-17 19:31:00','2026-11-17 19:31:00'),(58,15,2,'venta',-4,25,21,'Venta','F001-00000021','2026-11-17 19:31:00','2026-11-17 19:31:00'),(59,1,3,'venta',-1,48,47,'Venta','F001-00000022','2026-11-20 16:45:00','2026-11-20 16:45:00'),(60,15,3,'venta',-2,21,19,'Venta','F001-00000022','2026-11-20 16:45:00','2026-11-20 16:45:00'),(61,18,3,'venta',-1,82,81,'Venta','F001-00000022','2026-11-20 16:45:00','2026-11-20 16:45:00'),(62,8,3,'venta',-2,142,140,'Venta','F001-00000023','2026-11-22 13:53:00','2026-11-22 13:53:00'),(63,12,3,'venta',-3,15,12,'Venta','F001-00000023','2026-11-22 13:53:00','2026-11-22 13:53:00'),(64,13,3,'venta',-1,29,28,'Venta','F001-00000023','2026-11-22 13:53:00','2026-11-22 13:53:00'),(65,20,3,'venta',-1,53,52,'Venta','F001-00000023','2026-11-22 13:53:00','2026-11-22 13:53:00'),(66,13,2,'venta',-4,28,24,'Venta','F001-00000024','2026-11-29 23:59:00','2026-11-29 23:59:00'),(67,2,2,'venta',-4,70,66,'Venta','F001-00000025','2026-11-21 00:31:00','2026-11-21 00:31:00'),(68,7,2,'venta',-1,50,49,'Venta','F001-00000025','2026-11-21 00:31:00','2026-11-21 00:31:00'),(69,16,2,'venta',-3,41,38,'Venta','F001-00000025','2026-11-21 00:31:00','2026-11-21 00:31:00');
/*!40000 ALTER TABLE `movimientos_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'dashboard.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'clientes.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(3,'clientes.crear','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(4,'clientes.editar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(5,'clientes.eliminar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(6,'proveedores.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(7,'proveedores.crear','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(8,'proveedores.editar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(9,'proveedores.eliminar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(10,'articulos.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(11,'articulos.crear','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(12,'articulos.editar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(13,'articulos.eliminar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(14,'articulos.ver-costos','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(15,'inventario.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(16,'inventario.actualizar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(17,'facturas.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(18,'facturas.ver-todas','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(19,'facturas.crear','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(20,'facturas.anular','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(21,'devoluciones.ver','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(22,'devoluciones.crear','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(23,'reportes.ventas','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(24,'reportes.inventario','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(25,'reportes.exportar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(26,'catalogos.gestionar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(27,'usuarios.gestionar','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(28,'roles.gestionar','web','2026-12-03 05:29:52','2026-12-03 05:29:52');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `proveedores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tipo_documento_id` bigint(20) unsigned NOT NULL,
  `numero_documento` varchar(15) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `nombre_comercial` varchar(120) NOT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `ciudad_id` bigint(20) unsigned NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `proveedores_tipo_documento_id_numero_documento_unique` (`tipo_documento_id`,`numero_documento`),
  KEY `proveedores_ciudad_id_foreign` (`ciudad_id`),
  CONSTRAINT `proveedores_ciudad_id_foreign` FOREIGN KEY (`ciudad_id`) REFERENCES `ciudades` (`id`),
  CONSTRAINT `proveedores_tipo_documento_id_foreign` FOREIGN KEY (`tipo_documento_id`) REFERENCES `tipos_documento` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proveedores`
--

LOCK TABLES `proveedores` WRITE;
/*!40000 ALTER TABLE `proveedores` DISABLE KEYS */;
INSERT INTO `proveedores` VALUES (1,2,'20100055237','Alicorp S.A.A.',NULL,'Alicorp','Av. Principal s/n',2,'014911784','ventas@alicorp.com.pe','2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(2,2,'20100190797','Gloria S.A.',NULL,'Gloria','Av. Principal s/n',1,'014078120','ventas@gloria.com.pe','2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(3,2,'20100113610','Corporación Lindley S.A.',NULL,'Arca Continental Lindley','Av. Principal s/n',2,'014069025','ventas@arcacontinentallindley.com.pe','2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(4,2,'20100070970','Procter & Gamble Perú S.R.L.',NULL,'P&G Perú','Av. Principal s/n',2,'014026839','ventas@pgper.com.pe','2026-12-03 05:29:53','2026-12-03 05:29:53',NULL),(5,2,'20454321987','Distribuidora del Sur E.I.R.L.',NULL,'DisSur','Av. Principal s/n',1,'014007229','ventas@dissur.com.pe','2026-12-03 05:29:53','2026-12-03 05:29:53',NULL);
/*!40000 ALTER TABLE `proveedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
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
INSERT INTO `role_has_permissions` VALUES (1,1),(1,2),(1,3),(2,1),(2,2),(3,1),(3,2),(4,1),(4,2),(5,1),(6,1),(6,3),(7,1),(7,3),(8,1),(8,3),(9,1),(10,1),(10,2),(10,3),(11,1),(11,3),(12,1),(12,3),(13,1),(14,1),(14,3),(15,1),(15,3),(16,1),(16,3),(17,1),(17,2),(18,1),(19,1),(19,2),(20,1),(21,1),(21,2),(22,1),(22,2),(23,1),(23,2),(24,1),(24,3),(25,1),(25,3),(26,1),(27,1),(28,1);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Administrador','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'Vendedor','web','2026-12-03 05:29:52','2026-12-03 05:29:52'),(3,'Almacenero','web','2026-12-03 05:29:52','2026-12-03 05:29:52');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
INSERT INTO `sessions` VALUES ('eeaNQqkEleXj8n1R8kHScOoryRiQPrGN90sciKaB',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiMlpwTjVaa0xDWTh4NWZGeUx3a3JLUlY1SG9kTzA5WGx4NzA4cGlocCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjUwOiJodHRwOi8vbG9jYWxob3N0L2ZhY3R1cmFjaW9uLWxhcmF2ZWwvcHVibGljL3BlcmZpbCI7czo1OiJyb3V0ZSI7czoxMToicGVyZmlsLmVkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJkODQ4ZjljMTdkMzZjZTZjNzE1MWM2NDlkNThjMjkxYjU2NjcxYWZiN2RlZTcxM2UxNzY4NDllMGIxNTVkZTNkIjt9',1796276475);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_articulo`
--

DROP TABLE IF EXISTS `tipos_articulo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tipos_articulo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(60) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipos_articulo_descripcion_unique` (`descripcion`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_articulo`
--

LOCK TABLES `tipos_articulo` WRITE;
/*!40000 ALTER TABLE `tipos_articulo` DISABLE KEYS */;
INSERT INTO `tipos_articulo` VALUES (1,'Abarrotes','2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'Bebidas','2026-12-03 05:29:52','2026-12-03 05:29:52'),(3,'Limpieza','2026-12-03 05:29:52','2026-12-03 05:29:52'),(4,'Cuidado personal','2026-12-03 05:29:52','2026-12-03 05:29:52'),(5,'Lácteos','2026-12-03 05:29:52','2026-12-03 05:29:52'),(6,'Snacks y golosinas','2026-12-03 05:29:52','2026-12-03 05:29:52'),(7,'Útiles de oficina','2026-12-03 05:29:52','2026-12-03 05:29:52');
/*!40000 ALTER TABLE `tipos_articulo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_documento`
--

DROP TABLE IF EXISTS `tipos_documento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tipos_documento` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `abreviatura` varchar(10) NOT NULL,
  `descripcion` varchar(60) NOT NULL,
  `longitud` tinyint(3) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipos_documento_abreviatura_unique` (`abreviatura`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_documento`
--

LOCK TABLES `tipos_documento` WRITE;
/*!40000 ALTER TABLE `tipos_documento` DISABLE KEYS */;
INSERT INTO `tipos_documento` VALUES (1,'DNI','Documento Nacional de Identidad',8,'2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'RUC','Registro Único de Contribuyentes',11,'2026-12-03 05:29:52','2026-12-03 05:29:52'),(3,'CE','Carné de Extranjería',12,'2026-12-03 05:29:52','2026-12-03 05:29:52'),(4,'PAS','Pasaporte',12,'2026-12-03 05:29:52','2026-12-03 05:29:52');
/*!40000 ALTER TABLE `tipos_documento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Luis Angel Alvarez Calloapaza','admin@facturacion.test',NULL,'$2y$12$zdEfo5zT5cJUMPfadxb82Oe5Syydd12YCy2YG3ZqC5qlf9vscfVi6',1,'DAAidj5wlMJWwZ9NIg70vzZ9IwJX1KLttTS5aotjEP9vqGpouZGUdVp5bZPw','2026-12-03 05:29:52','2026-12-03 05:29:52'),(2,'Juaquín David Velásquez Quille','jvelasquez@facturacion.test',NULL,'$2y$12$xEM/R1GcEv/lA2PRTItgLObGx.i5y71m3B8BSqH7iTFiD7IRp3dhe',1,NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53'),(3,'Aldair Alexander Araujo Chavez','aaraujo@facturacion.test',NULL,'$2y$12$i2K/W..cKjypLaDx5vxxZOEx6j9i3hMwzvOE6bWHteKQ0VNd8IIwK',1,NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53'),(4,'Aaron Stef Choque Vargas','achoque@facturacion.test',NULL,'$2y$12$qoC8xOOhqBCE/LUiUGFmTuiTkweGQIzBIh4ydzAiiK/SaFrmB4Ace',1,NULL,'2026-12-03 05:29:53','2026-12-03 05:29:53');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03  1:04:33
