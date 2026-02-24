<?php
// Start the session to store calculator data
session_start();

// Load the Model
require_once 'Model/CalculatorModel.php';

// Load the Controller
require_once 'Controller/CalculatorController.php';

// Create controller instance and process the request
$controller = new CalculatorController();
$controller->handleRequest();

// Get the data from controller to pass to view
$data = $controller->getData();

// Now include the view and make data available
include 'View/calculator.php';
?>