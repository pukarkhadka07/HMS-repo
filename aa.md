Add AI Disease Prediction Module to Existing PHP Hospital Management System

I have an existing Hospital Management System (HMS) built with PHP, MySQL, Bootstrap, jQuery, and Apache/XAMPP.

Current modules include:

Patient Management
Doctor Management
Appointment Booking
Medical History
Admin Dashboard
Blood Pressure (BP) Records
Blood Sugar (BS) Records
Temperature Records
Weight Records
Prescription Records
Login System
Role-Based Access (Patient, Doctor, Admin)

The project structure already exists.

I want to implement a complete Disease Prediction Module suitable for a TU BCA 8th Semester Final Project.

IMPORTANT:
Implement in the following order:

PHASE 1 - PHP IMPLEMENTATION FIRST

Create the complete PHP module before machine learning.

Generate:

Disease Prediction Page

Create:

patient/disease-prediction.php

Features:

Patient selects symptoms using checkboxes
Age auto-loaded from patient profile
Gender auto-loaded from patient profile
Temperature input
Blood Pressure dropdown
Blood Sugar dropdown
Weight input

Symptoms:

Fever
Cough
Headache
Fatigue
Body Pain
Vomiting
Nausea
Dizziness

Use Bootstrap 3 UI matching existing HMS design.

Prediction Submission

Create:

patient/submit-prediction.php

Requirements:

Validate inputs
Save prediction request
Call Python prediction script
Receive predicted disease
Receive confidence score
Store results in database
Redirect to results page

Use secure coding practices.

Prediction Result Page

Create:

patient/prediction-result.php

Show:

Patient Name
Symptoms
Predicted Disease
Confidence Score
Recommended Doctor Specialization
Prediction Date

Display Bootstrap success card.

Prediction History Page

Create:

patient/prediction-history.php

Show all previous predictions using DataTables.

Columns:

Date
Predicted Disease
Confidence
Doctor Recommendation
Admin Module

Create:

admin/manage-predictions.php

Features:

View all predictions
Filter by date
Filter by disease
Filter by patient
Export report

Use DataTables.

PHASE 2 - DATABASE DESIGN

Create complete SQL schema.

Generate:

disease_prediction table

Include:

id
patient_id
age
gender
temperature
bp
sugar
weight
fever
cough
headache
fatigue
body_pain
vomiting
nausea
dizziness
predicted_disease
confidence_score
recommended_specialist
prediction_date

Provide full CREATE TABLE statement.

Create indexes.

Add foreign key with users table.

Add sample insert statements.

PHASE 3 - DATASET CREATION

Generate realistic training dataset.

Dataset size:

1000+ records

CSV columns:

age,
gender,
temperature,
bp,
sugar,
weight,
fever,
cough,
headache,
fatigue,
body_pain,
vomiting,
nausea,
dizziness,
disease

Diseases:

Flu
Common Cold
Viral Fever
Hypertension
Diabetes
Migraine
Gastritis
Dengue
Typhoid

Create Python script that automatically generates dataset.

Do NOT manually write 1000 rows.

Generate dataset programmatically.

Save as:

dataset/disease_dataset.csv
PHASE 4 - MACHINE LEARNING MODEL

Use:

DecisionTreeClassifier

from scikit-learn.

Create:

ml/train_model.py

Requirements:

Load dataset
Encode categorical data
Split train/test
Train Decision Tree
Calculate accuracy
Generate confusion matrix
Generate classification report
Save model using pickle

Output:

model/disease_model.pkl

Generate complete code.

PHASE 5 - PREDICTION SCRIPT

Create:

ml/predict.py

Requirements:

Input:

{
  "age": 25,
  "gender": "Male",
  "temperature": 102,
  "bp": "Normal",
  "sugar": "Normal",
  "fever": 1,
  "cough": 1,
  "headache": 1,
  "fatigue": 1,
  "body_pain": 1,
  "vomiting": 0,
  "nausea": 0,
  "dizziness": 0
}

Output:

{
  "disease": "Flu",
  "confidence": 93.4,
  "specialist": "General Physician"
}

Load saved model.

Return JSON.

Provide complete code.

PHASE 6 - PHP TO PYTHON INTEGRATION

Create PHP code that calls Python.

Use:

shell_exec()

for localhost XAMPP implementation.

Generate:

Complete PHP code
JSON encoding
Error handling
Model execution
Result parsing

Show exactly how to connect:

submit-prediction.php

with

ml/predict.py
PHASE 7 - DOCTOR RECOMMENDATION SYSTEM

Implement logic:

Disease	Specialist
Flu	General Physician
Common Cold	General Physician
Viral Fever	General Physician
Hypertension	Cardiologist
Diabetes	Endocrinologist
Migraine	Neurologist
Gastritis	Gastroenterologist
Dengue	Infectious Disease Specialist
Typhoid	Infectious Disease Specialist

Generate PHP and Python implementation.

PHASE 8 - PROJECT DOCUMENTATION

Generate:

Problem Statement
Objectives
Scope
Methodology
System Architecture
Data Flow Diagram (DFD)
Use Case Diagram
ER Diagram
Algorithm Explanation
Decision Tree Explanation
Testing Strategy
Future Enhancements

Suitable for TU BCA 8th Semester Final Report.

CODING REQUIREMENTS
PHP 5+ compatible
MySQL
Bootstrap 3
XAMPP
Procedural PHP
Proper comments
Error handling
Security checks
SQL injection prevention
Production-style folder structure

Generate everything phase by phase starting with PHASE 1 and do not skip any code.