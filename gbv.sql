CREATE DATABASE gvb;


CREATE TABLE incidents (
    incident_id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(100),
    reporter_phone VARCHAR(20),
    reporter_email VARCHAR(100),
    report_type VARCHAR(20),
    victim_name VARCHAR(100),
    victim_gender VARCHAR(20),
    victim_age INT,
    violence_type VARCHAR(100),
    incident_date DATE,
    incident_location VARCHAR(255),
    incident_description TEXT,
    suspect_name VARCHAR(100),
    relationship_to_victim VARCHAR(100),
    assistance_needed VARCHAR(255),
    evidence_file VARCHAR(255),
    report_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(30) DEFAULT 'Pending'
);