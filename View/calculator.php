<?php
// Design sa main page

$num1 = isset($data['num1']) ? $data['num1'] : '';
$num2 = isset($data['num2']) ? $data['num2'] : '';
$operation = isset($data['operation']) ? $data['operation'] : 'add';
$result = isset($data['result']) ? $data['result'] : '';
$error = isset($data['error']) ? $data['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Calculator</title>
    <!-- Bootstrap CSS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .calculator-container {
            max-width: 500px;
            margin: 50px auto;
        }
        .result-box {
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="calculator-container">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Calculator</h4>
                </div>
                <div class="card-body">
                    <!-- Calculator Form -->
                    <form method="POST" action="">
                        <!-- First Number Input -->
                        <div class="mb-3">
                            <label for="num1" class="form-label">First Number:</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="num1" 
                                   name="num1" 
                                   value="<?php echo htmlspecialchars($num1); ?>" 
                                   placeholder="Enter first number"
                                   step="any" 
                                   required>
                        </div>
                        
                        <!-- Operation Selection -->
                        <div class="mb-3">
                            <label for="operation" class="form-label">Operation:</label>
                            <select class="form-select" id="operation" name="operation">
                                <option value="add" <?php echo ($operation == 'add') ? 'selected' : ''; ?>>
                                    ➕ Addition (+)
                                </option>
                                <option value="subtract" <?php echo ($operation == 'subtract') ? 'selected' : ''; ?>>
                                    ➖ Subtraction (-)
                                </option>
                                <option value="multiply" <?php echo ($operation == 'multiply') ? 'selected' : ''; ?>>
                                    ✖️ Multiplication (×)
                                </option>
                                <option value="divide" <?php echo ($operation == 'divide') ? 'selected' : ''; ?>>
                                    ➗ Division (÷)
                                </option>
                            </select>
                        </div>
                        
                        <!-- Second Number Input -->
                        <div class="mb-3">
                            <label for="num2" class="form-label">Second Number:</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="num2" 
                                   name="num2" 
                                   value="<?php echo htmlspecialchars($num2); ?>" 
                                   placeholder="Enter second number"
                                   step="any" 
                                   required>
                        </div>
                        
                        <!-- Calculate Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Calculate
                            </button>
                        </div>
                    </form>
                    
                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger mt-3" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Result Display -->
                    <?php if (!empty($result)): ?>
                        <div class="result-box mt-3 p-3 rounded">
                           <h50">
                                <strong>Result:</strong> 
                                <span class="text-primary">
                                    <?php echo htmlspecialchars($result); ?>
                                </span>
                            </h5>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS from CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>