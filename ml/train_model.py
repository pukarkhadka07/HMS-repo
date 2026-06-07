#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
PHASE 4: Machine Learning Model Training
Hospital Management System - Disease Prediction Module
Trains DecisionTreeClassifier on disease prediction dataset

Author: HMS Development Team
Date: 2024
Requirements: scikit-learn, pandas, numpy
"""

import pandas as pd
import numpy as np
import pickle
import sys
from pathlib import Path
from datetime import datetime
from sklearn.tree import DecisionTreeClassifier
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder
from sklearn.metrics import accuracy_score, confusion_matrix, classification_report, ConfusionMatrixDisplay
import warnings
warnings.filterwarnings('ignore')

# ========================================
# Configuration
# ========================================

DATASET_PATH = 'disease_dataset.csv'
MODEL_PATH = '../model/disease_model.pkl'
ENCODERS_PATH = '../model/encoders.pkl'
REPORT_PATH = '../model/training_report.txt'
MODEL_DIR = '../model'

# ========================================
# Utility Functions
# ========================================

def create_model_directory():
    """Create model directory if it doesn't exist"""
    try:
        Path(MODEL_DIR).mkdir(parents=True, exist_ok=True)
        print(f"✓ Model directory ready: {MODEL_DIR}")
        return True
    except Exception as e:
        print(f"✗ Error creating directory: {str(e)}")
        return False

def load_dataset(filepath):
    """
    Load and validate dataset from CSV
    
    Args:
        filepath: Path to CSV file
    
    Returns:
        DataFrame if successful, None otherwise
    """
    try:
        df = pd.read_csv(filepath)
        print(f"✓ Dataset loaded successfully")
        print(f"  Shape: {df.shape[0]} rows × {df.shape[1]} columns")
        print(f"  Columns: {', '.join(df.columns.tolist())}")
        return df
    except FileNotFoundError:
        print(f"✗ Dataset file not found: {filepath}")
        return None
    except Exception as e:
        print(f"✗ Error loading dataset: {str(e)}")
        return None

def validate_dataset(df):
    """
    Validate dataset integrity
    
    Args:
        df: DataFrame to validate
    
    Returns:
        Boolean indicating validity
    """
    required_columns = [
        'age', 'gender', 'temperature', 'bp', 'sugar', 'weight',
        'fever', 'cough', 'headache', 'fatigue', 'body_pain',
        'vomiting', 'nausea', 'dizziness', 'disease'
    ]
    
    missing_columns = [col for col in required_columns if col not in df.columns]
    
    if missing_columns:
        print(f"✗ Missing columns: {', '.join(missing_columns)}")
        return False
    
    # Check for missing values in target column
    if df['disease'].isnull().sum() > 0:
        print(f"✗ Missing values found in 'disease' column")
        return False
    
    print(f"✓ Dataset validation passed")
    return True

def encode_categorical_features(df):
    """
    Encode categorical features
    
    Args:
        df: Input DataFrame
    
    Returns:
        Encoded DataFrame and encoder objects dictionary
    """
    df_encoded = df.copy()
    encoders = {}
    
    categorical_columns = ['gender', 'bp', 'sugar']
    
    for col in categorical_columns:
        le = LabelEncoder()
        df_encoded[col] = le.fit_transform(df[col])
        encoders[col] = le
    
    # Encode target variable
    target_encoder = LabelEncoder()
    df_encoded['disease'] = target_encoder.fit_transform(df['disease'])
    encoders['disease'] = target_encoder
    
    print(f"✓ Categorical features encoded")
    print(f"  Gender classes: {list(encoders['gender'].classes_)}")
    print(f"  BP classes: {list(encoders['bp'].classes_)}")
    print(f"  Sugar classes: {list(encoders['sugar'].classes_)}")
    print(f"  Disease classes: {list(encoders['disease'].classes_)}")
    
    return df_encoded, encoders

