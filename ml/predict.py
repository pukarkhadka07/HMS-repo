#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
PHASE 5: Prediction Script
Hospital Management System - Disease Prediction Module
Loads trained model and makes predictions on input data

Author: HMS Development Team
Date: 2024
"""

import json
import sys
import pickle
import numpy as np
from pathlib import Path

# ========================================
# Configuration
# ========================================

MODEL_PATH = 'model/disease_model.pkl'
ENCODERS_PATH = 'model/encoders.pkl'

# Disease to specialist mapping
DISEASE_SPECIALIST_MAP = {
    'Flu': 'General Physician',
    'Common Cold': 'General Physician',
    'Viral Fever': 'General Physician',
    'Hypertension': 'Cardiologist',
    'Diabetes': 'Endocrinologist',
    'Migraine': 'Neurologist',
    'Gastritis': 'Gastroenterologist',
    'Dengue': 'Infectious Disease Specialist',
    'Typhoid': 'Infectious Disease Specialist'
}

# ========================================
# Utility Functions
# ========================================

def load_model(filepath):
    """
    Load trained model from pickle file
    
    Args:
        filepath: Path to model file
    
    Returns:
        Model object or None if error
    """
    try:
        with open(filepath, 'rb') as f:
            model = pickle.load(f)
        return model
    except FileNotFoundError:
        print_error(f"Model file not found: {filepath}")
        return None
    except Exception as e:
        print_error(f"Error loading model: {str(e)}")
        return None

def load_encoders(filepath):
    """
    Load label encoders from pickle file
    
    Args:
        filepath: Path to encoders file
    
    Returns:
        Encoders dictionary or None if error
    """
    try:
        with open(filepath, 'rb') as f:
            encoders = pickle.load(f)
        return encoders
    except FileNotFoundError:
        print_error(f"Encoders file not found: {filepath}")
        return None
    except Exception as e:
        print_error(f"Error loading encoders: {str(e)}")
        return None

def print_error(message):
    """Print error message to stderr"""
    sys.stderr.write(f"ERROR: {message}\n")
    sys.stderr.flush()

def output_json(data):
    """Output JSON response"""
    sys.stdout.write(json.dumps(data))
    sys.stdout.flush()

def validate_input(data):
    """
    Validate input data
    
    Args:
        data: Dictionary with input data
    
    Returns:
        Boolean indicating validity
    """
    required_fields = [
        'age', 'gender', 'temperature', 'bp', 'sugar', 'weight',
        'fever', 'cough', 'headache', 'fatigue', 'body_pain',
        'vomiting', 'nausea', 'dizziness'
    ]
    
    # Check if all required fields present
    for field in required_fields:
        if field not in data:
            print_error(f"Missing required field: {field}")
            return False
    
    # Validate numeric fields
    numeric_fields = ['age', 'temperature', 'weight']
    for field in numeric_fields:
        try:
            float(data[field])
        except (ValueError, TypeError):
            print_error(f"Invalid numeric value for {field}: {data[field]}")
            return False
    
    # Validate binary fields
    binary_fields = ['fever', 'cough', 'headache', 'fatigue', 'body_pain', 'vomiting', 'nausea', 'dizziness']
    for field in binary_fields:
        if data[field] not in [0, 1]:
            print_error(f"Invalid binary value for {field}: {data[field]}")
            return False
    
    # Validate categorical fields
    valid_genders = ['Male', 'Female']
    if data['gender'] not in valid_genders:
        print_error(f"Invalid gender: {data['gender']}")
        return False
    
    valid_bps = ['Low', 'Normal', 'Elevated', 'High', 'Very High']
    if data['bp'] not in valid_bps:
        print_error(f"Invalid blood pressure: {data['bp']}")
        return False
    
    valid_sugars = ['Low', 'Normal', 'Prediabetic', 'Diabetic', 'High']
    if data['sugar'] not in valid_sugars:
        print_error(f"Invalid blood sugar: {data['sugar']}")
        return False
    
    return True

def prepare_features(data, encoders):
    """
    Prepare features for prediction
    
    Args:
        data: Dictionary with input data
        encoders: Dictionary with label encoders
    
    Returns:
        Numpy array with encoded features or None if error
    """
    try:
        # Define feature order (must match training order)
        features = [
            'age', 'gender', 'temperature', 'bp', 'sugar', 'weight',
            'fever', 'cough', 'headache', 'fatigue', 'body_pain',
            'vomiting', 'nausea', 'dizziness'
        ]
        
        feature_values = []
        
        for feature in features:
            if feature == 'gender':
                # Encode gender
                encoded_value = encoders['gender'].transform([data[feature]])[0]
                feature_values.append(encoded_value)
            elif feature == 'bp':
                # Encode blood pressure
                encoded_value = encoders['bp'].transform([data[feature]])[0]
                feature_values.append(encoded_value)
            elif feature == 'sugar':
                # Encode blood sugar
                encoded_value = encoders['sugar'].transform([data[feature]])[0]
                feature_values.append(encoded_value)
            else:
                # Use numeric value directly
                feature_values.append(float(data[feature]))
        
        return np.array([feature_values])
    
    except Exception as e:
        print_error(f"Error preparing features: {str(e)}")
        return None

def get_confidence_score(model, features):
    """
    Get prediction confidence score
    
    Args:
        model: Trained model
        features: Prepared features
    
    Returns:
        Confidence score (0-100)
    """
    try:
        # Get prediction probabilities
        probabilities = model.predict_proba(features)[0]
        confidence = max(probabilities) * 100
        return round(confidence, 2)
    except Exception as e:
        print_error(f"Error calculating confidence: {str(e)}")
        return 0

def get_specialist(disease):
    """
    Get recommended specialist for disease
    
    Args:
        disease: Disease name
    
    Returns:
        Specialist name
    """
    return DISEASE_SPECIALIST_MAP.get(disease, 'General Physician')

# ========================================
# Main Prediction Pipeline
# ========================================

def predict(input_data):
    """
    Make prediction on input data
    
    Args:
        input_data: Dictionary with patient data
    
    Returns:
        Dictionary with prediction results or error
    """
    
    # Step 1: Validate input
    if not validate_input(input_data):
        return {
            'success': False,
            'disease': None,
            'confidence': 0,
            'specialist': None,
            'error': 'Invalid input data'
        }
    
    # Step 2: Load model
    model = load_model(MODEL_PATH)
    if model is None:
        return {
            'success': False,
            'disease': None,
            'confidence': 0,
            'specialist': None,
            'error': 'Failed to load model'
        }
    
    # Step 3: Load encoders
    encoders = load_encoders(ENCODERS_PATH)
    if encoders is None:
        return {
            'success': False,
            'disease': None,
            'confidence': 0,
            'specialist': None,
            'error': 'Failed to load encoders'
        }
    
    # Step 4: Prepare features
    features = prepare_features(input_data, encoders)
    if features is None:
        return {
            'success': False,
            'disease': None,
            'confidence': 0,
            'specialist': None,
            'error': 'Failed to prepare features'
        }
    
    # Step 5: Make prediction
    try:
        prediction_code = model.predict(features)[0]
        predicted_disease = encoders['disease'].inverse_transform([prediction_code])[0]
    except Exception as e:
        print_error(f"Error making prediction: {str(e)}")
        return {
            'success': False,
            'disease': None,
            'confidence': 0,
            'specialist': None,
            'error': 'Prediction failed'
        }
    
    # Step 6: Get confidence score
    confidence = get_confidence_score(model, features)
    
    # Step 7: Get specialist recommendation
    specialist = get_specialist(predicted_disease)
    
    # Return results
    return {
        'success': True,
        'disease': predicted_disease,
        'confidence': confidence,
        'specialist': specialist,
        'error': None
    }

# ========================================
# Script Execution
# ========================================

if __name__ == '__main__':
    try:
        # Read input from stdin (JSON)
        input_str = sys.stdin.read()
        
        if not input_str.strip():
            output_json({
                'success': False,
                'disease': None,
                'confidence': 0,
                'specialist': None,
                'error': 'No input data provided'
            })
            sys.exit(1)
        
        # Parse JSON input
        try:
            input_data = json.loads(input_str)
        except json.JSONDecodeError as e:
            output_json({
                'success': False,
                'disease': None,
                'confidence': 0,
                'specialist': None,
                'error': f'Invalid JSON: {str(e)}'
            })
            sys.exit(1)
        
        # Make prediction
        result = predict(input_data)
        
        # Output result as JSON
        output_json(result)
        sys.exit(0 if result['success'] else 1)
    
    except Exception as e:
        output_json({
            'success': False,
            'disease': None,
            'confidence': 0,
            'specialist': None,
            'error': f'Unexpected error: {str(e)}'
        })
        sys.exit(1)
