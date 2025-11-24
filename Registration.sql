-- UC ICT Congress Registration System Database
-- Create Database
CREATE DATABASE IF NOT EXISTS crud_db;

-- Use Database
USE crud_db;

-- Create Registration Table
CREATE TABLE IF NOT EXISTS Registration (
    idNum VARCHAR(50) PRIMARY KEY,
    campus VARCHAR(50),
    studFName VARCHAR(50),
    studLName VARCHAR(50),
    amountPaid DECIMAL(10,2),
    attended VARCHAR(10) DEFAULT 'No'
);

-- Sample Data (Optional)
INSERT INTO Registration (idNum, campus, studFName, studLName, amountPaid, attended) VALUES 
('1234567', 'LM', 'Paul', 'Ypanto', 425.00, 'No'),
('2345678', 'Banilad', 'Janeth', 'Borja', 400.00, 'Yes'),
('3456789', 'Main', 'John', 'Doe', 400.00, 'No'),
('9876543', 'Banilad', 'Rey', 'Argate', 400.00, 'No');

-- CRUD SQL Commands Reference:

-- CREATE (Insert)
INSERT INTO Registration (idNum, campus, studFName, studLName, amountPaid, attended) 
VALUES ('1111111', 'Main', 'First', 'Last', 400.00, 'No');

-- READ (Select)
SELECT * FROM Registration;
SELECT * FROM Registration WHERE idNum = '1234567';
SELECT * FROM Registration WHERE campus = 'Banilad';
SELECT * FROM Registration WHERE attended = 'Yes';

-- UPDATE
UPDATE Registration 
SET campus = 'Main', studFName = 'Updated', studLName = 'Name', amountPaid = 450.00 
WHERE idNum = '1234567';

UPDATE Registration 
SET attended = 'Yes' 
WHERE idNum = '1234567';

-- DELETE
DELETE FROM Registration WHERE idNum = '1234567';
DELETE FROM Registration WHERE campus = 'Main';
DELETE FROM Registration;  -- Deletes all records

