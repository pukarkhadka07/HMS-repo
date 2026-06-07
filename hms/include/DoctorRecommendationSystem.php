<?php
/**
 * PHASE 7: Doctor Recommendation System
 * Hospital Management System - Disease Prediction Module
 * 
 * Maps diseases to recommended doctor specializations
 * and provides doctor recommendation functionality
 * 
 * Author: HMS Development Team
 * Date: 2024
 */

class DoctorRecommendationSystem {
    
    private $diseaseSpecialistMap;
    private $connection;
    
    /**
     * Constructor
     * 
     * @param mysqli $connection Database connection
     */
    public function __construct($connection = null) {
        $this->connection = $connection;
        $this->initializeMap();
    }
    
    /**
     * Initialize disease to specialist mapping
     */
    private function initializeMap() {
        $this->diseaseSpecialistMap = array(
            'Flu' => array(
                'specialist' => 'General Physician',
                'description' => 'Common viral infection causing fever and respiratory symptoms',
                'treatment_approach' => 'Symptomatic treatment, rest, and hydration'
            ),
            'Common Cold' => array(
                'specialist' => 'General Physician',
                'description' => 'Mild viral infection affecting upper respiratory tract',
                'treatment_approach' => 'Home care, fluids, and over-the-counter medications'
            ),
            'Viral Fever' => array(
                'specialist' => 'General Physician',
                'description' => 'Fever caused by viral infections',
                'treatment_approach' => 'Rest, hydration, and supportive care'
            ),
            'Hypertension' => array(
                'specialist' => 'Cardiologist',
                'description' => 'High blood pressure condition requiring cardiovascular management',
                'treatment_approach' => 'Medication, lifestyle changes, and monitoring'
            ),
            'Diabetes' => array(
                'specialist' => 'Endocrinologist',
                'description' => 'Blood sugar disorder requiring metabolic management',
                'treatment_approach' => 'Insulin/medication, diet control, and exercise'
            ),
            'Migraine' => array(
                'specialist' => 'Neurologist',
                'description' => 'Severe headache disorder affecting the nervous system',
                'treatment_approach' => 'Medications, trigger avoidance, and preventive therapy'
            ),
            'Gastritis' => array(
                'specialist' => 'Gastroenterologist',
                'description' => 'Inflammation of stomach lining',
                'treatment_approach' => 'Acid-reducing drugs and dietary modifications'
            ),
            'Dengue' => array(
                'specialist' => 'Infectious Disease Specialist',
                'description' => 'Mosquito-borne viral infection requiring specialized management',
                'treatment_approach' => 'Supportive care, fluid management, and platelet monitoring'
            ),
            'Typhoid' => array(
                'specialist' => 'Infectious Disease Specialist',
                'description' => 'Bacterial infection requiring antibiotic treatment',
                'treatment_approach' => 'Antibiotics, rest, and fluid management'
            )
        );
    }
    
    /**
     * Get recommended specialist for a disease
     * 
     * @param string $disease Disease name
     * @return array|string Specialist information or empty string if not found
     */
    public function getSpecialist($disease) {
        if(isset($this->diseaseSpecialistMap[$disease])) {
            return $this->diseaseSpecialistMap[$disease]['specialist'];
        }
        return 'General Physician';
    }
    
    /**
     * Get disease information
     * 
     * @param string $disease Disease name
     * @return array Disease information
     */
    public function getDiseaseInfo($disease) {
        if(isset($this->diseaseSpecialistMap[$disease])) {
            return $this->diseaseSpecialistMap[$disease];
        }
        
        return array(
            'specialist' => 'General Physician',
            'description' => 'Unknown condition',
            'treatment_approach' => 'Consult with healthcare provider'
        );
    }
    
    /**
     * Get all specialist recommendations
     * 
     * @return array All disease to specialist mappings
     */
    public function getAllMappings() {
        return $this->diseaseSpecialistMap;
    }
    
    /**
     * Get doctors for recommended specialist
     * 
     * @param string $specialization Specialist name
     * @return array|bool Array of doctors or false if connection not available
     */
    public function getDoctorsForSpecialist($specialization) {
        if(!$this->connection) {
            return false;
        }
        
        // Query to get doctors with matching specialization
        $query = "SELECT d.id, d.email, d.doctorName, d.specialization, d.consulting_fee
                  FROM doctors d
                  WHERE d.specialization LIKE '%$specialization%'
                  AND d.status = '1'
                  ORDER BY d.doctorName ASC";
        
        $result = mysqli_query($this->connection, $query);
        
        if(!$result || mysqli_num_rows($result) == 0) {
            return false;
        }
        
        $doctors = array();
        while($row = mysqli_fetch_array($result)) {
            $doctors[] = $row;
        }
        
        return $doctors;
    }
    
    /**
     * Get recommended doctors for a disease
     * 
     * @param string $disease Disease name
     * @return array|bool Array of recommended doctors or false
     */
    public function getRecommendedDoctors($disease) {
        if(!$this->connection) {
            return false;
        }
        
        // Get specialist for disease
        $specialist = $this->getSpecialist($disease);
        
        // Get doctors for that specialist
        return $this->getDoctorsForSpecialist($specialist);
    }
    
    /**
     * Create recommendation report
     * 
     * @param string $disease Disease name
     * @param float $confidence Confidence score
     * @return array Recommendation report
     */
    public function createRecommendationReport($disease, $confidence = 0) {
        $info = $this->getDiseaseInfo($disease);
        $specialist = $this->getSpecialist($disease);
        
        return array(
            'disease' => $disease,
            'specialist' => $specialist,
            'confidence' => $confidence,
            'description' => $info['description'],
            'treatment_approach' => $info['treatment_approach'],
            'severity' => $this->assessSeverity($disease, $confidence),
            'recommendations' => $this->getRecommendations($disease, $confidence)
        );
    }
    
