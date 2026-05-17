-- CCM - Construction Contracts Management Database Schema
-- Database: contractmanagement
-- Copyright: Anacleto Melo

CREATE DATABASE IF NOT EXISTS contractmanagement;
USE contractmanagement;

-- Table: disciplines
CREATE TABLE IF NOT EXISTS disciplines (
    DisciplineID INT AUTO_INCREMENT PRIMARY KEY,
    DisciplineType VARCHAR(100) NOT NULL UNIQUE
);

-- Insert discipline types
INSERT INTO disciplines (DisciplineType) VALUES 
('Architecture'),
('Structural'),
('Electricity'),
('Telecommunications'),
('HVAC'),
('Landscape');

-- Table: submissions
CREATE TABLE IF NOT EXISTS submissions (
    SubmissionID INT AUTO_INCREMENT PRIMARY KEY,
    SubmissionType VARCHAR(100) NOT NULL UNIQUE
);

-- Insert submission types
INSERT INTO submissions (SubmissionType) VALUES 
('Fame'),
('Additional works'),
('Interin Payment'),
('Request for Approval'),
('Extension of Time');

-- Table: emissions
CREATE TABLE IF NOT EXISTS emissions (
    EmissionID INT AUTO_INCREMENT PRIMARY KEY,
    EmissionType VARCHAR(100) NOT NULL UNIQUE
);

-- Insert emission types
INSERT INTO emissions (EmissionType) VALUES 
('Approval'),
('Non-conformity'),
('Order'),
('Request of information');

-- Table: usertypes
CREATE TABLE IF NOT EXISTS usertypes (
    UserTypeID INT AUTO_INCREMENT PRIMARY KEY,
    UserTypename VARCHAR(100) NOT NULL UNIQUE,
    UserPermissions TEXT
);

-- Insert user types
INSERT INTO usertypes (UserTypename, UserPermissions) VALUES 
('Admin', 'Full access to all modules'),
('ProjectManager', 'Access to Manager modules: sites, contracts, contractors'),
('Supervisor', 'Access to Submissions modules'),
('Employer', 'Read access to all modules'),
('SiteEngineer', 'Access to Submissions and Emissions modules');

-- Table: approvaltypes
CREATE TABLE IF NOT EXISTS approvaltypes (
    approvalTypeID INT AUTO_INCREMENT PRIMARY KEY,
    ApprovalType VARCHAR(100) NOT NULL UNIQUE
);

-- Insert approval types
INSERT INTO approvaltypes (ApprovalType) VALUES 
('Approved'),
('Not Approved'),
('Approved with conditions');

-- Table: orderstatus
CREATE TABLE IF NOT EXISTS orderstatus (
    OrderStatusID INT AUTO_INCREMENT PRIMARY KEY,
    OrderStatusName VARCHAR(100) NOT NULL UNIQUE
);

-- Insert order status
INSERT INTO orderstatus (OrderStatusName) VALUES 
('Pending'),
('Solved'),
('Eliminated');

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    UserName VARCHAR(100) NOT NULL UNIQUE,
    userPass VARCHAR(255) NOT NULL,
    UserType VARCHAR(100) NOT NULL,
    UserPhoto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserType) REFERENCES usertypes(UserTypename)
);