def prepare_data(df):
    """
    Prepare features and target
    
    Args:
        df: Encoded DataFrame
    
    Returns:
        X (features), y (target)
    """
    feature_columns = [col for col in df.columns if col != 'disease']
    X = df[feature_columns]
    y = df['disease']
    
    print(f"✓ Data prepared for modeling")
    print(f"  Features: {len(feature_columns)}")
    print(f"  Feature names: {feature_columns}")
    
    return X, y

def train_model(X_train, y_train):
    """
    Train Decision Tree Classifier
    
    Args:
        X_train: Training features
        y_train: Training target
    
    Returns:
        Trained model
    """
    model = DecisionTreeClassifier(
        max_depth=20,
        min_samples_split=5,
        min_samples_leaf=2,
        random_state=42,
        class_weight='balanced'
    )
    
    model.fit(X_train, y_train)
    
    print(f"✓ Decision Tree model trained")
    print(f"  Tree depth: {model.get_depth()}")
    print(f"  Number of leaves: {model.get_n_leaves()}")
    
    return model

def evaluate_model(model, X_train, y_train, X_test, y_test, encoders):
    """
    Evaluate model performance
    
    Args:
        model: Trained model
        X_train: Training features
        y_train: Training target
        X_test: Test features
        y_test: Test target
        encoders: Encoder objects
    
    Returns:
        Dictionary with evaluation metrics
    """
    # Make predictions
    y_train_pred = model.predict(X_train)
    y_test_pred = model.predict(X_test)
    
    # Calculate accuracy
    train_accuracy = accuracy_score(y_train, y_train_pred)
    test_accuracy = accuracy_score(y_test, y_test_pred)
    
    # Confusion matrix
    cm = confusion_matrix(y_test, y_test_pred)
    
    # Classification report
    class_report = classification_report(
        y_test, y_test_pred,
        target_names=encoders['disease'].classes_,
        digits=4
    )
    
    # Feature importance
    feature_importance = model.feature_importances_
    
    print(f"\n✓ Model Evaluation:")
    print(f"  Training Accuracy: {train_accuracy:.4f} ({train_accuracy*100:.2f}%)")
    print(f"  Test Accuracy: {test_accuracy:.4f} ({test_accuracy*100:.2f}%)")
    print(f"  Confusion Matrix Shape: {cm.shape}")
    
    metrics = {
        'train_accuracy': train_accuracy,
        'test_accuracy': test_accuracy,
        'confusion_matrix': cm,
        'classification_report': class_report,
        'feature_importance': feature_importance
    }
    
    return metrics

def save_model(model, filepath):
    """
    Save trained model using pickle
    
    Args:
        model: Trained model
        filepath: Output path
    
    Returns:
        Boolean indicating success
    """
    try:
        with open(filepath, 'wb') as f:
            pickle.dump(model, f)
        print(f"✓ Model saved: {filepath}")
        return True
    except Exception as e:
        print(f"✗ Error saving model: {str(e)}")
        return False

def save_encoders(encoders, filepath):
    """
    Save label encoders
    
    Args:
        encoders: Dictionary of encoders
        filepath: Output path
    
    Returns:
        Boolean indicating success
    """
    try:
        with open(filepath, 'wb') as f:
            pickle.dump(encoders, f)
        print(f"✓ Encoders saved: {filepath}")
        return True
    except Exception as e:
        print(f"✗ Error saving encoders: {str(e)}")
        return False

