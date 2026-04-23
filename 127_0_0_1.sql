-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2026 at 09:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospital_db`
--
CREATE DATABASE IF NOT EXISTS `hospital_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hospital_db`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'Admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_name` int(100) NOT NULL,
  `phone` int(15) NOT NULL,
  `doctor` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `phone`, `doctor`, `appointment_date`, `status`) VALUES
(1, 0, 2147483647, 'DR Arya', '2026-03-13', 'Approved'),
(2, 0, 2147483647, 'DR Suresh', '2026-03-13', 'Approved'),
(3, 0, 2147483647, 'DR Suresh', '2026-03-13', 'Pending'),
(4, 0, 2147483647, 'DR Rahul', '2026-03-13', 'Pending'),
(5, 0, 2147483647, 'DR Rahul', '2026-03-13', 'Pending'),
(6, 0, 2147483647, 'DR Arya', '2026-03-31', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `room_number` varchar(10) DEFAULT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `degree` varchar(100) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `timing` varchar(100) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `login_id` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT 'doctor123'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `doctor_name`, `phone_number`, `specialization`, `room_number`, `check_in_time`, `check_out_time`, `status`, `degree`, `experience`, `timing`, `photo`, `login_id`, `password`) VALUES
(2, 'DR Arya', '9870543210', 'Cardiologist', '101', NULL, NULL, NULL, 'MBBS,MD', '10years', '9am-2pm', 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=400&h=400&fit=crop', 'dr.arya', 'doctor123'),
(5, 'DR Rahul', '9850361800', 'Neurologist', '102', NULL, NULL, NULL, 'MBBS,MD,Neurology', '8years', '10am-4pm', 'https://images.unsplash.com/photo-1537368910025-700350fe46c7?w=400&h=400&fit=crop', 'dr.rahul', 'doctor123'),
(6, 'DR Suresh', '8065381045', 'Orthopedic', '103', NULL, NULL, NULL, 'MBBS,MD,Orthopedics', '12years', '11am-6pm', 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=400&h=400&fit=crop', 'dr.suresh', 'doctor123'),
(7, 'DR Rhea', '8054102690', 'Pediatrician', '104', NULL, NULL, NULL, 'MBBS,MD,Pediatrics', '6years', '9am-3pm', 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&h=400&fit=crop', 'dr.rhea', 'doctor123'),
(8, 'Dr. Anjali Nair', '9876543211', 'Dermatologist', '105', NULL, NULL, NULL, 'MBBS MD', '8 years', '9am-1pm', '', 'dr..anjali.nair', 'doctor123'),
(9, 'Dr. Rahul Menon', '9876543212', 'General Physician', '106', NULL, NULL, NULL, 'MBBS', '6 years', '10am-2pm', '', 'dr..rahul.menon', 'doctor123'),
(10, 'Dr. Meera Das', '9876543213', 'Gynecologist', '107', NULL, NULL, NULL, 'MBBS MD', '12 years', '9am-3pm', '', 'dr..meera.das', 'doctor123'),
(11, 'Dr. Arjun Kumar', '9876543214', 'ENT Specialist', '108', NULL, NULL, NULL, 'MBBS MS', '9 years', '11am-4pm', '', 'dr..arjun.kumar', 'doctor123'),
(12, 'Dr. Sneha Pillai', '9876543215', 'Ophthalmologist', '109', NULL, NULL, NULL, 'MBBS MS', '7 years', '10am-1pm', '', 'dr..sneha.pillai', 'doctor123'),
(13, 'Dr. Vivek Sharma', '9876543216', 'Urologist', '110', NULL, NULL, NULL, 'MBBS MCh', '14 years', '2pm-6pm', '', 'dr..vivek.sharma', 'doctor123'),
(14, 'Dr. Nikhil Varma', '9876543217', 'Psychiatrist', '111', NULL, NULL, NULL, 'MBBS MD', '10 years', '9am-12pm', '', 'dr..nikhil.varma', 'doctor123'),
(15, 'Dr. Deepa Reddy', '9876543218', 'Radiologist', '112', NULL, NULL, NULL, 'MBBS MD', '11 years', '10am-2pm', '', 'dr..deepa.reddy', 'doctor123'),
(16, 'Dr. Kiran Babu', '9876543219', 'Nephrologist', '113', NULL, NULL, NULL, 'MBBS DM', '13 years', '1pm-5pm', '', 'dr..kiran.babu', 'doctor123'),
(17, 'Dr. Asha Thomas', '9876543220', 'Dentist', '114', NULL, NULL, NULL, 'BDS MDS', '8 years', '9am-12pm', '', 'dr..asha.thomas', 'doctor123'),
(18, 'Dr. Rakesh Nair', '9876543221', 'Pulmonologist', '115', NULL, NULL, NULL, 'MBBS MD', '12 years', '2pm-6pm', '', 'dr..rakesh.nair', 'doctor123'),
(19, 'Dr. Priya Kapoor', '9876543222', 'Endocrinologist', '116', NULL, NULL, NULL, 'MBBS DM', '9 years', '10am-3pm', '', 'dr..priya.kapoor', 'doctor123'),
(20, 'Dr. Sandeep Rao', '9876543223', 'Gastroenterologist', '117', NULL, NULL, NULL, 'MBBS DM', '15 years', '11am-5pm', '', 'dr..sandeep.rao', 'doctor123'),
(21, 'Dr. Lakshmi Iyer', '9876543224', 'Rheumatologist', '118', NULL, NULL, NULL, 'MBBS MD', '10 years', '9am-1pm', '', 'dr..lakshmi.iyer', 'doctor123'),
(22, 'Dr. Mohan Das', '9876543225', 'Oncologist', '119', NULL, NULL, NULL, 'MBBS DM', '16 years', '2pm-6pm', '', 'dr..mohan.das', 'doctor123'),
(23, 'Dr. Kavita Joshi', '9876543226', 'Pathologist', '120', NULL, NULL, NULL, 'MBBS MD', '7 years', '9am-1pm', '', 'dr..kavita.joshi', 'doctor123'),
(24, 'Dr. Rohit Jain', '9876543227', 'Surgeon', '121', NULL, NULL, NULL, 'MBBS MS', '14 years', '10am-3pm', '', 'dr..rohit.jain', 'doctor123'),
(25, 'Dr. Shalini Gupta', '9876543228', 'Cardiothoracic Surgeon', '122', NULL, NULL, NULL, 'MBBS MCh', '17 years', '11am-4pm', '', 'dr..shalini.gupta', 'doctor123'),
(26, 'Dr. Manish Patel', '9876543229', 'Plastic Surgeon', '123', NULL, NULL, NULL, 'MBBS MCh', '13 years', '1pm-5pm', '', 'dr..manish.patel', 'doctor123'),
(27, 'Dr. Pooja Shah', '9876543230', 'Dietician', '124', NULL, NULL, NULL, 'MSc Nutrition', '6 years', '9am-12pm', '', 'dr..pooja.shah', 'doctor123'),
(28, 'Dr. Sanjay Verma', '9876543231', 'Physiotherapist', '125', NULL, NULL, NULL, 'BPT MPT', '8 years', '10am-2pm', '', 'dr..sanjay.verma', 'doctor123'),
(29, 'Dr. Anita Rao', '9876543232', 'Immunologist', '126', NULL, NULL, NULL, 'MBBS MD', '11 years', '2pm-6pm', '', 'dr..anita.rao', 'doctor123'),
(30, 'Dr. Varun Singh', '9876543233', 'Neurologist', '127', NULL, NULL, NULL, 'MBBS DM', '12 years', '9am-1pm', '', 'dr..varun.singh', 'doctor123'),
(31, 'Dr. Ritu Mehta', '9876543234', 'Pediatric Surgeon', '128', NULL, NULL, NULL, 'MBBS MCh', '14 years', '10am-3pm', '', 'dr..ritu.mehta', 'doctor123'),
(32, 'Dr. Ajay Kulkarni', '9876543235', 'Trauma Specialist', '129', NULL, NULL, NULL, 'MBBS MS', '15 years', '1pm-5pm', '', 'dr..ajay.kulkarni', 'doctor123'),
(33, 'Dr. Neha Sharma', '9876543236', 'Family Medicine', '130', NULL, NULL, NULL, 'MBBS MD', '7 years', '9am-12pm', '', 'dr..neha.sharma', 'doctor123');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_leaves`
--

CREATE TABLE `doctor_leaves` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical_history`
--

CREATE TABLE `medical_history` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `treatment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `disease` varchar(100) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `admission_date` date NOT NULL,
  `discharge_date` date NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `fee_amount` int(11) DEFAULT 0,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_name`, `phone_number`, `disease`, `doctor_id`, `admission_date`, `discharge_date`, `room_number`, `fee_amount`, `payment_method`, `payment_status`) VALUES
(3, 'sanusha', '8076360488', 'high fever', 5, '2026-03-13', '0000-00-00', '', 0, NULL, 'Completed'),
(4, 'Rahul pk', '9605463738', 'fever', 6, '2026-03-24', '0000-00-00', '102', 0, NULL, 'Completed'),
(5, 'hrithik', '7902315432', 'for teeth', 7, '0000-00-00', '0000-00-00', '107', 1000, 'UPI', 'Completed'),
(6, 'Rahul Kumar', '9876501001', 'Fever', 2, '2026-03-01', '0000-00-00', '201', 1000, 'Cash', 'Completed'),
(7, 'Sneha Nair', '9876501002', 'Diabetes', 7, '2026-03-02', '0000-00-00', '202', 1000, 'UPI', 'Completed'),
(8, 'Arjun Das', '9876501003', 'Fracture', 6, '2026-03-03', '0000-00-00', '203', 1000, 'Card', 'Completed'),
(9, 'Meera Joseph', '9876501004', 'Asthma', 11, '2026-03-04', '0000-00-00', '204', 1000, 'Cash', 'Completed'),
(10, 'Vivek Menon', '9876501005', 'Kidney Stone', 7, '2026-03-05', '0000-00-00', '205', 1000, 'UPI', 'Completed'),
(11, 'Anjali Pillai', '9876501006', 'Migraine', 5, '2026-03-06', '0000-00-00', '206', 1000, 'Card', 'Completed'),
(12, 'Nikhil Varma', '9876501007', 'Skin Allergy', 8, '2026-03-07', '0000-00-00', '207', 1000, 'Cash', 'Completed'),
(13, 'Deepa Reddy', '9876501008', 'Typhoid', 2, '2026-03-08', '0000-00-00', '208', 1000, 'UPI', 'Completed'),
(14, 'Kiran Babu', '9876501009', 'Dental Pain', 7, '2026-03-09', '0000-00-00', '209', 1000, 'Card', 'Completed'),
(15, 'Asha Thomas', '9876501010', 'Lung Infection', 7, '2026-03-10', '0000-00-00', '210', 1000, 'Cash', 'Completed'),
(16, 'Rakesh Nair', '9876501011', 'Thyroid', 12, '2026-03-11', '0000-00-00', '211', 1000, 'UPI', 'Completed'),
(17, 'Priya Kapoor', '9876501012', 'Ulcer', 13, '2026-03-12', '0000-00-00', '212', 1000, 'Cash', 'Completed'),
(18, 'Sandeep Rao', '9876501013', 'Arthritis', 14, '2026-03-13', '0000-00-00', '213', 1000, 'Card', 'Completed'),
(19, 'Lakshmi Iyer', '9876501014', 'Cancer Screening', 15, '2026-03-14', '0000-00-00', '214', 1000, 'Cash', 'Completed'),
(20, 'Mohan Das', '9876501015', 'Blood Test', 7, '2026-03-15', '0000-00-00', '215', 1000, 'UPI', 'Completed'),
(21, 'Kavita Joshi', '9876501016', 'Appendix Pain', 7, '2026-03-16', '0000-00-00', '216', 1000, 'Card', 'Completed'),
(22, 'Rohit Jain', '9876501017', 'Heart Checkup', 18, '2026-03-17', '0000-00-00', '217', 1000, 'Cash', 'Completed'),
(23, 'Shalini Gupta', '9876501018', 'Burn Injury', 19, '2026-03-18', '0000-00-00', '218', 1000, 'UPI', 'Completed'),
(24, 'Manish Patel', '9876501019', 'Weight Loss', 20, '2026-03-19', '0000-00-00', '219', 1000, 'Cash', 'Completed'),
(25, 'Pooja Shah', '9876501020', 'Back Pain', 7, '2026-03-20', '0000-00-00', '220', 1000, 'Card', 'Completed'),
(26, 'Rahul Kumar', '9876502001', 'Fever', 2, '2026-03-01', '2026-03-10', '201', 1000, 'Cash', 'Completed'),
(27, 'Sneha Nair', '9876502002', 'Diabetes', 5, '2026-03-02', '2026-03-12', '202', 1000, 'UPI', 'Completed'),
(28, 'Arjun Das', '9876502003', 'Fracture', 7, '2026-03-03', '2026-03-11', '203', 1000, 'Card', 'Completed'),
(29, 'Meera Joseph', '9876502004', 'Asthma', 11, '2026-03-04', '2026-03-14', '204', 1000, 'Cash', 'Completed'),
(30, 'Vivek Menon', '9876502005', 'Kidney Stone', 7, '2026-03-05', '2026-03-15', '205', 1000, 'UPI', 'Completed'),
(31, 'Anjali Pillai', '9876502006', 'Migraine', 5, '2026-03-06', '2026-03-13', '206', 1000, 'Card', 'Completed'),
(32, 'Nikhil Varma', '9876502007', 'Skin Allergy', 8, '2026-03-07', '2026-03-16', '207', 1000, 'Cash', 'Completed'),
(33, 'Deepa Reddy', '9876502008', 'Typhoid', 2, '2026-03-08', '2026-03-18', '208', 1000, 'UPI', 'Completed'),
(34, 'Kiran Babu', '9876502009', 'Dental Pain', 10, '2026-03-09', '2026-03-17', '209', 1000, 'Card', 'Completed'),
(35, 'Asha Thomas', '9876502010', 'Lung Infection', 7, '2026-03-10', '2026-03-19', '210', 1000, 'Cash', 'Completed'),
(36, 'Rakesh Nair', '9876502011', 'Thyroid', 12, '2026-03-11', '2026-03-21', '211', 1000, 'UPI', 'Completed'),
(37, 'Priya Kapoor', '9876502012', 'Ulcer', 13, '2026-03-12', '2026-03-22', '212', 1000, 'Cash', 'Completed'),
(38, 'Sandeep Rao', '9876502013', 'Arthritis', 14, '2026-03-13', '2026-03-23', '213', 1000, 'Card', 'Completed'),
(39, 'Lakshmi Iyer', '9876502014', 'Cancer Screening', 15, '2026-03-14', '2026-03-24', '214', 1000, 'Cash', 'Completed'),
(40, 'Mohan Das', '9876502015', 'Blood Test', 7, '2026-03-15', '2026-03-25', '215', 1000, 'UPI', 'Completed'),
(41, 'Kavita Joshi', '9876502016', 'Appendix Pain', 17, '2026-03-16', '2026-03-26', '216', 1000, 'Card', 'Completed'),
(42, 'Rohit Jain', '9876502017', 'Heart Checkup', 7, '2026-03-17', '2026-03-27', '217', 1000, 'Cash', 'Completed'),
(43, 'Shalini Gupta', '9876502018', 'Burn Injury', 19, '2026-03-18', '2026-03-28', '218', 1000, 'UPI', 'Completed'),
(44, 'Manish Patel', '9876502019', 'Weight Loss', 20, '2026-03-19', '2026-03-29', '219', 1000, 'Cash', 'Completed'),
(45, 'Pooja Shah', '9876502020', 'Back Pain', 7, '2026-03-20', '2026-03-30', '220', 1000, 'Card', 'Completed'),
(46, 'Ajay Kumar', '9876502044', 'Fever', 2, '2026-04-01', '2026-04-10', '244', 1000, 'Cash', 'Completed'),
(47, 'Riya Nair', '9876502045', 'Diabetes', 5, '2026-04-02', '2026-04-11', '245', 1000, 'UPI', 'Completed'),
(48, 'Vishnu Das', '9876502046', 'Fracture', 6, '2026-04-03', '2026-04-12', '246', 1000, 'Card', 'Completed'),
(49, 'Anu Joseph', '9876502047', 'Asthma', 11, '2026-04-04', '2026-04-13', '247', 1000, 'Cash', 'Completed'),
(50, 'Sanjay Menon', '9876502048', 'Kidney Stone', 7, '2026-04-05', '2026-04-14', '248', 1000, 'UPI', 'Completed'),
(51, 'Neha Pillai', '9876502049', 'Migraine', 5, '2026-04-06', '2026-04-15', '249', 1000, 'Card', 'Completed'),
(52, 'Aravind Kumar', '9876502050', 'Skin Allergy', 8, '2026-04-07', '2026-04-16', '250', 1000, 'Cash', 'Completed'),
(53, 'Devika Reddy', '9876502051', 'Typhoid', 2, '2026-04-08', '2026-04-17', '251', 1000, 'UPI', 'Completed'),
(54, 'Rahul Babu', '9876502052', 'Dental Pain', 10, '2026-04-09', '2026-04-18', '252', 1000, 'Card', 'Completed'),
(55, 'Priya Nair', '9876502053', 'Lung Infection', 11, '2026-04-10', '2026-04-19', '253', 1000, 'Cash', 'Completed'),
(56, 'Kiran Kumar', '9876502054', 'Thyroid', 12, '2026-04-11', '2026-04-20', '254', 1000, 'UPI', 'Completed'),
(57, 'Anitha Das', '9876502055', 'Ulcer', 13, '2026-04-12', '2026-04-21', '255', 1000, 'Cash', 'Completed'),
(58, 'Vijay Menon', '9876502056', 'Arthritis', 14, '2026-04-13', '2026-04-22', '256', 1000, 'Card', 'Completed'),
(59, 'Sneha Joseph', '9876502057', 'Cancer Screening', 15, '2026-04-14', '2026-04-23', '257', 1000, 'Cash', 'Completed'),
(60, 'Deepak Kumar', '9876502058', 'Blood Test', 16, '2026-04-15', '2026-04-24', '258', 1000, 'UPI', 'Completed'),
(61, 'Ramesh Pillai', '9876502059', 'Appendix Pain', 17, '2026-04-16', '2026-04-25', '259', 1000, 'Card', 'Completed'),
(62, 'Suma Nair', '9876502060', 'Heart Checkup', 18, '2026-04-17', '2026-04-26', '260', 1000, 'Cash', 'Completed'),
(63, 'Akash Das', '9876502061', 'Burn Injury', 19, '2026-04-18', '2026-04-27', '261', 1000, 'UPI', 'Completed'),
(64, 'Megha Babu', '9876502062', 'Weight Loss', 20, '2026-04-19', '2026-04-28', '262', 1000, 'Cash', 'Completed'),
(65, 'Vinod Kumar', '9876502063', 'Back Pain', 21, '2026-04-20', '2026-04-29', '263', 1000, 'Card', 'Completed'),
(66, 'Arun Nair', '9876502064', 'Chest Pain', 2, '2026-04-21', '2026-04-30', '264', 1000, 'Cash', 'Completed'),
(67, 'Lakshmi Das', '9876502065', 'Fever', 5, '2026-04-22', '2026-05-01', '265', 1000, 'UPI', 'Completed'),
(68, 'Rajesh Kumar', '9876502066', 'Kidney Issue', 9, '2026-04-23', '2026-05-02', '266', 1000, 'Card', 'Completed'),
(69, 'Divya Pillai', '9876502067', 'Migraine', 5, '2026-04-24', '2026-05-03', '267', 1000, 'Cash', 'Completed'),
(70, 'Suresh Menon', '9876502068', 'Asthma', 11, '2026-04-25', '2026-05-04', '268', 1000, 'UPI', 'Completed'),
(71, 'Neethu Reddy', '9876502069', 'Fracture', 6, '2026-04-26', '2026-05-05', '269', 1000, 'Card', 'Completed'),
(72, 'Hari Kumar', '9876502070', 'Diabetes', 5, '2026-04-27', '2026-05-06', '270', 1000, 'Cash', 'Completed'),
(73, 'Bindu Joseph', '9876502071', 'Heart Problem', 2, '2026-04-28', '2026-05-07', '271', 1000, 'UPI', 'Completed'),
(74, 'Sajith Babu', '9876502072', 'Skin Allergy', 8, '2026-04-29', '2026-05-08', '272', 1000, 'Card', 'Completed'),
(75, 'Reena Nair', '9876502073', 'Dental Pain', 10, '2026-04-30', '2026-05-09', '273', 1000, 'Cash', 'Completed'),
(76, 'Mahesh Kumar', '9876502074', 'Typhoid', 2, '2026-05-01', '2026-05-10', '274', 1000, 'UPI', 'Completed'),
(77, 'Kavya Pillai', '9876502075', 'Thyroid', 12, '2026-05-02', '2026-05-11', '275', 1000, 'Card', 'Completed'),
(78, 'Ajith Das', '9876502076', 'Ulcer', 13, '2026-05-03', '2026-05-12', '276', 1000, 'Cash', 'Completed'),
(79, 'Snehalatha Nair', '9876502077', 'Arthritis', 14, '2026-05-04', '2026-05-13', '277', 1000, 'UPI', 'Completed'),
(80, 'Rohini Kumar', '9876502078', 'Cancer Screening', 15, '2026-05-05', '2026-05-14', '278', 1000, 'Card', 'Completed'),
(81, 'Manu Menon', '9876502079', 'Blood Test', 16, '2026-05-06', '2026-05-15', '279', 1000, 'Cash', 'Completed'),
(82, 'Preethi Nair', '9876502080', 'Heart Checkup', 18, '2026-05-07', '2026-05-16', '280', 1000, 'UPI', 'Completed'),
(83, 'Sandeep Kumar', '9876502081', 'Appendix Pain', 17, '2026-05-08', '2026-05-17', '281', 1000, 'Card', 'Completed'),
(84, 'Athira Das', '9876502082', 'Weight Loss', 20, '2026-05-09', '2026-05-18', '282', 1000, 'Cash', 'Completed'),
(85, 'Naveen Babu', '9876502083', 'Back Pain', 21, '2026-05-10', '2026-05-19', '283', 1000, 'UPI', 'Completed'),
(86, 'Deepthi Joseph', '9876502084', 'Chest Pain', 2, '2026-05-11', '2026-05-20', '284', 1000, 'Card', 'Completed'),
(87, 'Jithin Nair', '9876502085', 'Fever', 5, '2026-05-12', '2026-05-21', '285', 1000, 'Cash', 'Completed'),
(88, 'Arathi Kumar', '9876502086', 'Kidney Issue', 9, '2026-05-13', '2026-05-22', '286', 1000, 'UPI', 'Completed'),
(89, 'Ajmal Das', '9876502087', 'Migraine', 5, '2026-05-14', '2026-05-23', '287', 1000, 'Card', 'Completed'),
(90, 'Rincy Babu', '9876502088', 'Asthma', 11, '2026-05-15', '2026-05-24', '288', 1000, 'Cash', 'Completed'),
(91, 'Sujith Menon', '9876502089', 'Fracture', 6, '2026-05-16', '2026-05-25', '289', 1000, 'UPI', 'Completed'),
(92, 'Lekshmi Nair', '9876502090', 'Diabetes', 5, '2026-05-17', '2026-05-26', '290', 1000, 'Card', 'Completed'),
(93, 'Faisal Kumar', '9876502091', 'Heart Problem', 2, '2026-05-18', '2026-05-27', '291', 1000, 'Cash', 'Completed'),
(94, 'Athul Das', '9876502092', 'Skin Allergy', 8, '2026-05-19', '2026-05-28', '292', 1000, 'UPI', 'Completed'),
(95, 'Sini Joseph', '9876502093', 'Dental Pain', 10, '2026-05-20', '2026-05-29', '293', 1000, 'Card', 'Completed'),
(96, 'Nithin Kumar', '9876502096', 'Fever', 2, '2026-05-21', '2026-05-30', '296', 1000, 'Cash', 'Completed'),
(97, 'Anjana Nair', '9876502097', 'Diabetes', 5, '2026-05-22', '2026-05-31', '297', 1000, 'UPI', 'Completed'),
(98, 'Rakesh Pillai', '9876502098', 'Fracture', 6, '2026-05-23', '2026-06-01', '298', 1000, 'Card', 'Completed'),
(99, 'Divya Menon', '9876502099', 'Asthma', 11, '2026-05-24', '2026-06-02', '299', 1000, 'Cash', 'Completed'),
(100, 'Faisal Rahman', '9876502100', 'Kidney Stone', 9, '2026-05-25', '2026-06-03', '300', 1000, 'UPI', 'Completed'),
(101, 'Harish Kumar', '9876502201', 'Fever', 2, '2026-06-01', '2026-06-10', '301', 1000, 'Cash', 'Completed'),
(102, 'Nimisha Nair', '9876502202', 'Diabetes', 5, '2026-06-02', '2026-06-11', '302', 1000, 'UPI', 'Completed'),
(103, 'Arjun Varma', '9876502203', 'Fracture', 6, '2026-06-03', '2026-06-12', '303', 1000, 'Card', 'Completed'),
(104, 'Megha Das', '9876502204', 'Asthma', 11, '2026-06-04', '2026-06-13', '304', 1000, 'Cash', 'Completed'),
(105, 'Shyam Menon', '9876502205', 'Kidney Stone', 9, '2026-06-05', '2026-06-14', '305', 1000, 'UPI', 'Completed'),
(106, 'Divya Pillai', '9876502206', 'Migraine', 5, '2026-06-06', '2026-06-15', '306', 1000, 'Card', 'Completed'),
(107, 'Vishal Kumar', '9876502207', 'Skin Allergy', 8, '2026-06-07', '2026-06-16', '307', 1000, 'Cash', 'Completed'),
(108, 'Anjana Joseph', '9876502208', 'Typhoid', 2, '2026-06-08', '2026-06-17', '308', 1000, 'UPI', 'Completed'),
(109, 'Rahul Babu', '9876502209', 'Dental Pain', 10, '2026-06-09', '2026-06-18', '309', 1000, 'Card', 'Completed'),
(110, 'Priya Nair', '9876502210', 'Lung Infection', 11, '2026-06-10', '2026-06-19', '310', 1000, 'Cash', 'Completed'),
(111, 'Kiran Das', '9876502211', 'Thyroid', 12, '2026-06-11', '2026-06-20', '311', 1000, 'UPI', 'Completed'),
(112, 'Asha Kumar', '9876502212', 'Ulcer', 13, '2026-06-12', '2026-06-21', '312', 1000, 'Cash', 'Completed'),
(113, 'Sanjay Nair', '9876502213', 'Arthritis', 14, '2026-06-13', '2026-06-22', '313', 1000, 'Card', 'Completed'),
(114, 'Lekshmi Menon', '9876502214', 'Cancer Screening', 15, '2026-06-14', '2026-06-23', '314', 1000, 'Cash', 'Completed'),
(115, 'Naveen Das', '9876502215', 'Blood Test', 16, '2026-06-15', '2026-06-24', '315', 1000, 'UPI', 'Completed'),
(116, 'Athira Nair', '9876502216', 'Appendix Pain', 17, '2026-06-16', '2026-06-25', '316', 1000, 'Card', 'Completed'),
(117, 'Sujith Kumar', '9876502217', 'Heart Checkup', 18, '2026-06-17', '2026-06-26', '317', 1000, 'Cash', 'Completed'),
(118, 'Fathima Rahman', '9876502218', 'Burn Injury', 19, '2026-06-18', '2026-06-27', '318', 1000, 'UPI', 'Completed'),
(119, 'Rohini Das', '9876502219', 'Weight Loss', 20, '2026-06-19', '2026-06-28', '319', 1000, 'Cash', 'Completed'),
(120, 'Ajmal Khan', '9876502220', 'Back Pain', 21, '2026-06-20', '2026-06-29', '320', 1000, 'Card', 'Completed'),
(121, 'dfghjkl', '6869696957', 'high fever', 19, '2026-04-13', '0000-00-00', 'PRI-302', 1000, 'UPI', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacy_stock`
--

CREATE TABLE `pharmacy_stock` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `expiry_date` date NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pharmacy_stock`
--

INSERT INTO `pharmacy_stock` (`id`, `item_name`, `category`, `quantity`, `expiry_date`, `unit_price`) VALUES
(1, 'Paracetamol 500mg', 'Medicine', 250, '2026-12-31', 5.00),
(2, 'Amoxicillin 250mg', 'Antibiotic', 8, '2026-06-15', 12.50),
(3, 'Insulin Regular', 'Injection', 45, '2025-05-01', 450.00),
(4, 'Ibuprofen 400mg', 'Medicine', 120, '2027-01-20', 8.00),
(5, 'Sterile Bandages', 'Supply', 300, '2029-10-10', 25.00),
(6, 'Surgical Masks (Box)', 'Supply', 15, '2028-09-12', 150.00),
(7, 'Antiseptic Liquid', 'Supply', 5, '2026-04-10', 85.00),
(8, 'Vitamin C drops', 'Supplement', 60, '2026-08-01', 55.00),
(9, 'Omeprazole 20mg', 'Medicine', 0, '2026-11-15', 18.00),
(10, 'Cotton Wool (Roll)', 'Supply', 85, '2030-01-01', 40.00);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `ward_type` varchar(50) NOT NULL,
  `floor` int(11) DEFAULT 1,
  `bed_count` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_number`, `ward_type`, `floor`, `bed_count`) VALUES
(1, 'ICU-101', 'ICU', 1, 1),
(2, 'ICU-102', 'ICU', 1, 1),
(3, 'ER-101', 'Emergency', 1, 1),
(4, 'ER-102', 'Emergency', 1, 1),
(5, 'WARD-201', 'General', 2, 1),
(6, 'WARD-202', 'General', 2, 1),
(7, 'WARD-203', 'General', 2, 1),
(8, 'WARD-204', 'General', 2, 1),
(9, 'PRI-301', 'Private', 3, 1),
(10, 'PRI-302', 'Private', 3, 1),
(11, 'PRI-303', 'Private', 3, 1),
(12, 'PRI-304', 'Private', 3, 1),
(13, 'DEL-401', 'Deluxe', 4, 1),
(14, 'DEL-402', 'Deluxe', 4, 1),
(15, 'DEL-403', 'Deluxe', 4, 1),
(16, 'DEL-404', 'Deluxe', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL,
  `visitor_name` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `purpose_of_visit` text NOT NULL,
  `whom_to_meet` varchar(100) NOT NULL,
  `check_in_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `check_out_time` datetime DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `fee_amount` int(11) DEFAULT 0,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `visitor_name`, `phone_number`, `purpose_of_visit`, `whom_to_meet`, `check_in_time`, `check_out_time`, `visit_date`, `status`, `patient_id`, `fee_amount`, `payment_method`, `payment_status`) VALUES
(2, 'yadhun', '807829666', 'headache', 'DR KIRAN', '2026-01-29 16:15:36', '2026-03-24 13:05:43', NULL, NULL, NULL, 0, NULL, 'Completed'),
(4, 'arya', '6758584737', 'cold', 'deepk', '2026-02-13 12:43:55', '2026-04-01 16:20:02', NULL, NULL, NULL, 0, NULL, 'Completed'),
(8, 'rohith', '80763527289', 'fever', 'kiran', '2026-02-13 22:21:45', NULL, NULL, NULL, NULL, 0, NULL, 'Completed'),
(9, 'test2', '56565788', 'cold', 'kiran', '2026-02-13 22:22:42', '2026-03-13 00:40:07', NULL, NULL, NULL, 0, NULL, 'Completed'),
(12, 'malavika', '9037272897', 'fever', 'kiran', '2026-03-12 16:35:52', NULL, NULL, NULL, NULL, 0, NULL, 'Completed'),
(13, 'sidharth', '9992345780', 'headache', 'DR RHEA', '2026-03-12 18:10:26', '2026-03-24 13:08:48', NULL, NULL, NULL, 0, NULL, 'Completed'),
(16, 'ayush', '9994536477', 'vomiting,fever', 'DR Suresh', '2026-03-12 18:27:47', '2026-04-02 15:33:07', NULL, NULL, NULL, 0, NULL, 'Completed'),
(17, 'sushith', '9845678970', 'Breathing issue', 'DR RHEA', '2026-03-12 18:37:10', NULL, '2026-03-13', NULL, NULL, 0, NULL, 'Completed'),
(18, 'keerthana', '8067438990', 'cold and migraine', 'DR Arya', '2026-03-12 19:18:49', NULL, '2026-03-13', NULL, NULL, 0, NULL, 'Completed'),
(19, 'anusree', '9856125570', 'high fever', 'DR Rahul', '2026-03-12 19:28:22', NULL, '2026-03-13', NULL, NULL, 0, NULL, 'Completed'),
(20, 'sradha', '7966543201', 'headache', 'DR Rhea', '2026-03-12 19:33:54', '2026-03-24 13:08:54', '2026-03-13', NULL, NULL, 0, NULL, 'Completed'),
(21, 'yadhun', '8078296188', 'for giving food', '', '2026-03-24 07:03:58', NULL, '2026-03-24', NULL, 4, 0, NULL, 'Completed'),
(23, 'ragil', '8902134003', 'checking', '', '2026-03-24 07:12:46', '2026-03-24 13:08:58', '2026-03-24', NULL, 4, 0, NULL, 'Completed'),
(27, 'aarav rk', '6705421079', 'for some result showing', 'Dr. Rahul Menon', '2026-04-02 08:53:31', NULL, '2026-04-02', NULL, NULL, 300, 'UPI', 'Completed'),
(28, 'Rohit Sharma', '9123400001', 'Doctor Consultation', 'Dr Arya', '2026-04-01 03:30:00', '2026-04-01 09:30:00', '2026-04-01', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(29, 'Neha Gupta', '9123400002', 'Visit Relative', 'Patient Visit', '2026-04-01 04:30:00', '2026-04-01 10:40:00', '2026-04-01', 'Checked Out', 5, 0, 'Cash', 'Completed'),
(30, 'Amit Verma', '9123400003', 'Doctor Consultation', 'Dr Riazil', '2026-04-02 03:40:00', '2026-04-02 09:45:00', '2026-04-02', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(31, 'Pooja Singh', '9123400004', 'Visit Relative', 'Patient Visit', '2026-04-02 05:00:00', '2026-04-02 11:05:00', '2026-04-02', 'Checked Out', 8, 0, 'Cash', 'Completed'),
(32, 'Manoj Patel', '9123400005', 'Doctor Consultation', 'Dr Suresh', '2026-04-03 03:50:00', '2026-04-03 09:50:00', '2026-04-03', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(33, 'Kavita Shah', '9123400006', 'Visit Relative', 'Patient Visit', '2026-04-03 05:30:00', '2026-04-03 11:40:00', '2026-04-03', 'Checked Out', 12, 0, 'Cash', 'Completed'),
(34, 'Sandeep Yadav', '9123400007', 'Doctor Consultation', 'Dr Rhea', '2026-04-04 03:35:00', '2026-04-04 09:35:00', '2026-04-04', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(35, 'Rekha Jain', '9123400008', 'Visit Relative', 'Patient Visit', '2026-04-04 05:15:00', '2026-04-04 11:15:00', '2026-04-04', 'Checked Out', 15, 0, 'Cash', 'Completed'),
(36, 'Vikas Mehta', '9123400009', 'Doctor Consultation', 'Dr Arya', '2026-04-05 03:40:00', '2026-04-05 09:40:00', '2026-04-05', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(37, 'Sunita Nair', '9123400010', 'Visit Relative', 'Patient Visit', '2026-04-05 05:35:00', '2026-04-05 11:35:00', '2026-04-05', 'Checked Out', 18, 0, 'Cash', 'Completed'),
(38, 'Arvind Kapoor', '9123400011', 'Doctor Consultation', 'Dr Riazil', '2026-04-06 03:30:00', '2026-04-06 09:35:00', '2026-04-06', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(39, 'Jyoti Mishra', '9123400012', 'Visit Relative', 'Patient Visit', '2026-04-06 04:40:00', '2026-04-06 10:45:00', '2026-04-06', 'Checked Out', 22, 0, 'Cash', 'Completed'),
(40, 'Naveen Agarwal', '9123400013', 'Doctor Consultation', 'Dr Suresh', '2026-04-07 03:35:00', '2026-04-07 09:40:00', '2026-04-07', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(41, 'Ritu Bansal', '9123400014', 'Visit Relative', 'Patient Visit', '2026-04-07 05:00:00', '2026-04-07 11:00:00', '2026-04-07', 'Checked Out', 25, 0, 'Cash', 'Completed'),
(42, 'Harpreet Singh', '9123400015', 'Doctor Consultation', 'Dr Arya', '2026-04-08 03:45:00', '2026-04-08 09:45:00', '2026-04-08', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(43, 'Komal Arora', '9123400016', 'Visit Relative', 'Patient Visit', '2026-04-08 05:30:00', '2026-04-08 11:35:00', '2026-04-08', 'Checked Out', 28, 0, 'Cash', 'Completed'),
(44, 'Deepak Chauhan', '9123400017', 'Doctor Consultation', 'Dr Rhea', '2026-04-09 03:35:00', '2026-04-09 09:30:00', '2026-04-09', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(45, 'Seema Tiwari', '9123400018', 'Visit Relative', 'Patient Visit', '2026-04-09 05:10:00', '2026-04-09 11:10:00', '2026-04-09', 'Checked Out', 30, 0, 'Cash', 'Completed'),
(46, 'Ashok Verma', '9123400019', 'Doctor Consultation', 'Dr Riazil', '2026-04-10 03:30:00', '2026-04-10 09:30:00', '2026-04-10', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(47, 'Bhavana Joshi', '9123400020', 'Visit Relative', 'Patient Visit', '2026-04-10 05:15:00', '2026-04-10 11:20:00', '2026-04-10', 'Checked Out', 33, 0, 'Cash', 'Completed'),
(48, 'Sanjiv Nanda', '9123400021', 'Doctor Consultation', 'Dr Suresh', '2026-04-11 03:40:00', '2026-04-11 09:40:00', '2026-04-11', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(49, 'Alka Rathi', '9123400022', 'Visit Relative', 'Patient Visit', '2026-04-11 04:50:00', '2026-04-11 10:55:00', '2026-04-11', 'Checked Out', 36, 0, 'Cash', 'Completed'),
(50, 'Prakash Yadav', '9123400023', 'Doctor Consultation', 'Dr Arya', '2026-04-12 03:30:00', '2026-04-12 09:30:00', '2026-04-12', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(51, 'Manisha Gupta', '9123400024', 'Visit Relative', 'Patient Visit', '2026-04-12 05:05:00', '2026-04-12 11:05:00', '2026-04-12', 'Checked Out', 39, 0, 'Cash', 'Completed'),
(52, 'Rohit Kulkarni', '9123400025', 'Doctor Consultation', 'Dr Rhea', '2026-04-13 03:45:00', '2026-04-13 09:45:00', '2026-04-13', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(53, 'Snehal Patil', '9123400026', 'Visit Relative', 'Patient Visit', '2026-04-13 05:20:00', '2026-04-13 11:25:00', '2026-04-13', 'Checked Out', 42, 0, 'Cash', 'Completed'),
(54, 'Mahesh Pawar', '9123400027', 'Doctor Consultation', 'Dr Riazil', '2026-04-14 03:40:00', '2026-04-14 09:40:00', '2026-04-14', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(55, 'Anita Shinde', '9123400028', 'Visit Relative', 'Patient Visit', '2026-04-14 05:10:00', '2026-04-14 11:10:00', '2026-04-14', 'Checked Out', 45, 0, 'Cash', 'Completed'),
(56, 'Sunil Jadhav', '9123400029', 'Doctor Consultation', 'Dr Suresh', '2026-04-15 03:35:00', '2026-04-15 09:30:00', '2026-04-15', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(57, 'Varsha More', '9123400030', 'Visit Relative', 'Patient Visit', '2026-04-15 05:00:00', '2026-04-15 11:05:00', '2026-04-15', 'Checked Out', 48, 0, 'Cash', 'Completed'),
(58, 'Rahul Deshmukh', '9123400031', 'Doctor Consultation', 'Dr Arya', '2026-04-16 03:30:00', '2026-04-16 09:30:00', '2026-04-16', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(59, 'Sneha Kulkarni', '9123400032', 'Visit Relative', 'Patient Visit', '2026-04-16 04:45:00', '2026-04-16 10:45:00', '2026-04-16', 'Checked Out', 52, 0, 'Cash', 'Completed'),
(60, 'Vikrant Shetty', '9123400033', 'Doctor Consultation', 'Dr Riazil', '2026-04-17 03:35:00', '2026-04-17 09:40:00', '2026-04-17', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(61, 'Anjali Rao', '9123400034', 'Visit Relative', 'Patient Visit', '2026-04-17 05:00:00', '2026-04-17 11:05:00', '2026-04-17', 'Checked Out', 55, 0, 'Cash', 'Completed'),
(62, 'Manish Bhat', '9123400035', 'Doctor Consultation', 'Dr Suresh', '2026-04-18 03:50:00', '2026-04-18 09:50:00', '2026-04-18', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(63, 'Deepika Nambiar', '9123400036', 'Visit Relative', 'Patient Visit', '2026-04-18 05:30:00', '2026-04-18 11:40:00', '2026-04-18', 'Checked Out', 58, 0, 'Cash', 'Completed'),
(64, 'Rohit Chavan', '9123400037', 'Doctor Consultation', 'Dr Rhea', '2026-04-19 03:40:00', '2026-04-19 09:35:00', '2026-04-19', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(65, 'Shilpa Naidu', '9123400038', 'Visit Relative', 'Patient Visit', '2026-04-19 05:10:00', '2026-04-19 11:10:00', '2026-04-19', 'Checked Out', 60, 0, 'Cash', 'Completed'),
(66, 'Arun Pillai', '9123400039', 'Doctor Consultation', 'Dr Arya', '2026-04-20 03:45:00', '2026-04-20 09:45:00', '2026-04-20', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(67, 'Neethu Varghese', '9123400040', 'Visit Relative', 'Patient Visit', '2026-04-20 05:40:00', '2026-04-20 11:45:00', '2026-04-20', 'Checked Out', 63, 0, 'Cash', 'Completed'),
(68, 'Karthik Reddy', '9123400041', 'Doctor Consultation', 'Dr Riazil', '2026-04-21 03:35:00', '2026-04-21 09:30:00', '2026-04-21', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(69, 'Lakshmi Menon', '9123400042', 'Visit Relative', 'Patient Visit', '2026-04-21 04:50:00', '2026-04-21 10:55:00', '2026-04-21', 'Checked Out', 66, 0, 'Cash', 'Completed'),
(70, 'Ajith Nair', '9123400043', 'Doctor Consultation', 'Dr Suresh', '2026-04-22 03:55:00', '2026-04-22 09:50:00', '2026-04-22', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(71, 'Divya Thomas', '9123400044', 'Visit Relative', 'Patient Visit', '2026-04-22 05:15:00', '2026-04-22 11:15:00', '2026-04-22', 'Checked Out', 68, 0, 'Cash', 'Completed'),
(72, 'Vishal Mathew', '9123400045', 'Doctor Consultation', 'Dr Rhea', '2026-04-23 03:40:00', '2026-04-23 09:40:00', '2026-04-23', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(73, 'Reshma Joseph', '9123400046', 'Visit Relative', 'Patient Visit', '2026-04-23 05:35:00', '2026-04-23 11:35:00', '2026-04-23', 'Checked Out', 70, 0, 'Cash', 'Completed'),
(74, 'Sunil Fernandes', '9123400047', 'Doctor Consultation', 'Dr Arya', '2026-04-24 03:30:00', '2026-04-24 09:25:00', '2026-04-24', 'Checked Out', NULL, 300, 'UPI', 'Completed'),
(75, 'Maria Dsouza', '9123400048', 'Visit Relative', 'Patient Visit', '2026-04-24 05:00:00', '2026-04-24 11:00:00', '2026-04-24', 'Checked Out', 73, 0, 'Cash', 'Completed'),
(76, 'Nikhil Shekhar', '9123400049', 'Doctor Consultation', 'Dr Riazil', '2026-04-25 03:35:00', '2026-04-25 09:35:00', '2026-04-25', 'Checked Out', NULL, 300, 'Card', 'Completed'),
(77, 'Anusha Babu', '9123400050', 'Visit Relative', 'Patient Visit', '2026-04-25 05:10:00', '2026-04-25 11:10:00', '2026-04-25', 'Checked Out', 75, 0, 'Cash', 'Completed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_leaves`
--
ALTER TABLE `doctor_leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medical_history`
--
ALTER TABLE `medical_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pharmacy_stock`
--
ALTER TABLE `pharmacy_stock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_number` (`room_number`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_number_2` (`phone_number`),
  ADD KEY `phone_number` (`phone_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `doctor_leaves`
--
ALTER TABLE `doctor_leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_history`
--
ALTER TABLE `medical_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `pharmacy_stock`
--
ALTER TABLE `pharmacy_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `doctor_leaves`
--
ALTER TABLE `doctor_leaves`
  ADD CONSTRAINT `doctor_leaves_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_history`
--
ALTER TABLE `medical_history`
  ADD CONSTRAINT `medical_history_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_history_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;
--
-- Database: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Table structure for table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Table structure for table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Table structure for table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Table structure for table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

--
-- Dumping data for table `pma__export_templates`
--

INSERT INTO `pma__export_templates` (`id`, `username`, `export_type`, `template_name`, `template_data`) VALUES
(1, 'root', 'server', 'hospital', '{\"quick_or_custom\":\"quick\",\"what\":\"sql\",\"db_select[]\":[\"hospital_db\",\"phpmyadmin\",\"test\"],\"aliases_new\":\"\",\"output_format\":\"sendit\",\"filename_template\":\"@SERVER@\",\"remember_template\":\"on\",\"charset\":\"utf-8\",\"compression\":\"none\",\"maxsize\":\"\",\"codegen_structure_or_data\":\"data\",\"codegen_format\":\"0\",\"csv_separator\":\",\",\"csv_enclosed\":\"\\\"\",\"csv_escaped\":\"\\\"\",\"csv_terminated\":\"AUTO\",\"csv_null\":\"NULL\",\"csv_columns\":\"something\",\"csv_structure_or_data\":\"data\",\"excel_null\":\"NULL\",\"excel_columns\":\"something\",\"excel_edition\":\"win\",\"excel_structure_or_data\":\"data\",\"json_structure_or_data\":\"data\",\"json_unicode\":\"something\",\"latex_caption\":\"something\",\"latex_structure_or_data\":\"structure_and_data\",\"latex_structure_caption\":\"Structure of table @TABLE@\",\"latex_structure_continued_caption\":\"Structure of table @TABLE@ (continued)\",\"latex_structure_label\":\"tab:@TABLE@-structure\",\"latex_relation\":\"something\",\"latex_comments\":\"something\",\"latex_mime\":\"something\",\"latex_columns\":\"something\",\"latex_data_caption\":\"Content of table @TABLE@\",\"latex_data_continued_caption\":\"Content of table @TABLE@ (continued)\",\"latex_data_label\":\"tab:@TABLE@-data\",\"latex_null\":\"\\\\textit{NULL}\",\"mediawiki_structure_or_data\":\"data\",\"mediawiki_caption\":\"something\",\"mediawiki_headers\":\"something\",\"htmlword_structure_or_data\":\"structure_and_data\",\"htmlword_null\":\"NULL\",\"ods_null\":\"NULL\",\"ods_structure_or_data\":\"data\",\"odt_structure_or_data\":\"structure_and_data\",\"odt_relation\":\"something\",\"odt_comments\":\"something\",\"odt_mime\":\"something\",\"odt_columns\":\"something\",\"odt_null\":\"NULL\",\"pdf_report_title\":\"\",\"pdf_structure_or_data\":\"data\",\"phparray_structure_or_data\":\"data\",\"sql_include_comments\":\"something\",\"sql_header_comment\":\"\",\"sql_use_transaction\":\"something\",\"sql_compatibility\":\"NONE\",\"sql_structure_or_data\":\"structure_and_data\",\"sql_create_table\":\"something\",\"sql_auto_increment\":\"something\",\"sql_create_view\":\"something\",\"sql_create_trigger\":\"something\",\"sql_backquotes\":\"something\",\"sql_type\":\"INSERT\",\"sql_insert_syntax\":\"both\",\"sql_max_query_size\":\"50000\",\"sql_hex_for_binary\":\"something\",\"sql_utc_time\":\"something\",\"texytext_structure_or_data\":\"structure_and_data\",\"texytext_null\":\"NULL\",\"yaml_structure_or_data\":\"data\",\"\":null,\"as_separate_files\":null,\"csv_removeCRLF\":null,\"excel_removeCRLF\":null,\"json_pretty_print\":null,\"htmlword_columns\":null,\"ods_columns\":null,\"sql_dates\":null,\"sql_relation\":null,\"sql_mime\":null,\"sql_disable_fk\":null,\"sql_views_as_tables\":null,\"sql_metadata\":null,\"sql_drop_database\":null,\"sql_drop_table\":null,\"sql_if_not_exists\":null,\"sql_simple_view_export\":null,\"sql_view_current_user\":null,\"sql_or_replace_view\":null,\"sql_procedure_function\":null,\"sql_truncate\":null,\"sql_delayed\":null,\"sql_ignore\":null,\"texytext_columns\":null}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Table structure for table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Table structure for table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Dumping data for table `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"hospital_db\",\"table\":\"visitors\"},{\"db\":\"hospital_db\",\"table\":\"patients\"},{\"db\":\"hospital_db\",\"table\":\"doctors\"},{\"db\":\"hospital_db\",\"table\":\"admin\"},{\"db\":\"hospital_db\",\"table\":\"appointments\"},{\"db\":\"hosptial_db\",\"table\":\"visitors\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Table structure for table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

--
-- Dumping data for table `pma__table_uiprefs`
--

INSERT INTO `pma__table_uiprefs` (`username`, `db_name`, `table_name`, `prefs`, `last_update`) VALUES
('root', 'hospital_db', 'visitors', '{\"sorted_col\":\"`visitors`.`visit_date` DESC\"}', '2026-02-14 04:30:44');

-- --------------------------------------------------------

--
-- Table structure for table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Dumping data for table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2026-04-23 07:28:26', '{\"Console\\/Mode\":\"collapse\",\"lang\":\"en_GB\"}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Table structure for table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Indexes for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Indexes for table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Indexes for table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Indexes for table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Indexes for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Indexes for table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Indexes for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Indexes for table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Indexes for table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Indexes for table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Indexes for table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Indexes for table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Indexes for table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
