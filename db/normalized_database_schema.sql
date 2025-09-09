-- Normalized Database Schema for PRODEN IT Assessment System
-- This script creates a properly normalized database structure

-- First, let's backup existing data (commented for safety)
-- CREATE TABLE backup_inventory_equipment AS SELECT * FROM inventory_equipment;
-- CREATE TABLE backup_it_assessments AS SELECT * FROM it_assessments;
-- CREATE TABLE backup_it_assessment_equipment AS SELECT * FROM it_assessment_equipment;

-- 1. SITES/LOCATIONS TABLE (1NF)
CREATE TABLE IF NOT EXISTS sites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    site_name VARCHAR(255) NOT NULL UNIQUE,
    site_code VARCHAR(10),
    address TEXT,
    region VARCHAR(100),
    province VARCHAR(100),
    city_municipality VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. DIVISIONS/DEPARTMENTS TABLE (1NF)
CREATE TABLE IF NOT EXISTS divisions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    division_name VARCHAR(255) NOT NULL,
    division_code VARCHAR(20),
    site_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE SET NULL
);

-- 3. POSITIONS TABLE (1NF)
CREATE TABLE IF NOT EXISTS positions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    position_name VARCHAR(255) NOT NULL,
    position_level VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. EMPLOYEES TABLE (2NF)
CREATE TABLE IF NOT EXISTS employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id VARCHAR(50) UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    full_name VARCHAR(255) GENERATED ALWAYS AS (CONCAT(first_name, ' ', IFNULL(middle_name, ''), ' ', last_name)) STORED,
    ad_user VARCHAR(100),
    email VARCHAR(255),
    position_id INT,
    division_id INT,
    site_id INT,
    hire_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (position_id) REFERENCES positions(id) ON DELETE SET NULL,
    FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE SET NULL
);

-- 5. EQUIPMENT TYPES TABLE (1NF)
CREATE TABLE IF NOT EXISTS equipment_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(50),
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 6. BRANDS TABLE (1NF)
CREATE TABLE IF NOT EXISTS brands (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand_name VARCHAR(100) NOT NULL UNIQUE,
    manufacturer VARCHAR(255),
    website VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 7. EQUIPMENT MODELS TABLE (2NF)
CREATE TABLE IF NOT EXISTS equipment_models (
    id INT PRIMARY KEY AUTO_INCREMENT,
    model_name VARCHAR(255) NOT NULL,
    brand_id INT NOT NULL,
    equipment_type_id INT NOT NULL,
    specifications JSON,
    release_year YEAR,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_type_id) REFERENCES equipment_types(id) ON DELETE CASCADE,
    UNIQUE KEY unique_brand_model (brand_id, model_name)
);

-- 8. NORMALIZED EQUIPMENT TABLE (3NF)
CREATE TABLE IF NOT EXISTS equipment (
    id INT PRIMARY KEY AUTO_INCREMENT,
    property_number VARCHAR(255) UNIQUE,
    serial_number VARCHAR(255),
    equipment_model_id INT NOT NULL,
    hostname VARCHAR(255),
    acquisition_date DATE,
    acquisition_type ENUM('Purchase', 'Donation', 'Transfer', 'Lease') DEFAULT 'Purchase',
    current_custodian_id INT,
    current_site_id INT,
    current_division_id INT,
    operating_system VARCHAR(255),
    processor VARCHAR(255),
    ram_gb INT,
    storage_gb INT,
    lan_mac_address VARCHAR(17),
    wireless_mac_address VARCHAR(17),
    domain_name VARCHAR(255),
    os_product_key VARCHAR(255),
    office_product_key VARCHAR(255),
    office_email_account VARCHAR(255),
    endpoint_security VARCHAR(255),
    administration_type ENUM('Local', 'Domain', 'Hybrid') DEFAULT 'Local',
    with_naming_convention BOOLEAN DEFAULT FALSE,
    with_xdr BOOLEAN DEFAULT FALSE,
    os_update BOOLEAN DEFAULT FALSE,
    status ENUM('Active', 'Inactive', 'Disposed', 'Lost', 'Under Repair') DEFAULT 'Active',
    disposal_date DATE,
    disposal_reason TEXT,
    warranty_start DATE,
    warranty_end DATE,
    purchase_cost DECIMAL(12,2),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_model_id) REFERENCES equipment_models(id) ON DELETE RESTRICT,
    FOREIGN KEY (current_custodian_id) REFERENCES employees(id) ON DELETE SET NULL,
    FOREIGN KEY (current_site_id) REFERENCES sites(id) ON DELETE SET NULL,
    FOREIGN KEY (current_division_id) REFERENCES divisions(id) ON DELETE SET NULL,
    INDEX idx_property_number (property_number),
    INDEX idx_serial_number (serial_number),
    INDEX idx_hostname (hostname),
    INDEX idx_custodian (current_custodian_id),
    INDEX idx_site (current_site_id)
);

