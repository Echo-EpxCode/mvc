<?php
// Nag-hnadle sa tanan logic sa Calculator 

class CalculatorModel {
    
    /**
     * Perform addition
     */
    public function add($num1, $num2) {
        return $num1 + $num2;
    }
    
    /**
     * Perform subtraction
     */
    public function subtract($num1, $num2) {
        return $num1 - $num2;
    }
    
    /**
     * Perform multiplication
     */
    public function multiply($num1, $num2) {
        return $num1 * $num2;
    }
    
    /**
     * Perform division
     */
    public function divide($num1, $num2) {
        // Check for division by zero
        if ($num2 == 0) {
            return "Error: Cannot divide by zero!";
        }
        return $num1 / $num2;
    }
    
    /**
     * Main process sa pagcalculate
     */
    public function calculate($num1, $num2, $operation) {
        switch ($operation) {
            case 'add':
                return $this->add($num1, $num2);
            case 'subtract':
                return $this->subtract($num1, $num2);
            case 'multiply':
                return $this->multiply($num1, $num2);
            case 'divide':
                return $this->divide($num1, $num2);
            default:
                return "Invalid operation!";
        }
    }
}
