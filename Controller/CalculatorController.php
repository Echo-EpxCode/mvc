<?php
// Nag-handle sa User's request ug ngconnecnt sa Model/CalculatorModel.php
class CalculatorController {
    
    // Store the model instance
    private $model;
    
    // Store data to pass to the view
    private $data = [];
    
    /**
     * Constructor - Initialize the model
     */
    public function __construct() {
        // Create the calculator model
        $this->model = new CalculatorModel();
    }
    
    /**
     * Handle the incoming request and determine what to do
     */
    public function handleRequest() {
        // Check if form was submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processCalculation();
        }
    }
    
    /**
     * Process the calculator form submission
     */
    private function processCalculation() {
        // Get input values from form, or set default empty values
        $num1 = isset($_POST['num1']) ? $_POST['num1'] : '';
        $num2 = isset($_POST['num2']) ? $_POST['num2'] : '';
        $operation = isset($_POST['operation']) ? $_POST['operation'] : 'add';
        
        // Store in session so values persist after form submission
        $_SESSION['num1'] = $num1;
        $_SESSION['num2'] = $num2;
        $_SESSION['operation'] = $operation;
        
        // Validate inputs - make sure they are numbers
        if (empty($num1) || empty($num2)) {
            $this->data['error'] = "Please enter both numbers!";
        } elseif (!is_numeric($num1) || !is_numeric($num2)) {
            $this->data['error'] = "Please enter valid numbers!";
        } else {
            // Convert to numbers (float for decimal support)
            $num1 = (float)$num1;
            $num2 = (float)$num2;
            
            // Perform the calculation using the model
            $result = $this->model->calculate($num1, $num2, $operation);
            
            // Store result in session and data array
            $_SESSION['result'] = $result;
            $this->data['result'] = $result;
        }
    }
    
    /**
     * Get data to pass to the view
     */
    public function getData() {
        // If data is in session, use it
        if (isset($_SESSION['num1'])) {
            $this->data['num1'] = $_SESSION['num1'];
        }
        if (isset($_SESSION['num2'])) {
            $this->data['num2'] = $_SESSION['num2'];
        }
        if (isset($_SESSION['operation'])) {
            $this->data['operation'] = $_SESSION['operation'];
        }
        
        return $this->data;
    }
}
?>