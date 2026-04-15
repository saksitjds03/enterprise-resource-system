-- 1. customer (Reconstructed with code compatibility)
CREATE TABLE IF NOT EXISTS `customer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cus_id` varchar(255) DEFAULT NULL,
  `cus_name` varchar(255) DEFAULT NULL,
  `cus_name_old` varchar(255) DEFAULT NULL,
  `sector` varchar(255) DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `cus_line` int(11) DEFAULT NULL,
  `cus_district` varchar(255) DEFAULT NULL,
  `cus_province` varchar(255) DEFAULT NULL,
  `cus_sector` varchar(255) DEFAULT NULL,
  `cus_status` int(1) DEFAULT '1',
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `cus_id` (`cus_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 2. sale (Existing)
CREATE TABLE IF NOT EXISTS `sale` (
  `sale_id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_name` varchar(255) DEFAULT NULL,
  `sale_sirname` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 3. saleorder (Existing)
CREATE TABLE IF NOT EXISTS `saleorder` (
  `invoice` int(11) NOT NULL AUTO_INCREMENT,
  `saleorder` varchar(255) DEFAULT NULL,
  `dating` int(11) DEFAULT NULL,
  `seller` int(11) DEFAULT NULL,
  `cus_id` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`invoice`),
  KEY `invoice_idx` (`invoice`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 4. sod (Existing)
CREATE TABLE IF NOT EXISTS `sod` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `remark` text,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 5. stock (Existing)
CREATE TABLE IF NOT EXISTS `stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mtd` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `product` varchar(255) DEFAULT NULL,
  `item_id_old` varchar(255) DEFAULT NULL,
  `packing` varchar(255) DEFAULT NULL,
  `group2` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 6. car (Reconstructed)
CREATE TABLE IF NOT EXISTS `car` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `width` float DEFAULT '0',
  `lenght` float DEFAULT '0',
  `high` float DEFAULT '0',
  `lefted` float DEFAULT '0',
  `extra` float DEFAULT '0',
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 7. sizing (Reconstructed)
CREATE TABLE IF NOT EXISTS `sizing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `width` float DEFAULT '0',
  `length` float DEFAULT '0',
  `high` float DEFAULT '0',
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 8. deliver (Reconstructed)
CREATE TABLE IF NOT EXISTS `deliver` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `doc` varchar(255) DEFAULT NULL,
  `car_id` int(11) DEFAULT NULL,
  `dating` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 9. ddd (Reconstructed)
CREATE TABLE IF NOT EXISTS `ddd` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `did` int(11) DEFAULT NULL,
  `sod` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 10. users (Reconstructed)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(255) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `utype` int(1) DEFAULT '1' COMMENT '1: User, 2: Admin',
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_unique` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 11. log (Reconstructed)
CREATE TABLE IF NOT EXISTS `log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(255) DEFAULT NULL,
  `action` text,
  `dating` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 12. line (Reconstructed)
CREATE TABLE IF NOT EXISTS `line` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 13. category (Reconstructed)
CREATE TABLE IF NOT EXISTS `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `detail` text,
  `dating` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 14. cate (Reconstructed)
CREATE TABLE IF NOT EXISTS `cate` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cat_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `detail` text,
  `dating` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 15. data (Reconstructed)
CREATE TABLE IF NOT EXISTS `data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cate_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `detail_th` text,
  `detail_en` text,
  `dating` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 16. cases (Reconstructed)
CREATE TABLE IF NOT EXISTS `cases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ivid` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `place` varchar(255) DEFAULT NULL,
  `parts` text,
  `dates` varchar(255) DEFAULT NULL,
  `detail` text,
  `dating` int(11) DEFAULT NULL,
  `status?` int(1) DEFAULT '1',
  `status` int(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