-- 9. ASSESSMENT TYPES TABLE (1NF)
CREATE TABLE IF NOT EXISTS assessment_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    default_frequency_months INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 10. CLIENTS TABLE (1NF)
CREATE TABLE IF NOT EXISTS clients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(255) NOT NULL,
    client_type ENUM('Internal', 'External', 'Partner', 'Vendor') DEFAULT 'External',
    contact_person VARCHAR(255),
    contact_email VARCHAR(255),
    contact_phone VARCHAR(50),
    address TEXT,
    site_id INT,
    division_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE SET NULL,
    FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL
);

-- 11. NORMALIZED ASSESSMENTS TABLE (2NF)
CREATE TABLE IF NOT EXISTS assessments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assessment_number VARCHAR(50) UNIQUE,
    assessment_date DATE NOT NULL,
    assessment_type_id INT NOT NULL,
    primary_client_id INT NOT NULL,
    assessor_id INT NOT NULL,
    supervisor_id INT,
    status ENUM('Scheduled', 'In Progress', 'Completed', 'Cancelled', 'Postponed') DEFAULT 'Scheduled',
    priority ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
    purpose TEXT,
    scope TEXT,
    methodology TEXT,
    summary TEXT,
    recommendations TEXT,
    follow_up_required BOOLEAN DEFAULT FALSE,
    follow_up_date DATE,
    completion_percentage DECIMAL(5,2) DEFAULT 0.00,
    estimated_duration_hours DECIMAL(5,2),
    actual_duration_hours DECIMAL(5,2),
    cost_estimate DECIMAL(12,2),
    actual_cost DECIMAL(12,2),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assessment_type_id) REFERENCES assessment_types(id) ON DELETE RESTRICT,
    FOREIGN KEY (primary_client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (assessor_id) REFERENCES employees(id) ON DELETE RESTRICT,
    FOREIGN KEY (supervisor_id) REFERENCES employees(id) ON DELETE SET NULL,
    INDEX idx_assessment_date (assessment_date),
    INDEX idx_assessor (assessor_id),
    INDEX idx_client (primary_client_id),
    INDEX idx_status (status)
);

-- 12. ASSESSMENT CLIENTS (Many-to-Many relationship between assessments and clients)
CREATE TABLE IF NOT EXISTS assessment_clients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assessment_id INT NOT NULL,
    client_id INT NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    UNIQUE KEY unique_assessment_client (assessment_id, client_id),
    INDEX idx_assessment (assessment_id),
    INDEX idx_client (client_id)
);

-- 13. ASSESSMENT STATUS HISTORY
CREATE TABLE IF NOT EXISTS assessment_status_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assessment_id INT NOT NULL,
    old_status ENUM('Scheduled', 'In Progress', 'Completed', 'Cancelled', 'Postponed'),
    new_status ENUM('Scheduled', 'In Progress', 'Completed', 'Cancelled', 'Postponed') NOT NULL,
    changed_by INT NOT NULL,
    change_reason TEXT,
    changed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES employees(id) ON DELETE RESTRICT,
    INDEX idx_assessment (assessment_id),
    INDEX idx_changed_at (changed_at)
);