def generate_report(metrics, encoders, filepath):
    """
    Generate training report
    
    Args:
        metrics: Evaluation metrics
        encoders: Encoder objects
        filepath: Output path
    
    Returns:
        Boolean indicating success
    """
    try:
        with open(filepath, 'w') as f:
            f.write("="*70 + "\n")
            f.write("DISEASE PREDICTION MODEL - TRAINING REPORT\n")
            f.write("Hospital Management System\n")
            f.write("="*70 + "\n\n")
            
            f.write(f"Report Generated: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}\n\n")
            
            f.write("MODEL INFORMATION\n")
            f.write("-"*70 + "\n")
            f.write("Algorithm: Decision Tree Classifier\n")
            f.write("Max Depth: 20\n")
            f.write("Min Samples Split: 5\n")
            f.write("Min Samples Leaf: 2\n")
            f.write("Class Weight: Balanced\n\n")
            
            f.write("PERFORMANCE METRICS\n")
            f.write("-"*70 + "\n")
            f.write(f"Training Accuracy: {metrics['train_accuracy']:.4f} ({metrics['train_accuracy']*100:.2f}%)\n")
            f.write(f"Test Accuracy: {metrics['test_accuracy']:.4f} ({metrics['test_accuracy']*100:.2f}%)\n\n")
            
            f.write("DISEASE CLASSES\n")
            f.write("-"*70 + "\n")
            for i, disease in enumerate(encoders['disease'].classes_):
                f.write(f"  {i+1}. {disease}\n")
            f.write("\n")
            
            f.write("CLASSIFICATION REPORT\n")
            f.write("-"*70 + "\n")
            f.write(metrics['classification_report'])
            f.write("\n\n")
            
            f.write("CONFUSION MATRIX\n")
            f.write("-"*70 + "\n")
            f.write(str(metrics['confusion_matrix']))
            f.write("\n\n")
            
            f.write("="*70 + "\n")
        
        print(f"✓ Report saved: {filepath}")
        return True
    except Exception as e:
        print(f"✗ Error saving report: {str(e)}")
        return False

# ========================================
# Main Training Pipeline
# ========================================

def main():
    """Main training pipeline"""
    
    print("\n" + "="*70)
    print("DISEASE PREDICTION MODEL TRAINING")
    print("Hospital Management System")
    print("="*70 + "\n")
    
    # Step 1: Create model directory
    print("STEP 1: Setting up directories...")
    if not create_model_directory():
        return False
    print()
    
    # Step 2: Load dataset
    print("STEP 2: Loading dataset...")
    df = load_dataset(DATASET_PATH)
    if df is None:
        return False
    print()
    
    # Step 3: Validate dataset
    print("STEP 3: Validating dataset...")
    if not validate_dataset(df):
        return False
    print()
    
    # Step 4: Encode categorical features
    print("STEP 4: Encoding categorical features...")
    df_encoded, encoders = encode_categorical_features(df)
    print()
    
    # Step 5: Prepare features and target
    print("STEP 5: Preparing features and target...")
    X, y = prepare_data(df_encoded)
    print()
    
    # Step 6: Split data
    print("STEP 6: Splitting data into train/test sets...")
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42, stratify=y
    )
    print(f"✓ Data split completed")
    print(f"  Training set: {X_train.shape[0]} samples")
    print(f"  Test set: {X_test.shape[0]} samples")
    print()
    
    # Step 7: Train model
    print("STEP 7: Training Decision Tree Classifier...")
    model = train_model(X_train, y_train)
    print()
    
    # Step 8: Evaluate model
    print("STEP 8: Evaluating model performance...")
    metrics = evaluate_model(model, X_train, y_train, X_test, y_test, encoders)
    print()
    
    # Step 9: Save model
    print("STEP 9: Saving model artifacts...")
    if not save_model(model, MODEL_PATH):
        return False
    if not save_encoders(encoders, ENCODERS_PATH):
        return False
    print()
    
    # Step 10: Generate report
    print("STEP 10: Generating training report...")
    if not generate_report(metrics, encoders, REPORT_PATH):
        return False
    print()
    
    print("="*70)
    print("✓ MODEL TRAINING COMPLETED SUCCESSFULLY!")
    print("="*70)
    print(f"\nModel saved to: {MODEL_PATH}")
    print(f"Encoders saved to: {ENCODERS_PATH}")
    print(f"Report saved to: {REPORT_PATH}")
    print("\nThe model is ready for predictions!\n")
    
    return True

# ========================================
# Script Execution
# ========================================

if __name__ == '__main__':
    try:
        success = main()
        sys.exit(0 if success else 1)
    except KeyboardInterrupt:
        print("\n\n✗ Training interrupted by user")
        sys.exit(1)
    except Exception as e:
        print(f"\n✗ Unexpected error: {str(e)}")
        import traceback
        traceback.print_exc()
        sys.exit(1)
