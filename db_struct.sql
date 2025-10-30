-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2025. Okt 31. 00:10
-- Kiszolgáló verziója: 10.4.27-MariaDB
-- PHP verzió: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `energy-manager`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `commands`
--

CREATE TABLE `commands` (
  `id` int(11) NOT NULL,
  `current_temp` float NOT NULL,
  `target_temp` float NOT NULL,
  `heating_is` int(11) NOT NULL,
  `collector_is` int(11) NOT NULL,
  `water_circulation_is` int(11) NOT NULL,
  `gas_boiler` int(11) NOT NULL,
  `heater_pump` int(11) NOT NULL,
  `collector_pump` int(11) NOT NULL,
  `water_pump` int(11) NOT NULL,
  `AC_incoming` int(11) NOT NULL,
  `AC_heating` int(11) NOT NULL,
  `AC_remote` int(11) NOT NULL,
  `AC_heating_element` int(11) NOT NULL,
  `bypass_valve` int(11) NOT NULL,
  `collector_valve` int(11) NOT NULL,
  `outer_temp` float NOT NULL,
  `heater_pressure` float NOT NULL,
  `heater_outgoing_temp` float NOT NULL,
  `heater_incoming_temp` float NOT NULL,
  `heater_incoming_temp1` float NOT NULL,
  `heater_incoming_temp2` float NOT NULL,
  `heater_incoming_temp3` float NOT NULL,
  `heater_tank_temp` float NOT NULL,
  `heater_wood_burning_temp` float NOT NULL,
  `hot_water_tank_temp` float NOT NULL,
  `collector_pressure_air` float NOT NULL,
  `collector_pressure_water` float NOT NULL,
  `collector_outgoing_temp` float NOT NULL,
  `collector_incoming_temp` float NOT NULL,
  `collector_head_temp` float NOT NULL,
  `collector_tank_level` int(11) NOT NULL,
  `collector_starting_faults` int(11) NOT NULL,
  `hot_water_outgoing_temp` float NOT NULL,
  `water_pressure` float NOT NULL,
  `max_hot_water_temp` float NOT NULL,
  `min_hot_water_temp` float NOT NULL,
  `hot_water_incoming_temp` float NOT NULL,
  `heating_mode` int(11) NOT NULL,
  `max_outgoing_temp` float NOT NULL,
  `target_outgoing_temp` float NOT NULL,
  `system_error` int(11) NOT NULL,
  `dT` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `current`
--

CREATE TABLE `current` (
  `id` int(11) NOT NULL,
  `current_temp` float NOT NULL,
  `target_temp` float NOT NULL,
  `heating_is` int(11) NOT NULL,
  `collector_is` int(11) NOT NULL,
  `water_circulation_is` int(11) NOT NULL,
  `gas_boiler` int(11) NOT NULL,
  `heater_pump` int(11) NOT NULL,
  `collector_pump` int(11) NOT NULL,
  `water_pump` int(11) NOT NULL,
  `AC_incoming` int(11) NOT NULL,
  `AC_heating` int(11) NOT NULL,
  `AC_remote` int(11) NOT NULL,
  `AC_heating_element` int(11) NOT NULL,
  `bypass_valve` int(11) NOT NULL,
  `collector_valve` int(11) NOT NULL,
  `outer_temp` float NOT NULL,
  `heater_pressure` float NOT NULL,
  `heater_outgoing_temp` float NOT NULL,
  `heater_incoming_temp` float NOT NULL,
  `heater_incoming_temp1` float NOT NULL,
  `heater_incoming_temp2` float NOT NULL,
  `heater_incoming_temp3` float NOT NULL,
  `heater_tank_temp` float NOT NULL,
  `heater_wood_burning_temp` float NOT NULL,
  `hot_water_tank_temp` float NOT NULL,
  `collector_pressure_air` float NOT NULL,
  `collector_pressure_water` float NOT NULL,
  `collector_outgoing_temp` float NOT NULL,
  `collector_incoming_temp` float NOT NULL,
  `collector_head_temp` float NOT NULL,
  `collector_tank_level` int(11) NOT NULL,
  `collector_starting_faults` int(11) NOT NULL,
  `hot_water_outgoing_temp` float NOT NULL,
  `water_pressure` float NOT NULL,
  `max_hot_water_temp` float NOT NULL,
  `min_hot_water_temp` float NOT NULL,
  `hot_water_incoming_temp` float NOT NULL,
  `heating_mode` int(11) NOT NULL,
  `max_outgoing_temp` float NOT NULL,
  `target_outgoing_temp` float NOT NULL,
  `system_error` int(11) NOT NULL,
  `dT` float NOT NULL,
  `datetime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `log` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `current_temp` float NOT NULL,
  `target_temp` float NOT NULL,
  `heating_is` int(11) NOT NULL,
  `collector_is` int(11) NOT NULL,
  `water_circulation_is` int(11) NOT NULL,
  `gas_boiler` int(11) NOT NULL,
  `heater_pump` int(11) NOT NULL,
  `collector_pump` int(11) NOT NULL,
  `water_pump` int(11) NOT NULL,
  `AC_incoming` int(11) NOT NULL,
  `AC_heating` int(11) NOT NULL,
  `AC_remote` int(11) NOT NULL,
  `AC_heating_element` int(11) NOT NULL,
  `bypass_valve` int(11) NOT NULL,
  `collector_valve` int(11) NOT NULL,
  `outer_temp` float NOT NULL,
  `heater_pressure` float NOT NULL,
  `heater_outgoing_temp` float NOT NULL,
  `heater_incoming_temp` float NOT NULL,
  `heater_incoming_temp1` float NOT NULL,
  `heater_incoming_temp2` float NOT NULL,
  `heater_incoming_temp3` float NOT NULL,
  `heater_tank_temp` float NOT NULL,
  `heater_wood_burning_temp` float NOT NULL,
  `hot_water_tank_temp` float NOT NULL,
  `collector_pressure_air` float NOT NULL,
  `collector_pressure_water` float NOT NULL,
  `collector_outgoing_temp` float NOT NULL,
  `collector_incoming_temp` float NOT NULL,
  `collector_head_temp` float NOT NULL,
  `collector_tank_level` int(11) NOT NULL,
  `collector_starting_faults` int(11) NOT NULL,
  `hot_water_outgoing_temp` float NOT NULL,
  `water_pressure` float NOT NULL,
  `max_hot_water_temp` float NOT NULL,
  `min_hot_water_temp` float NOT NULL,
  `hot_water_incoming_temp` float NOT NULL,
  `heating_mode` int(11) NOT NULL,
  `max_outgoing_temp` float NOT NULL,
  `target_outgoing_temp` float NOT NULL,
  `system_error` int(11) NOT NULL,
  `dT` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `commands`
--
ALTER TABLE `commands`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `current`
--
ALTER TABLE `current`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `commands`
--
ALTER TABLE `commands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `current`
--
ALTER TABLE `current`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `status`
--
ALTER TABLE `status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