    /**
     * Assess disease severity based on confidence score
     * 
     * @param string $disease Disease name
     * @param float $confidence Confidence score
     * @return string Severity level
     */
    private function assessSeverity($disease, $confidence) {
        if($confidence >= 85) {
            return 'High';
        } elseif($confidence >= 70) {
            return 'Medium';
        } else {
            return 'Low';
        }
    }
    
    /**
     * Get recommendations for the disease
     * 
     * @param string $disease Disease name
     * @param float $confidence Confidence score
     * @return array Recommendations
     */
    private function getRecommendations($disease, $confidence) {
        $recommendations = array();
        
        // Always recommend
        $recommendations[] = array(
            'priority' => 'High',
            'text' => 'Consult with ' . $this->getSpecialist($disease),
            'urgency' => 'Soon'
        );
        
        // Based on confidence
        if($confidence < 70) {
            $recommendations[] = array(
                'priority' => 'Medium',
                'text' => 'Consider getting a second opinion',
                'urgency' => 'Normal'
            );
        }
        
        // Disease-specific recommendations
        switch($disease) {
            case 'Hypertension':
            case 'Diabetes':
                $recommendations[] = array(
                    'priority' => 'High',
                    'text' => 'Regular monitoring and follow-up appointments required',
                    'urgency' => 'Immediate'
                );
                $recommendations[] = array(
                    'priority' => 'Medium',
                    'text' => 'Lifestyle modifications: Diet control and exercise',
                    'urgency' => 'Immediate'
                );
                break;
            
            case 'Dengue':
            case 'Typhoid':
                $recommendations[] = array(
                    'priority' => 'High',
                    'text' => 'Requires specialized infectious disease management',
                    'urgency' => 'Urgent'
                );
                $recommendations[] = array(
                    'priority' => 'High',
                    'text' => 'Regular blood tests and monitoring needed',
                    'urgency' => 'Immediate'
                );
                break;
            
            case 'Migraine':
                $recommendations[] = array(
                    'priority' => 'Medium',
                    'text' => 'Identify and avoid migraine triggers',
                    'urgency' => 'Normal'
                );
                $recommendations[] = array(
                    'priority' => 'Medium',
                    'text' => 'Preventive medications may be prescribed',
                    'urgency' => 'Normal'
                );
                break;
            
            case 'Gastritis':
                $recommendations[] = array(
                    'priority' => 'Medium',
                    'text' => 'Dietary modifications recommended',
                    'urgency' => 'Normal'
                );
                $recommendations[] = array(
                    'priority' => 'Medium',
                    'text' => 'Avoid acidic and spicy foods',
                    'urgency' => 'Immediate'
                );
                break;
            
            default:
                $recommendations[] = array(
                    'priority' => 'Medium',
                    'text' => 'Follow medical advice and rest',
                    'urgency' => 'Normal'
                );
                break;
        }
        
        return $recommendations;
    }
    
    /**
     * Generate HTML recommendation card
     * 
     * @param string $disease Disease name
     * @param float $confidence Confidence score
     * @return string HTML content
     */
    public function generateRecommendationHTML($disease, $confidence) {
        $info = $this->getDiseaseInfo($disease);
        $severity = $this->assessSeverity($disease, $confidence);
        $recommendations = $this->getRecommendations($disease, $confidence);
        
        $severity_color = $severity == 'High' ? 'danger' : ($severity == 'Medium' ? 'warning' : 'info');
        
        $html = '<div class="panel panel-' . $severity_color . ' no-radius">';
        $html .= '<div class="panel-heading">';
        $html .= '<h5 class="panel-title">Recommendation for ' . htmlentities($disease) . '</h5>';
        $html .= '</div>';
        $html .= '<div class="panel-body">';
        
        $html .= '<table class="table table-striped">';
        $html .= '<tbody>';
        $html .= '<tr><td><strong>Specialist:</strong></td><td>' . htmlentities($info['specialist']) . '</td></tr>';
        $html .= '<tr><td><strong>Severity:</strong></td><td><span class="label label-' . $severity_color . '">' . $severity . '</span></td></tr>';
        $html .= '<tr><td><strong>Confidence:</strong></td><td>' . number_format($confidence, 2) . '%</td></tr>';
        $html .= '<tr><td><strong>Description:</strong></td><td>' . htmlentities($info['description']) . '</td></tr>';
        $html .= '<tr><td><strong>Treatment Approach:</strong></td><td>' . htmlentities($info['treatment_approach']) . '</td></tr>';
        $html .= '</tbody>';
        $html .= '</table>';
        
        $html .= '<h6><strong>Recommendations:</strong></h6>';
        $html .= '<ul>';
        foreach($recommendations as $rec) {
            $priority_color = $rec['priority'] == 'High' ? 'red' : 'orange';
            $html .= '<li style="margin-bottom: 10px;">';
            $html .= '<span style="color:' . $priority_color . '; font-weight: bold;">[' . $rec['priority'] . ']</span> ';
            $html .= htmlentities($rec['text']);
            $html .= ' <span style="color: gray;">(' . htmlentities($rec['urgency']) . ')</span>';
            $html .= '</li>';
        }
        $html .= '</ul>';
        
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
}

?>
