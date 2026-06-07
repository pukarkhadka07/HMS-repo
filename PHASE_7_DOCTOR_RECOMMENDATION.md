# PHASE 7: Doctor Recommendation System

## Overview
The Doctor Recommendation System maps predicted diseases to appropriate medical specializations and provides intelligent recommendations for patient care.

## Disease-to-Specialist Mapping

### Complete Mapping Table

| Disease | Specialist | Description | Treatment Approach |
|---------|------------|-------------|-------------------|
| Flu | General Physician | Common viral infection causing fever and respiratory symptoms | Symptomatic treatment, rest, and hydration |
| Common Cold | General Physician | Mild viral infection affecting upper respiratory tract | Home care, fluids, and over-the-counter medications |
| Viral Fever | General Physician | Fever caused by viral infections | Rest, hydration, and supportive care |
| Hypertension | Cardiologist | High blood pressure condition requiring cardiovascular management | Medication, lifestyle changes, and monitoring |
| Diabetes | Endocrinologist | Blood sugar disorder requiring metabolic management | Insulin/medication, diet control, and exercise |
| Migraine | Neurologist | Severe headache disorder affecting the nervous system | Medications, trigger avoidance, and preventive therapy |
| Gastritis | Gastroenterologist | Inflammation of stomach lining | Acid-reducing drugs and dietary modifications |
| Dengue | Infectious Disease Specialist | Mosquito-borne viral infection requiring specialized management | Supportive care, fluid management, and platelet monitoring |
| Typhoid | Infectious Disease Specialist | Bacterial infection requiring antibiotic treatment | Antibiotics, rest, and fluid management |

## Implementation

### 1. DoctorRecommendationSystem Class

The helper class located in `hms/include/DoctorRecommendationSystem.php` provides all recommendation functionality.

#### Basic Usage

```php
<?php
include('include/DoctorRecommendationSystem.php');
include('include/config.php');

// Initialize system with database connection
$recommendationSystem = new DoctorRecommendationSystem($con);

// Get specialist for a disease
$specialist = $recommendationSystem->getSpecialist('Flu');
echo $specialist; // Output: General Physician

// Get disease information
$info = $recommendationSystem->getDiseaseInfo('Diabetes');
print_r($info);
// Output:
// Array (
//     [specialist] => Endocrinologist
//     [description] => Blood sugar disorder...
//     [treatment_approach] => Insulin/medication...
// )

// Get all mappings
$mappings = $recommendationSystem->getAllMappings();
foreach($mappings as $disease => $info) {
    echo $disease . ' -> ' . $info['specialist'] . "\n";
}

// Get recommended doctors for specialist
$doctors = $recommendationSystem->getDoctorsForSpecialist('Cardiologist');
foreach($doctors as $doctor) {
    echo $doctor['doctorName'] . " (" . $doctor['consulting_fee'] . ")\n";
}

// Get recommended doctors for disease
$doctors = $recommendationSystem->getRecommendedDoctors('Hypertension');

// Create full recommendation report
$report = $recommendationSystem->createRecommendationReport('Diabetes', 92.5);
print_r($report);

// Generate HTML recommendation card
$html = $recommendationSystem->generateRecommendationHTML('Hypertension', 88.7);
echo $html;
?>
```

### 2. Integration with Prediction System

Update `prediction-result.php` to show recommendations:

```php
<?php
include('include/DoctorRecommendationSystem.php');

$recommendationSystem = new DoctorRecommendationSystem($con);

// Display recommendation
echo $recommendationSystem->generateRecommendationHTML(
    $prediction['predicted_disease'],
    $prediction['confidence_score']
);

// Get available doctors
$recommendedDoctors = $recommendationSystem->getRecommendedDoctors(
    $prediction['predicted_disease']
);

if($recommendedDoctors) {
    echo '<h6>Available Specialists:</h6>';
    echo '<ul>';
    foreach($recommendedDoctors as $doctor) {
        echo '<li>' . $doctor['doctorName'] . ' - Fee: ' . $doctor['consulting_fee'] . '</li>';
    }
    echo '</ul>';
}
?>
```

### 3. Symptom-Based Recommendations

The system provides disease-specific recommendations:

