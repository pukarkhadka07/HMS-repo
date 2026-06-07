#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
PHASE 3: Dataset Generation Script
Hospital Management System - Disease Prediction Module
Generates realistic training dataset with 1000+ records

Author: HMS Development Team
Date: 2024
"""

import csv
import random
from datetime import datetime, timedelta

# ========================================
# Configuration
# ========================================

OUTPUT_FILE = 'disease_dataset.csv'
DATASET_SIZE = 1500  # Number of records to generate

# Disease mappings with symptom probabilities
DISEASE_PROFILES = {
    'Flu': {
        'symptoms': {'fever': 0.95, 'cough': 0.90, 'headache': 0.85, 'fatigue': 0.90, 
                     'body_pain': 0.80, 'vomiting': 0.10, 'nausea': 0.15, 'dizziness': 0.20},
        'temp_range': (101, 104),
        'bp_distribution': {'Normal': 0.70, 'Elevated': 0.20, 'High': 0.10},
        'sugar_distribution': {'Normal': 0.80, 'Prediabetic': 0.15, 'Diabetic': 0.05},
        'age_range': (5, 80)
    },
    'Common Cold': {
        'symptoms': {'fever': 0.30, 'cough': 0.95, 'headache': 0.60, 'fatigue': 0.70, 
                     'body_pain': 0.40, 'vomiting': 0.05, 'nausea': 0.05, 'dizziness': 0.10},
        'temp_range': (98.6, 100.5),
        'bp_distribution': {'Normal': 0.80, 'Elevated': 0.15, 'High': 0.05},
        'sugar_distribution': {'Normal': 0.85, 'Prediabetic': 0.10, 'Diabetic': 0.05},
        'age_range': (5, 70)
    },
    'Viral Fever': {
        'symptoms': {'fever': 0.99, 'cough': 0.40, 'headache': 0.70, 'fatigue': 0.85, 
                     'body_pain': 0.75, 'vomiting': 0.25, 'nausea': 0.30, 'dizziness': 0.35},
        'temp_range': (102, 105),
        'bp_distribution': {'Normal': 0.65, 'Elevated': 0.25, 'High': 0.10},
        'sugar_distribution': {'Normal': 0.75, 'Prediabetic': 0.15, 'Diabetic': 0.10},
        'age_range': (10, 70)
    },
    'Hypertension': {
        'symptoms': {'fever': 0.05, 'cough': 0.05, 'headache': 0.65, 'fatigue': 0.50, 
                     'body_pain': 0.30, 'vomiting': 0.10, 'nausea': 0.15, 'dizziness': 0.45},
        'temp_range': (98.6, 99.5),
        'bp_distribution': {'High': 0.90, 'Very High': 0.10},
        'sugar_distribution': {'Normal': 0.50, 'Prediabetic': 0.30, 'Diabetic': 0.20},
        'age_range': (35, 85)
    },
    'Diabetes': {
        'symptoms': {'fever': 0.05, 'cough': 0.05, 'headache': 0.30, 'fatigue': 0.70, 
                     'body_pain': 0.20, 'vomiting': 0.15, 'nausea': 0.20, 'dizziness': 0.35},
        'temp_range': (98.6, 99.8),
        'bp_distribution': {'Normal': 0.30, 'Elevated': 0.35, 'High': 0.35},
        'sugar_distribution': {'Diabetic': 0.95, 'Prediabetic': 0.05},
        'age_range': (25, 80)
    },
    'Migraine': {
        'symptoms': {'fever': 0.10, 'cough': 0.05, 'headache': 0.95, 'fatigue': 0.60, 
                     'body_pain': 0.40, 'vomiting': 0.50, 'nausea': 0.60, 'dizziness': 0.65},
        'temp_range': (98.6, 100),
        'bp_distribution': {'Normal': 0.60, 'Elevated': 0.25, 'High': 0.15},
        'sugar_distribution': {'Normal': 0.80, 'Prediabetic': 0.15, 'Diabetic': 0.05},
        'age_range': (15, 70)
    },
    'Gastritis': {
        'symptoms': {'fever': 0.20, 'cough': 0.05, 'headache': 0.30, 'fatigue': 0.50, 
                     'body_pain': 0.35, 'vomiting': 0.75, 'nausea': 0.85, 'dizziness': 0.25},
        'temp_range': (98.6, 100.5),
        'bp_distribution': {'Normal': 0.70, 'Elevated': 0.20, 'High': 0.10},
        'sugar_distribution': {'Normal': 0.75, 'Prediabetic': 0.15, 'Diabetic': 0.10},
        'age_range': (20, 75)
    },
    'Dengue': {
        'symptoms': {'fever': 0.99, 'cough': 0.20, 'headache': 0.85, 'fatigue': 0.90, 
                     'body_pain': 0.95, 'vomiting': 0.40, 'nausea': 0.35, 'dizziness': 0.50},
        'temp_range': (103, 105.5),
        'bp_distribution': {'Normal': 0.50, 'Elevated': 0.35, 'High': 0.15},
        'sugar_distribution': {'Normal': 0.70, 'Prediabetic': 0.20, 'Diabetic': 0.10},
        'age_range': (10, 70)
    },
    'Typhoid': {
        'symptoms': {'fever': 0.99, 'cough': 0.10, 'headache': 0.80, 'fatigue': 0.95, 
                     'body_pain': 0.85, 'vomiting': 0.60, 'nausea': 0.65, 'dizziness': 0.40},
        'temp_range': (103.5, 106),
        'bp_distribution': {'Normal': 0.40, 'Elevated': 0.35, 'High': 0.25},
        'sugar_distribution': {'Normal': 0.65, 'Prediabetic': 0.20, 'Diabetic': 0.15},
        'age_range': (10, 80)
    }
}

# ========================================
# Helper Functions
# ========================================

def get_random_symptom_value(probability):
    """
    Returns 1 or 0 based on probability
    probability: float between 0 and 1
    """
    return 1 if random.random() < probability else 0

def get_temperature(temp_range):
    """Generate temperature within specified range"""
    return round(random.uniform(temp_range[0], temp_range[1]), 1)

def get_bp(distribution):
    """Select blood pressure category based on distribution"""
    rand = random.random()
    cumulative = 0
    for bp, prob in distribution.items():
        cumulative += prob
        if rand <= cumulative:
            return bp
    return list(distribution.keys())[0]

def get_sugar(distribution):
    """Select blood sugar category based on distribution"""
    rand = random.random()
    cumulative = 0
    for sugar, prob in distribution.items():
        cumulative += prob
        if rand <= cumulative:
            return sugar
    return list(distribution.keys())[0]

def get_weight(age):
    """Generate realistic weight based on age"""
    if age < 12:
        return round(random.uniform(20, 50), 1)
    elif age < 18:
        return round(random.uniform(45, 75), 1)
    elif age < 65:
        return round(random.uniform(50, 100), 1)
    else:
        return round(random.uniform(45, 90), 1)

def get_gender():
    """Randomly select gender"""
    return random.choice(['Male', 'Female'])

# ========================================
# Main Dataset Generation
# ========================================

def generate_dataset(num_records):
    """
    Generate realistic disease prediction dataset
    
    Args:
        num_records: Number of records to generate
    
    Returns:
        List of dictionaries with dataset records
    """
    records = []
    diseases = list(DISEASE_PROFILES.keys())
    
    print(f"Generating {num_records} disease prediction records...")
    
    for i in range(num_records):
        # Show progress
        if (i + 1) % 100 == 0:
            print(f"  Generated {i + 1} / {num_records} records...")
        
        # Randomly select a disease
        disease = random.choice(diseases)
        profile = DISEASE_PROFILES[disease]
        
        # Generate patient demographics
        age = random.randint(profile['age_range'][0], profile['age_range'][1])
        gender = get_gender()
        
        # Generate vital signs
        temperature = get_temperature(profile['temp_range'])
        bp = get_bp(profile['bp_distribution'])
        sugar = get_sugar(profile['sugar_distribution'])
        weight = get_weight(age)
        
        # Generate symptoms based on disease profile
        symptoms = profile['symptoms']
        fever = get_random_symptom_value(symptoms['fever'])
        cough = get_random_symptom_value(symptoms['cough'])
        headache = get_random_symptom_value(symptoms['headache'])
        fatigue = get_random_symptom_value(symptoms['fatigue'])
        body_pain = get_random_symptom_value(symptoms['body_pain'])
        vomiting = get_random_symptom_value(symptoms['vomiting'])
        nausea = get_random_symptom_value(symptoms['nausea'])
        dizziness = get_random_symptom_value(symptoms['dizziness'])
        
        # Create record
        record = {
            'age': age,
            'gender': gender,
            'temperature': temperature,
            'bp': bp,
            'sugar': sugar,
            'weight': weight,
            'fever': fever,
            'cough': cough,
            'headache': headache,
            'fatigue': fatigue,
            'body_pain': body_pain,
            'vomiting': vomiting,
            'nausea': nausea,
            'dizziness': dizziness,
            'disease': disease
        }
        
        records.append(record)
    
    return records

# ========================================
# CSV Export
# ========================================

def save_to_csv(records, filename):
    """
    Save records to CSV file
    
    Args:
        records: List of dictionaries
        filename: Output filename
    """
    if not records:
        print("No records to save!")
        return False
    
    try:
        with open(filename, 'w', newline='', encoding='utf-8') as csvfile:
            fieldnames = [
                'age', 'gender', 'temperature', 'bp', 'sugar', 'weight',
                'fever', 'cough', 'headache', 'fatigue', 'body_pain', 
                'vomiting', 'nausea', 'dizziness', 'disease'
            ]
            
            writer = csv.DictWriter(csvfile, fieldnames=fieldnames)
            writer.writeheader()
            writer.writerows(records)
        
        print(f"✓ Dataset saved to: {filename}")
        print(f"✓ Total records: {len(records)}")
        return True
    except Exception as e:
        print(f"✗ Error saving CSV: {str(e)}")
        return False

# ========================================
# Statistics
# ========================================

def print_statistics(records):
    """Print dataset statistics"""
    if not records:
        return
    
    print("\n" + "="*50)
    print("DATASET STATISTICS")
    print("="*50)
    
    # Count by disease
    disease_counts = {}
    for record in records:
        disease = record['disease']
        disease_counts[disease] = disease_counts.get(disease, 0) + 1
    
    print("\nDisease Distribution:")
    for disease, count in sorted(disease_counts.items()):
        percentage = (count / len(records)) * 100
        print(f"  {disease}: {count} ({percentage:.1f}%)")
    
    # Age statistics
    ages = [r['age'] for r in records]
    print(f"\nAge Statistics:")
    print(f"  Min: {min(ages)}, Max: {max(ages)}, Avg: {sum(ages)/len(ages):.1f}")
    
    # Gender distribution
    males = sum(1 for r in records if r['gender'] == 'Male')
    females = len(records) - males
    print(f"\nGender Distribution:")
    print(f"  Male: {males} ({males/len(records)*100:.1f}%)")
    print(f"  Female: {females} ({females/len(records)*100:.1f}%)")
    
    # Symptom presence rates
    print(f"\nSymptom Presence Rates:")
    symptoms = ['fever', 'cough', 'headache', 'fatigue', 'body_pain', 'vomiting', 'nausea', 'dizziness']
    for symptom in symptoms:
        count = sum(1 for r in records if r[symptom] == 1)
        percentage = (count / len(records)) * 100
        print(f"  {symptom}: {percentage:.1f}%")

# ========================================
# Main Execution
# ========================================

if __name__ == '__main__':
    print("\n" + "="*50)
    print("DISEASE PREDICTION DATASET GENERATOR")
    print("Hospital Management System")
    print("="*50 + "\n")
    
    # Generate dataset
    dataset = generate_dataset(DATASET_SIZE)
    
    # Save to CSV
    success = save_to_csv(dataset, OUTPUT_FILE)
    
    if success:
        # Print statistics
        print_statistics(dataset)
        print("\n✓ Dataset generation completed successfully!")
        print(f"✓ File location: {OUTPUT_FILE}")
    else:
        print("\n✗ Dataset generation failed!")
    
    print("\n" + "="*50 + "\n")
