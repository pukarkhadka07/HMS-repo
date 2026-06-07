#!/usr/bin/env python3
"""
Alternative Model Training Setup Script
Uses pip directly to ensure packages are installed before training
"""

import subprocess
import sys
import os

def install_packages():
    """Install required packages"""
    packages = [
        'numpy==1.26.4',
        'pandas==2.2.0', 
        'scikit-learn==1.4.0'
    ]
    
    print("="*50)
    print("Installing required packages...")
    print("="*50)
    
    try:
        for package in packages:
            print(f"\nInstalling {package}...")
            subprocess.check_call([
                sys.executable, '-m', 'pip', 'install', 
                package, '--quiet'
            ])
        print("\n✓ All packages installed successfully!")
        return True
    except Exception as e:
        print(f"✗ Error installing packages: {e}")
        return False

def train_model():
    """Run model training"""
    try:
        print("\nStarting model training...")
        result = subprocess.run([
            sys.executable, 'ml/train_model.py'
        ], cwd=os.path.dirname(__file__) or '.')
        
        return result.returncode == 0
    except Exception as e:
        print(f"✗ Error during training: {e}")
        return False

if __name__ == '__main__':
    print("\n" + "="*50)
    print("Disease Prediction Model Training Setup")
    print("="*50 + "\n")
    
    # Install packages
    if not install_packages():
        print("\n⚠ Failed to install packages. Please install manually:")
        print("  pip install numpy pandas scikit-learn")
        sys.exit(1)
    
    # Train model
    if train_model():
        print("\n✓ Model training completed successfully!")
    else:
        print("\n✗ Model training failed. Please check the errors above.")
        sys.exit(1)
