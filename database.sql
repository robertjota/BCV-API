--
-- Table structure for table `exchange_rates`
--

CREATE TABLE IF NOT EXISTS `exchange_rates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rate_date` date NOT NULL,
  `usd_rate` decimal(10,4) NOT NULL,
  `eur_rate` decimal(10,4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rate_date` (`rate_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exchange_rates`
--

INSERT INTO `exchange_rates` (`rate_date`, `usd_rate`, `eur_rate`, `created_at`) VALUES
('2026-01-20', '350.0000', '400.0000', '2026-01-20 10:00:00'),
('2026-01-21', '351.5000', '401.8000', '2026-01-21 10:00:00'),
('2026-01-22', '352.7500', '403.2000', '2026-01-22 10:00:00'),
('2026-01-23', '353.1000', '404.5000', '2026-01-23 10:00:00');