-- 14. EQUIPMENT ASSESSMENT STATUS TYPES
CREATE TABLE IF NOT EXISTS equipment_status_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    status_name VARCHAR(100) NOT NULL UNIQUE,
    status_category ENUM('Operational', 'Non-Operational', 'Maintenance', 'Disposal') NOT NULL,
    description TEXT,
    color_code VARCHAR(7), -- For UI display (hex color)
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 15. NORMALIZED EQUIPMENT ASSESSMENTS (3NF)
CREATE TABLE IF NOT EXISTS equipment_assessments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assessment_id INT NOT NULL,
    equipment_id INT NOT NULL,
    assessed_by INT NOT NULL,
    assessment_date DATE NOT NULL,
    status_before_id INT,
    status_after_id INT NOT NULL,
    condition_rating ENUM('Excellent', 'Good', 'Fair', 'Poor', 'Critical') DEFAULT 'Good',
    functionality_score DECIMAL(3,1), -- 0.0 to 10.0
    physical_condition TEXT,
    performance_notes TEXT,
    issues_identified TEXT,
    recommendations TEXT,
    action_required BOOLEAN DEFAULT FALSE,
    action_priority ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
    estimated_repair_cost DECIMAL(10,2),
    target_completion_date DATE,
    actual_completion_date DATE,
    follow_up_required BOOLEAN DEFAULT FALSE,
    follow_up_date DATE,
    warranty_status ENUM('Active', 'Expired', 'N/A') DEFAULT 'N/A',
    compliance_status ENUM('Compliant', 'Non-Compliant', 'Partial', 'N/A') DEFAULT 'N/A',
    security_rating ENUM('Secure', 'Vulnerable', 'At Risk', 'Critical Risk') DEFAULT 'Secure',
    last_maintenance_date DATE,
    next_maintenance_date DATE,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE,
    FOREIGN KEY (assessed_by) REFERENCES employees(id) ON DELETE RESTRICT,
    FOREIGN KEY (status_before_id) REFERENCES equipment_status_types(id) ON DELETE SET NULL,
    FOREIGN KEY (status_after_id) REFERENCES equipment_status_types(id) ON DELETE RESTRICT,
    UNIQUE KEY unique_assessment_equipment (assessment_id, equipment_id),
    INDEX idx_assessment (assessment_id),
    INDEX idx_equipment (equipment_id),
    INDEX idx_assessment_date (assessment_date),
    INDEX idx_status_after (status_after_id)
);

-- 16. EQUIPMENT ASSESSMENT ATTACHMENTS
CREATE TABLE IF NOT EXISTS equipment_assessment_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipment_assessment_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type ENUM('Image', 'PDF', 'Document', 'Video', 'Other') NOT NULL,
    file_size INT, -- in bytes
    mime_type VARCHAR(100),
    description TEXT,
    uploaded_by INT NOT NULL,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_assessment_id) REFERENCES equipment_assessments(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES employees(id) ON DELETE RESTRICT,
    INDEX idx_equipment_assessment (equipment_assessment_id),
    INDEX idx_file_type (file_type)
);

-- 17. EQUIPMENT HISTORY (for tracking changes over time)
CREATE TABLE IF NOT EXISTS equipment_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipment_id INT NOT NULL,
    change_type ENUM('Status', 'Location', 'Custodian', 'Configuration', 'Maintenance', 'Assessment') NOT NULL,
    field_changed VARCHAR(100),
    old_value TEXT,
    new_value TEXT,
    changed_by INT NOT NULL,
    change_reason TEXT,
    changed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES employees(id) ON DELETE RESTRICT,
    INDEX idx_equipment (equipment_id),
    INDEX idx_change_type (change_type),
    INDEX idx_changed_at (changed_at)
);

