<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:./index.php");
}
// Database connection
include('./includes/db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Test - Unique Academy</title>
    <style>
        .create-test-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5a6fd8;
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #059669;
            transform: translateY(-2px);
        }

        .btn:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .message.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .instructions {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .instructions h4 {
            margin: 0 0 10px 0;
            color: #0369a1;
        }

        .instructions ul {
            margin: 0;
            padding-left: 20px;
            color: #475569;
        }

        .instructions li {
            margin-bottom: 5px;
        }

        .field-error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .create-test-container {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="create-test-container">
        <h2 class="form-title">Create New Test</h2>
        
        <div id="messageContainer"></div>

        <div class="instructions">
            <h4>📝 Instructions</h4>
            <ul>
                <li>Enter a unique test name</li>
                <li>Select the class for which this test is intended</li>
                <li>Test names must be unique for each class</li>
                <li>After creation, you can add questions to this test</li>
            </ul>
        </div>
        
        <form id="createTestForm">
            <!-- Test Name -->
            <div class="form-group">
                <label class="form-label" for="test_name">Test Name</label>
                <input type="text" class="form-input" id="test_name" name="test_name" 
                       placeholder="Enter test name (e.g., Mid Term, Final Exam, Unit Test)" 
                       value="" required>
            </div>
            
            <!-- Class Selection -->
            <div class="form-group">
                <label class="form-label" for="class">Select Class</label>
                <select class="form-select" id="classname" name="class" required>
                    <option value="">-- Select Class --</option>
                    <option value="9">Class 9</option>
                    <option value="10">Class 10</option>
                    <option value="11">Class 11</option>
                    <option value="12">Class 12</option>
                </select>
            </div>
            
            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn btn-primary" id="backBtn">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button type="button" class="btn btn-success" id="submitBtn">
                    <i class="fas fa-plus-circle"></i> Create Test
                </button>
            </div>
        </form>

        <!-- Recent Tests Section -->
        <div style="margin-top: 40px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
            <h3 style="color: #374151; margin-bottom: 15px;">Recent Tests</h3>
            <div id="recentTestsContainer">
                <?php if (!empty($recent_tests)): ?>
                    <div style="background: #f8fafc; border-radius: 8px; padding: 15px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th style="text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb;">Test Name</th>
                                    <th style="text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb;">Class</th>
                                    <th style="text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb;">Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_tests as $test): ?>
                                    <tr>
                                        <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;"><?php echo htmlspecialchars($test['test_name']); ?></td>
                                        <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">Class <?php echo htmlspecialchars($test['class']); ?></td>
                                        <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;"><?php echo date('M j, Y', strtotime($test['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 20px; color: #6b7280; font-style: italic;">
                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; color: #9ca3af;"></i>
                        <p>No tests created yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
       $(document).ready(function(){
        $("#submitBtn").click(function(e){
            e.preventDefault();
            $.ajax({
           type:"POST",
           url:"./php/process-create-test.php",
           data:{
            testname:$("#test_name").val(),
            classname:$("#classname").val()
           },
           success:function(res){
            alert(res)
           }
            });
        });
       });
    </script>
</body>
</html>