#### For Hypertension & Diabetes:
- Regular monitoring and follow-up appointments required
- Lifestyle modifications: Diet control and exercise
- Long-term medication management

#### For Infectious Diseases (Dengue, Typhoid):
- Requires specialized infectious disease management
- Regular blood tests and monitoring needed
- Urgent medical attention may be required

#### For Neurological Issues (Migraine):
- Identify and avoid migraine triggers
- Preventive medications may be prescribed
- Lifestyle modifications

#### For Gastrointestinal Issues (Gastritis):
- Dietary modifications recommended
- Avoid acidic and spicy foods
- Medication may be prescribed

### 4. Severity Assessment

The system assesses severity based on prediction confidence:

```
Confidence >= 85%  →  High Severity
Confidence >= 70%  →  Medium Severity
Confidence <  70%  →  Low Severity
```

### 5. Appointment Booking Integration

After prediction, patients can directly book with recommended specialist:

```php
<?php
// In prediction-result.php
$specialist = $recommendationSystem->getSpecialist($prediction['predicted_disease']);

// Link to appointment booking with specialist filter
$bookingUrl = 'book-appointment.php?specialist=' . urlencode($specialist);
echo '<a href="' . $bookingUrl . '" class="btn btn-primary">Book Appointment</a>';
?>
```

## API Reference

### DoctorRecommendationSystem Class

#### Constructor
```php
__construct($connection = null)
```
- **Parameters:** `$connection` - MySQLi database connection (optional)
- **Returns:** None

#### getSpecialist($disease)
```php
$specialist = $recommendationSystem->getSpecialist('Flu');
```
- **Parameters:** `$disease` - Disease name
- **Returns:** Specialist name string
- **Example:** Returns "General Physician" for "Flu"

#### getDiseaseInfo($disease)
```php
$info = $recommendationSystem->getDiseaseInfo('Diabetes');
```
- **Parameters:** `$disease` - Disease name
- **Returns:** Array with specialist, description, treatment_approach
- **Example Return:**
```php
Array (
    [specialist] => Endocrinologist
    [description] => Blood sugar disorder...
    [treatment_approach] => Insulin/medication...
)
```

#### getAllMappings()
```php
$mappings = $recommendationSystem->getAllMappings();
```
- **Parameters:** None
- **Returns:** Full mapping array of all diseases
- **Use Case:** Display all disease-specialist mappings

#### getDoctorsForSpecialist($specialization)
```php
$doctors = $recommendationSystem->getDoctorsForSpecialist('Cardiologist');
```
- **Parameters:** `$specialization` - Specialist name
- **Returns:** Array of doctor records or false
- **Database Query:** Fetches from `doctors` table with matching specialization

#### getRecommendedDoctors($disease)
```php
$doctors = $recommendationSystem->getRecommendedDoctors('Hypertension');
```
- **Parameters:** `$disease` - Disease name
- **Returns:** Array of recommended doctors or false
- **Process:** Gets specialist for disease, then fetches matching doctors

#### createRecommendationReport($disease, $confidence)
```php
$report = $recommendationSystem->createRecommendationReport('Migraine', 78.5);
```
- **Parameters:**
  - `$disease` - Disease name
  - `$confidence` - Confidence score (0-100)
- **Returns:** Comprehensive recommendation array
- **Report Contents:**
  - Disease name
  - Recommended specialist
  - Confidence score
  - Severity level
  - Disease description
  - Treatment approach
  - Personalized recommendations

#### generateRecommendationHTML($disease, $confidence)
```php
$html = $recommendationSystem->generateRecommendationHTML('Gastritis', 85.3);
```
- **Parameters:**
  - `$disease` - Disease name
  - `$confidence` - Confidence score (0-100)
- **Returns:** Formatted HTML panel/card
- **Output:** Bootstrap-styled HTML with disease details and recommendations

## Severity Levels

### High Severity
- Conditions requiring urgent specialist attention
- Confidence score >= 85%
- Examples: Hypertension, Dengue, Typhoid
- Display: Red/Danger color

### Medium Severity
- Conditions requiring prompt specialist attention
- Confidence score >= 70% and < 85%
- Examples: Migraine, Gastritis, Diabetes
- Display: Orange/Warning color

### Low Severity
- Conditions that may benefit from specialist consultation
- Confidence score < 70%
- Examples: Common Cold, Flu
- Display: Blue/Info color