-- Table: sites
CREATE TABLE IF NOT EXISTS sites (
    SiteID INT AUTO_INCREMENT PRIMARY KEY,
    SiteRef VARCHAR(50) NOT NULL UNIQUE,
    SiteName VARCHAR(200) NOT NULL,
    SiteAddress TEXT,
    SiteEmployer VARCHAR(200),
    SiteDescription TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: projects
CREATE TABLE IF NOT EXISTS projects (
    ProjID INT AUTO_INCREMENT PRIMARY KEY,
    ProjRef VARCHAR(50) NOT NULL UNIQUE,
    SiteName VARCHAR(200),
    ProjName VARCHAR(200) NOT NULL,
    ProjAddress TEXT,
    ProjEmployer VARCHAR(200),
    ProjDescription TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (SiteName) REFERENCES sites(SiteName)
);

-- Table: contractors
CREATE TABLE IF NOT EXISTS contractors (
    ContractorID INT AUTO_INCREMENT PRIMARY KEY,
    ContractorRef VARCHAR(50) NOT NULL UNIQUE,
    ContractortName VARCHAR(200) NOT NULL,
    ContractorScope TEXT,
    ContractorAddress TEXT,
    ContractorRep VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: contracts
CREATE TABLE IF NOT EXISTS contracts (
    ContractID INT AUTO_INCREMENT PRIMARY KEY,
    ContractRef VARCHAR(50) NOT NULL UNIQUE,
    ProjectName VARCHAR(200),
    ContractName VARCHAR(200) NOT NULL,
    ContractAmount DECIMAL(15,2),
    ContractDescription TEXT,
    ContractDuration INT,
    ContractStartDate DATE,
    ContractorName VARCHAR(200),
    ProjName VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (ContractorName) REFERENCES contractors(ContractortName),
    FOREIGN KEY (ProjName) REFERENCES projects(ProjName)
);

-- Table: fames
CREATE TABLE IF NOT EXISTS fames (
    FameID INT AUTO_INCREMENT PRIMARY KEY,
    FameRef VARCHAR(50) NOT NULL UNIQUE,
    FameDate DATE,
    DisciplineType VARCHAR(100),
    ProjectName VARCHAR(200),
    FameMat VARCHAR(200),
    FameBrand VARCHAR(200),
    FameModel VARCHAR(200),
    FameLocal VARCHAR(200),
    FameQuant DECIMAL(10,2),
    SubmissionType VARCHAR(100),
    FameDocs TEXT,
    FamePhotoSample VARCHAR(255),
    FameSample VARCHAR(100),
    FameSourceCountry VARCHAR(100),
    FameSupplier VARCHAR(200),
    Fameattachments VARCHAR(255),
    FameUpload VARCHAR(255),
    FameApprovDate DATE,
    ContractName VARCHAR(200),
    SubmType VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (DisciplineType) REFERENCES disciplines(DisciplineType),
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (SubmissionType) REFERENCES submissions(SubmissionType),
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName),
    FOREIGN KEY (SubmType) REFERENCES submissions(SubmissionType)
);

-- Table: interinpayments
CREATE TABLE IF NOT EXISTS interinpayments (
    InterinPaymentID INT AUTO_INCREMENT PRIMARY KEY,
    ContractID INT,
    InterinPayDate DATE,
    InterinPaymentRef VARCHAR(50),
    InterinPaymentAmount DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractID) REFERENCES contracts(ContractID)
);

-- Table: additionalworks
CREATE TABLE IF NOT EXISTS additionalworks (
    AdditionalID INT AUTO_INCREMENT PRIMARY KEY,
    ContractName VARCHAR(200),
    AdditionalRef VARCHAR(50),
    AdditionalSource VARCHAR(200),
    AdditionalAmount DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName)
);

-- Table: rfis
CREATE TABLE IF NOT EXISTS rfis (
    RifID INT AUTO_INCREMENT PRIMARY KEY,
    ContractID INT,
    RifRef VARCHAR(50),
    RifDate DATE,
    RifDescription TEXT,
    RifStatus VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractID) REFERENCES contracts(ContractID)
);

-- Table: timeextensions
CREATE TABLE IF NOT EXISTS timeextensions (
    TimeextensionID INT AUTO_INCREMENT PRIMARY KEY,
    ContractName VARCHAR(200),
    TimeExtensionRef VARCHAR(50),
    TimeExtensionDays INT,
    TimeExtensionReason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName)
);

-- Table: approvals
CREATE TABLE IF NOT EXISTS approvals (
    ApprovalID INT AUTO_INCREMENT PRIMARY KEY,
    ContractName VARCHAR(200),
    emissionType VARCHAR(100),
    approvalDate DATE,
    ApprovalType VARCHAR(100),
    ApprovalCondition TEXT,
    NonApprovedReason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName),
    FOREIGN KEY (emissionType) REFERENCES emissions(EmissionType),
    FOREIGN KEY (ApprovalType) REFERENCES approvaltypes(ApprovalType)
);

-- Table: orders
CREATE TABLE IF NOT EXISTS orders (
    OrderID INT AUTO_INCREMENT PRIMARY KEY,
    ContractName VARCHAR(200),
    OrderDate DATE,
    OrderRef VARCHAR(50),
    OrderDescription TEXT,
    OrderReplyDate DATE,
    OrderStatus VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName),
    FOREIGN KEY (OrderStatus) REFERENCES orderstatus(OrderStatusName)
);

-- Table: nonconformities
CREATE TABLE IF NOT EXISTS nonconformities (
    NonconformitieID INT AUTO_INCREMENT PRIMARY KEY,
    NonConformitieRef VARCHAR(50),
    ProjectName VARCHAR(200),
    DisciplineType VARCHAR(100),
    NonConformitieDescription TEXT,
    NonConformitieDate DATE,
    NonConformitieTime INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (DisciplineType) REFERENCES disciplines(DisciplineType)
);

-- Table: requestinformations
CREATE TABLE IF NOT EXISTS requestinformations (
    RequestInformationID INT AUTO_INCREMENT PRIMARY KEY,
    RequestInformationRef VARCHAR(50),
    ProjectName VARCHAR(200),
    DisciplineType VARCHAR(100),
    RequestInformationDescription TEXT,
    RequestInformationDate DATE,
    RequestInformationTime INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (DisciplineType) REFERENCES disciplines(DisciplineType)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (UserName, userPass, UserType) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin');
