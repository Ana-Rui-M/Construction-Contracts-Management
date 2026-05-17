-- CCM - Construction Contracts Management Database Schema
-- Database: SQLite (file-based, no MySQL server required)
-- Copyright: Anacleto Melo

-- Table: disciplines
CREATE TABLE IF NOT EXISTS disciplines (
    DisciplineID INTEGER PRIMARY KEY AUTOINCREMENT,
    DisciplineType TEXT NOT NULL UNIQUE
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
    SubmissionID INTEGER PRIMARY KEY AUTOINCREMENT,
    SubmissionType TEXT NOT NULL UNIQUE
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
    EmissionID INTEGER PRIMARY KEY AUTOINCREMENT,
    EmissionType TEXT NOT NULL UNIQUE
);

-- Insert emission types
INSERT INTO emissions (EmissionType) VALUES 
('Approval'),
('Non-conformity'),
('Order'),
('Request of information');

-- Table: usertypes
CREATE TABLE IF NOT EXISTS usertypes (
    UserTypeID INTEGER PRIMARY KEY AUTOINCREMENT,
    UserTypename TEXT NOT NULL UNIQUE,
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
    approvalTypeID INTEGER PRIMARY KEY AUTOINCREMENT,
    ApprovalType TEXT NOT NULL UNIQUE
);

-- Insert approval types
INSERT INTO approvaltypes (ApprovalType) VALUES 
('Approved'),
('Not Approved'),
('Approved with conditions');

-- Table: orderstatus
CREATE TABLE IF NOT EXISTS orderstatus (
    OrderStatusID INTEGER PRIMARY KEY AUTOINCREMENT,
    OrderStatusName TEXT NOT NULL UNIQUE
);

-- Insert order status
INSERT INTO orderstatus (OrderStatusName) VALUES 
('Pending'),
('Solved'),
('Eliminated');

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    UserID INTEGER PRIMARY KEY AUTOINCREMENT,
    UserName TEXT NOT NULL UNIQUE,
    userPass TEXT NOT NULL,
    UserType TEXT NOT NULL,
    UserPhoto TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserType) REFERENCES usertypes(UserTypename)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (UserName, userPass, UserType) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin');

-- Table: sites
CREATE TABLE IF NOT EXISTS sites (
    SiteID INTEGER PRIMARY KEY AUTOINCREMENT,
    SiteRef TEXT NOT NULL UNIQUE,
    SiteName TEXT NOT NULL,
    SiteAddress TEXT,
    SiteEmployer TEXT,
    SiteDescription TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: projects
CREATE TABLE IF NOT EXISTS projects (
    ProjID INTEGER PRIMARY KEY AUTOINCREMENT,
    ProjRef TEXT NOT NULL UNIQUE,
    SiteName TEXT,
    ProjName TEXT NOT NULL,
    ProjAddress TEXT,
    ProjEmployer TEXT,
    ProjDescription TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (SiteName) REFERENCES sites(SiteName)
);

-- Table: contractors
CREATE TABLE IF NOT EXISTS contractors (
    ContractorID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractorRef TEXT NOT NULL UNIQUE,
    ContractortName TEXT NOT NULL,
    ContractorScope TEXT,
    ContractorAddress TEXT,
    ContractorRep TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: contracts
CREATE TABLE IF NOT EXISTS contracts (
    ContractID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractRef TEXT NOT NULL UNIQUE,
    ProjectName TEXT,
    ContractName TEXT NOT NULL,
    ContractAmount REAL,
    ContractDescription TEXT,
    ContractDuration INTEGER,
    ContractStartDate TEXT,
    ContractorName TEXT,
    ProjName TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (ContractorName) REFERENCES contractors(ContractortName),
    FOREIGN KEY (ProjName) REFERENCES projects(ProjName)
);

-- Table: fames
CREATE TABLE IF NOT EXISTS fames (
    FameID INTEGER PRIMARY KEY AUTOINCREMENT,
    FameRef TEXT NOT NULL UNIQUE,
    FameDate TEXT,
    DisciplineType TEXT,
    ProjectName TEXT,
    FameMat TEXT,
    FameBrand TEXT,
    FameModel TEXT,
    FameLocal TEXT,
    FameQuant REAL,
    SubmissionType TEXT,
    FameDocs TEXT,
    FamePhotoSample TEXT,
    FameSample TEXT,
    FameSourceCountry TEXT,
    FameSupplier TEXT,
    Fameattachments TEXT,
    FameUpload TEXT,
    FameApprovDate TEXT,
    ContractName TEXT,
    SubmType TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (DisciplineType) REFERENCES disciplines(DisciplineType),
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (SubmissionType) REFERENCES submissions(SubmissionType),
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName),
    FOREIGN KEY (SubmType) REFERENCES submissions(SubmissionType)
);

-- Table: interinpayments
CREATE TABLE IF NOT EXISTS interinpayments (
    InterinPaymentID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractID INTEGER,
    InterinPayDate TEXT,
    InterinPaymentRef TEXT,
    InterinPaymentAmount REAL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractID) REFERENCES contracts(ContractID)
);