## Database Considerations

### Doctor Table Structure
The system queries the `doctors` table:

```sql
SELECT id, doctorName, specialization, consulting_fee
FROM doctors
WHERE specialization LIKE '%Cardiologist%'
AND status = '1'
```

### Required Fields
- `id` - Doctor ID
- `doctorName` - Doctor name
- `specialization` - Medical specialization
- `consulting_fee` - Consultation fee
- `status` - Active status (1 = active)
- `email` - Doctor email

## Use Cases

### 1. Patient Notification
```php
$disease = $prediction['predicted_disease'];
$specialist = $recommendationSystem->getSpecialist($disease);
$message = "Your prediction indicates $disease. Please consult a $specialist.";
// Send notification to patient
```

### 2. Doctor Auto-Selection
```php
$doctors = $recommendationSystem->getRecommendedDoctors($disease);
if($doctors) {
    $doctor = $doctors[0]; // Get first recommended doctor
    // Pre-fill appointment form with doctor
}
```

### 3. Referral System
```php
$info = $recommendationSystem->getDiseaseInfo($disease);
$referralText = "Patient referred to " . $info['specialist'] . 
                " for " . $info['description'];
// Create referral
```

### 4. Health Dashboard
```php
$mappings = $recommendationSystem->getAllMappings();
// Display as reference guide or educational material
```

### 5. Report Generation
```php
$report = $recommendationSystem->createRecommendationReport($disease, $confidence);
// Generate PDF or email report with recommendations
```

## Customization

### Adding New Diseases

Edit `DoctorRecommendationSystem.php` and add to `initializeMap()`:

```php
private function initializeMap() {
    $this->diseaseSpecialistMap = array(
        // ... existing entries ...
        
        'Asthma' => array(
            'specialist' => 'Pulmonologist',
            'description' => 'Chronic respiratory condition affecting airways',
            'treatment_approach' => 'Inhalers, medications, and trigger avoidance'
        ),
        // ... more entries ...
    );
}
```

### Adding Severity-Based Logic

Extend `assessSeverity()` method:

```php
private function assessSeverity($disease, $confidence) {
    // Add disease-specific severity logic
    if($disease == 'Dengue' && $confidence >= 70) {
        return 'Critical'; // Higher severity for Dengue
    }
    
    // Default logic
    if($confidence >= 85) return 'High';
    if($confidence >= 70) return 'Medium';
    return 'Low';
}
```

### Customizing Recommendations

Extend `getRecommendations()` method with additional diseases:

```php
case 'YourDisease':
    $recommendations[] = array(
        'priority' => 'High',
        'text' => 'Your custom recommendation',
        'urgency' => 'Immediate'
    );
    break;
```

## Security Considerations

1. **Input Validation:** Always validate disease names before querying
2. **SQL Injection Prevention:** Use prepared statements for database queries
3. **Output Encoding:** Use htmlentities() for HTML output
4. **Access Control:** Verify user authentication before showing recommendations

## Performance Optimization

### Query Optimization
- Indexes on `doctors.specialization` column
- Limit doctor results to active doctors only
- Cache common mappings

### Caching Strategy
```php
// Cache mappings in session
if(!isset($_SESSION['disease_mappings'])) {
    $_SESSION['disease_mappings'] = $recommendationSystem->getAllMappings();
}
```

## Testing Recommendations

### Test Cases

```php
// Test 1: Verify all disease mappings
foreach($recommendationSystem->getAllMappings() as $disease => $info) {
    assert(!empty($info['specialist']));
    assert(!empty($info['description']));
}

// Test 2: Verify specialist retrieval
assert($recommendationSystem->getSpecialist('Flu') === 'General Physician');

// Test 3: Verify HTML generation
$html = $recommendationSystem->generateRecommendationHTML('Diabetes', 90);
assert(strpos($html, 'Endocrinologist') !== false);

// Test 4: Verify severity assessment
// (private method - test indirectly through HTML)
```

## Next Steps

1. Update `prediction-result.php` to display recommendations
2. Add recommendation alerts to patient dashboard
3. Implement referral notifications
4. Create recommendation-based reporting
5. Proceed to PHASE 8: Project Documentation