-- Insert default data for reference tables
INSERT IGNORE INTO assessment_types (type_name, description, default_frequency_months) VALUES
('Initial Assessment', 'First-time assessment of equipment', 0),
('Periodic Assessment', 'Regular scheduled assessment', 12),
('Follow-up Assessment', 'Follow-up on previous assessment findings', 0),
('Emergency Assessment', 'Urgent assessment due to issues', 0),
('Pre-disposal Assessment', 'Assessment before equipment disposal', 0);

INSERT IGNORE INTO equipment_status_types (status_name, status_category, description, color_code) VALUES
('Serviceable', 'Operational', 'Equipment is fully functional and operational', '#28a745'),
('Unserviceable', 'Non-Operational', 'Equipment is not functional', '#dc3545'),
('For Repair', 'Maintenance', 'Equipment needs repair', '#ffc107'),
('For Disposal', 'Disposal', 'Equipment is marked for disposal', '#6c757d'),
('Missing', 'Non-Operational', 'Equipment cannot be located', '#e83e8c'),
('Under Maintenance', 'Maintenance', 'Equipment is currently being maintained', '#17a2b8');

INSERT IGNORE INTO equipment_types (type_name, category) VALUES
('Desktop Computer', 'Computing'),
('Laptop', 'Computing'),
('Server', 'Computing'),
('Printer', 'Peripheral'),
('Scanner', 'Peripheral'),
('Network Equipment', 'Infrastructure'),
('UPS', 'Infrastructure'),
('Monitor', 'Display'),
('Projector', 'Display'),
('All-in-One PC', 'Computing');

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_equipment_property ON equipment(property_number);
CREATE INDEX IF NOT EXISTS idx_equipment_serial ON equipment(serial_number);
CREATE INDEX IF NOT EXISTS idx_assessment_date ON assessments(assessment_date);
CREATE INDEX IF NOT EXISTS idx_equipment_assessment_date ON equipment_assessments(assessment_date);

-- Create views for easier data access
CREATE VIEW IF NOT EXISTS v_equipment_full AS
SELECT 
    e.id,
    e.property_number,
    e.serial_number,
    e.hostname,
    CONCAT(b.brand_name, ' ', em.model_name) AS equipment_full_name,
    et.type_name AS equipment_type,
    b.brand_name,
    em.model_name,
    e.operating_system,
    e.processor,
    e.ram_gb,
    CONCAT(emp.first_name, ' ', emp.last_name) AS current_custodian,
    s.site_name,
    d.division_name,
    e.status,
    e.acquisition_date,
    e.created_at,
    e.updated_at
FROM equipment e
LEFT JOIN equipment_models em ON e.equipment_model_id = em.id
LEFT JOIN brands b ON em.brand_id = b.id
LEFT JOIN equipment_types et ON em.equipment_type_id = et.id
LEFT JOIN employees emp ON e.current_custodian_id = emp.id
LEFT JOIN sites s ON e.current_site_id = s.id
LEFT JOIN divisions d ON e.current_division_id = d.id;

CREATE VIEW IF NOT EXISTS v_latest_equipment_assessments AS
SELECT 
    ea.*,
    est.status_name AS current_status,
    est.status_category,
    CONCAT(emp.first_name, ' ', emp.last_name) AS assessed_by_name,
    a.assessment_number,
    a.assessment_date AS assessment_session_date
FROM equipment_assessments ea
INNER JOIN (
    SELECT equipment_id, MAX(assessment_date) AS latest_date
    FROM equipment_assessments
    GROUP BY equipment_id
) latest ON ea.equipment_id = latest.equipment_id AND ea.assessment_date = latest.latest_date
LEFT JOIN equipment_status_types est ON ea.status_after_id = est.id
LEFT JOIN employees emp ON ea.assessed_by = emp.id
LEFT JOIN assessments a ON ea.assessment_id = a.id;
