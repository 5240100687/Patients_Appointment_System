CREATE DATABASE IF NOT EXISTS patient_appointment_system;
USE patient_appointment_system;

-- 1. department
CREATE TABLE department (
    dept_id VARCHAR(20) NOT NULL,
    dep_name VARCHAR(100) NOT NULL,
    description TEXT,
    PRIMARY KEY (dept_id)
);

-- 2. doctor
CREATE TABLE doctor (
    doctor_id VARCHAR(20) NOT NULL,
    user_id VARCHAR(20),
    dept_id VARCHAR(20),
    specialization VARCHAR(100),
    qualification VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('Active','Inactive') DEFAULT 'Active',
    PRIMARY KEY (doctor_id),
    KEY user_id (user_id),
    KEY dept_id (dept_id),
    CONSTRAINT fk_doctor_dept FOREIGN KEY (dept_id) REFERENCES department(dept_id)
);

-- 3. doctor_schedule
CREATE TABLE doctor_schedule (
    schedule_id VARCHAR(20) NOT NULL,
    doctor_id VARCHAR(20),
    day_of_week VARCHAR(20) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_available TINYINT(1) DEFAULT 1,
    PRIMARY KEY (schedule_id),
    KEY doctor_id (doctor_id),
    CONSTRAINT fk_schedule_doctor FOREIGN KEY (doctor_id) REFERENCES doctor(doctor_id)
);

-- 4. appointment
CREATE TABLE appointment (
    App_id VARCHAR(20) NOT NULL,
    Patient_id VARCHAR(20),
    doctor_id VARCHAR(20),
    department_id VARCHAR(20),
    appointment_date DATE,
    appointment_time TIME,
    Reason TEXT,
    Status ENUM('Pending','Confirmed','Cancelled','Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (App_id),
    KEY Patient_id (Patient_id),
    KEY doctor_id (doctor_id),
    KEY department_id (department_id),
    CONSTRAINT fk_appointment_doctor FOREIGN KEY (doctor_id) REFERENCES doctor(doctor_id),
    CONSTRAINT fk_appointment_dept FOREIGN KEY (department_id) REFERENCES department(dept_id)
);


ALTER TABLE doctor ADD CONSTRAINT fk_doctor_user FOREIGN KEY (user_id) REFERENCES user(user_id);
ALTER TABLE appointment ADD CONSTRAINT fk_appointment_patient FOREIGN KEY (Patient_id) REFERENCES patient(Patient_id);


-- 1. user
CREATE TABLE user (
    user_id VARCHAR(20) NOT NULL,
    Username VARCHAR(200) NOT NULL,
    email VARCHAR(100),
    Password VARCHAR(20) NOT NULL,
    role VARCHAR(20) DEFAULT 'patient',
    profile_image VARCHAR(255),
    PRIMARY KEY (user_id),
    UNIQUE KEY email (email)
);

-- 2. patient
CREATE TABLE patient (
    Patient_id VARCHAR(20) NOT NULL,
    user_id VARCHAR(20),
    Patient_name VARCHAR(200) NOT NULL,
    Gender VARCHAR(10) NOT NULL,
    DOB DATE NOT NULL,
    Contact VARCHAR(20) NOT NULL,
    Residence VARCHAR(100) NOT NULL,
    Registration_date DATE NOT NULL,
    PRIMARY KEY (Patient_id),
    UNIQUE KEY user_id (user_id),
    CONSTRAINT fk_patient_user FOREIGN KEY (user_id) REFERENCES user(user_id)
);

-- 3. medical_record
CREATE TABLE medical_record (
    record_id VARCHAR(20) NOT NULL,
    App_id VARCHAR(20),
    Patient_id VARCHAR(20) NOT NULL,
    doctor_id VARCHAR(20),
    diagnosis TEXT,
    notes TEXT,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (record_id),
    KEY App_id (App_id),
    KEY Patient_id (Patient_id),
    KEY doctor_id (doctor_id),
    CONSTRAINT fk_record_appointment FOREIGN KEY (App_id) REFERENCES appointment(App_id),
    CONSTRAINT fk_record_patient FOREIGN KEY (Patient_id) REFERENCES patient(Patient_id),
    CONSTRAINT fk_record_doctor FOREIGN KEY (doctor_id) REFERENCES doctor(doctor_id)
);

-- 4. notification
CREATE TABLE notification (
    notification_id VARCHAR(20) NOT NULL,
    user_id VARCHAR(20),
    App_id VARCHAR(20),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    date_sent TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (notification_id),
    KEY user_id (user_id),
    KEY App_id (App_id),
    CONSTRAINT fk_notification_user FOREIGN KEY (user_id) REFERENCES user(user_id),
    CONSTRAINT fk_notification_appointment FOREIGN KEY (App_id) REFERENCES appointment(App_id)
);

-- 5. prescription
CREATE TABLE prescription (
    prescription_id VARCHAR(20) NOT NULL,
    record_id VARCHAR(20),
    medicine_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(50),
    duration VARCHAR(50),
    instructions TEXT,
    PRIMARY KEY (prescription_id),
    KEY record_id (record_id),
    CONSTRAINT fk_prescription_record FOREIGN KEY (record_id) REFERENCES medical_record(record_id)
);