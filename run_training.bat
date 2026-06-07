@echo off
REM Hospital ML Training Script - Uses hospital_env virtual environment
echo.
echo ================================================
echo Hospital ML Model Training
echo ================================================
echo.

REM Run Python from the virtual environment
hospital_env\Scripts\python setup_and_train.py

pause