-- Table: additionalworks
CREATE TABLE IF NOT EXISTS additionalworks (
    AdditionalID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractName TEXT,
    AdditionalRef TEXT,
    AdditionalSource TEXT,
    AdditionalAmount REAL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName)
);

-- Table: rfis
CREATE TABLE IF NOT EXISTS rfis (
    RifID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractID INTEGER,
    RifRef TEXT,
    RifDate TEXT,
    RifDescription TEXT,
    RifStatus TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractID) REFERENCES contracts(ContractID)
);

-- Table: timeextensions
CREATE TABLE IF NOT EXISTS timeextensions (
    TimeextensionID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractName TEXT,
    TimeExtensionRef TEXT,
    TimeExtensionDays INTEGER,
    TimeExtensionReason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName)
);

-- Table: approvals
CREATE TABLE IF NOT EXISTS approvals (
    ApprovalID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractName TEXT,
    emissionType TEXT,
    approvalDate TEXT,
    ApprovalType TEXT,
    ApprovalCondition TEXT,
    NonApprovedReason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName),
    FOREIGN KEY (emissionType) REFERENCES emissions(EmissionType),
    FOREIGN KEY (ApprovalType) REFERENCES approvaltypes(ApprovalType)
);

-- Table: orders
CREATE TABLE IF NOT EXISTS orders (
    OrderID INTEGER PRIMARY KEY AUTOINCREMENT,
    ContractName TEXT,
    OrderDate TEXT,
    OrderRef TEXT,
    OrderDescription TEXT,
    OrderReplyDate TEXT,
    OrderStatus TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ContractName) REFERENCES contracts(ContractName),
    FOREIGN KEY (OrderStatus) REFERENCES orderstatus(OrderStatusName)
);

-- Table: nonconformities
CREATE TABLE IF NOT EXISTS nonconformities (
    NonconformitieID INTEGER PRIMARY KEY AUTOINCREMENT,
    NonConformitieRef TEXT,
    ProjectName TEXT,
    DisciplineType TEXT,
    NonConformitieDescription TEXT,
    NonConformitieDate TEXT,
    NonConformitieTime INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (DisciplineType) REFERENCES disciplines(DisciplineType)
);

-- Table: requestinformations
CREATE TABLE IF NOT EXISTS requestinformations (
    RequestInformationID INTEGER PRIMARY KEY AUTOINCREMENT,
    RequestInformationRef TEXT,
    ProjectName TEXT,
    DisciplineType TEXT,
    RequestInformationDescription TEXT,
    RequestInformationDate TEXT,
    RequestInformationTime INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProjectName) REFERENCES projects(ProjName),
    FOREIGN KEY (DisciplineType) REFERENCES disciplines(DisciplineType)
);
