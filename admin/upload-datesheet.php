<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Datesheet - Unique Academy</title>
    <style>
        .upload-datesheet-container {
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

        .form-select, .file-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .file-input {
            padding: 10px;
        }

        .form-select:focus, .file-input:focus {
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

        .file-info {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 5px;
            padding: 10px;
            margin-top: 5px;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .progress-container {
            display: none;
            margin-top: 15px;
        }

        .progress-bar {
            width: 100%;
            height: 20px;
            background-color: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #059669);
            width: 0%;
            transition: width 0.3s ease;
        }

        .progress-text {
            text-align: center;
            margin-top: 5px;
            font-size: 0.9rem;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .upload-datesheet-container {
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
    <div class="upload-datesheet-container">
        <h2 class="form-title">Upload Datesheet PDF</h2>
        
        <div id="messageContainer"></div>

        <div class="instructions">
            <h4>📋 Upload Instructions</h4>
            <ul>
                <li>Select the class for which you want to upload datesheet</li>
                <li>Select the test for which this datesheet is for</li>
                <li>Choose a PDF file (max 10MB)</li>
                <li>If datesheet already exists for this class and test, it will be updated</li>
                <li>Only PDF files are allowed</li>
            </ul>
        </div>
        
        <form id="uploadForm">
            <!-- Class Selection -->
            <div class="form-group">
                <label class="form-label" for="class">Select Class</label>
                <select class="form-select" id="class" name="class" required>
                    <option value="">-- Select Class --</option>
                    <option value="9">Class 9</option>
                    <option value="10">Class 10</option>
                    <option value="11">Class 11</option>
                    <option value="12">Class 12</option>
                </select>
            </div>

            <!-- Test Selection -->
            <div class="form-group">
                <label class="form-label" for="test">Select Test</label>
                <select class="form-select" id="test" name="test" required disabled>
                    <option value="">-- First Select Class --</option>
                </select>
            </div>

            <!-- PDF File Upload -->
            <div class="form-group">
                <label class="form-label" for="pdf_file">Select PDF File</label>
                <input type="file" class="file-input" id="pdf_file" name="pdf_file" 
                       accept=".pdf" required>
                <div class="file-info">
                    <small>Maximum file size: 10MB | Allowed format: PDF only</small>
                </div>
                
                <!-- Progress Bar -->
                <div class="progress-container" id="progressContainer">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-text" id="progressText">0%</div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn btn-primary" id="backBtn">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button type="button" class="btn btn-success" id="uploadBtn" disabled>
                    <i class="fas fa-upload"></i> Upload Datesheet
                </button>
            </div>
        </form>
    </div>

    <!-- jQuery CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
        $(document).ready(function() {
            console.log('=== Upload Datesheet Page Loaded with jQuery ===');
            
            // Class change event to load tests
            $('#class').change(function() {
                var selectedClass = $(this).val();
                console.log('Class selected:', selectedClass);
                
                if (selectedClass) {
                    // Enable test dropdown and show loading
                    $('#test').prop('disabled', false).html('<option value="">Loading tests...</option>');
                    $('#uploadBtn').prop('disabled', true);
                    
                    // Fetch tests for selected class
                    $.ajax({
                        url: './php/get-tests.php',
                        type: 'POST',
                        data: {
                            classname: selectedClass
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log('Tests response:', response);
                            
                            if (response.status === 'success') {
                                var testOptions = '<option value="">-- Select Test --</option>';
                                
                                $.each(response.tests, function(index, test) {
                                    testOptions += '<option value="' + test.test_name + '">' + test.test_name + '</option>';
                                });
                                
                                $('#test').html(testOptions);
                                showMessage('Tests loaded successfully!', 'success');
                            } else {
                                $('#test').html('<option value="">' + response.message + '</option>');
                                showMessage(response.message, 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading tests:', error);
                            $('#test').html('<option value="">Error loading tests</option>');
                            showMessage('Error loading tests: ' + error, 'error');
                        }
                    });
                } else {
                    // Reset test dropdown
                    $('#test').prop('disabled', true).html('<option value="">-- First Select Class --</option>');
                    $('#uploadBtn').prop('disabled', true);
                }
            });
            
            // Test change event
            $('#test').change(function() {
                var selectedTest = $(this).val();
                if (selectedTest) {
                    $('#uploadBtn').prop('disabled', false);
                } else {
                    $('#uploadBtn').prop('disabled', true);
                }
            });

            // Back button
            $('#backBtn').click(function() {
                console.log('Back button clicked');
                if (typeof loadContent === 'function') {
                    loadContent('manage-datesheets.php', 'Manage Datesheets');
                }
            });

            // Upload button
            $('#uploadBtn').click(function() {
                console.log('=== Upload Button Clicked ===');
                
                var classSelect = $('#class').val();
                var testSelect = $('#test').val();
                var fileInput = $('#pdf_file')[0].files[0];
                
                console.log('Class selected:', classSelect);
                console.log('Test selected:', testSelect);
                console.log('File selected:', fileInput);
                
                // Clear previous messages
                $('#messageContainer').html('');
                
                // Validation
                if (!classSelect) {
                    showMessage('Please select a class!', 'error');
                    return;
                }
                
                if (!testSelect) {
                    showMessage('Please select a test!', 'error');
                    return;
                }
                
                if (!fileInput) {
                    showMessage('Please select a PDF file!', 'error');
                    return;
                }
                
                // Validate file type
                if (fileInput.type !== 'application/pdf') {
                    showMessage('Please select a PDF file only!', 'error');
                    return;
                }
                
                // Validate file size (10MB)
                if (fileInput.size > 10 * 1024 * 1024) {
                    showMessage('File size must be less than 10MB!', 'error');
                    return;
                }
                
                console.log('Starting file upload process...');
                
                // Start upload
                uploadFile(classSelect, testSelect, fileInput);
            });

            function uploadFile(classSelect, testSelect, file) {
                console.log('Starting upload for class:', classSelect, 'Test:', testSelect, 'File:', file.name);
                
                // Disable upload button
                $('#uploadBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');
                
                // Show progress bar
                $('#progressContainer').show();
                updateProgress(0);
                
                // Create FormData
                var formData = new FormData();
                formData.append('class', classSelect);
                formData.append('test', testSelect);
                formData.append('pdf_file', file);
                
                console.log('FormData created, sending AJAX request...');
                
                // jQuery AJAX request
                $.ajax({
                    url: './php/upload-datesheet-backend.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        
                        // Upload progress
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                var percentComplete = (e.loaded / e.total) * 100;
                                updateProgress(percentComplete);
                                console.log('Upload progress:', percentComplete.toFixed(2) + '%');
                            }
                        }, false);
                        
                        return xhr;
                    },
                    success: function(response) {
                        console.log('Server response received:', response);
                        
                        try {
                            var data = typeof response === 'string' ? JSON.parse(response) : response;
                            
                            if (data.success) {
                                showMessage(data.message, 'success');
                                // Clear form
                                $('#uploadForm')[0].reset();
                                $('#progressContainer').hide();
                                $('#test').prop('disabled', true).html('<option value="">-- First Select Class --</option>');
                                $('#uploadBtn').prop('disabled', true);
                                
                                console.log('Upload successful!');
                                
                                // Refresh page after 2 seconds
                                setTimeout(function() {
                                    if (typeof loadContent === 'function') {
                                        console.log('Refreshing manage datesheets page...');
                                        loadContent('manage-datesheets.php', 'Manage Datesheets');
                                    }
                                }, 2000);
                            } else {
                                showMessage(data.message, 'error');
                                console.error('Upload failed:', data.message);
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            showMessage('Error parsing server response', 'error');
                        }
                        
                        // Re-enable upload button
                        $('#uploadBtn').prop('disabled', false).html('<i class="fas fa-upload"></i> Upload Datesheet');
                        $('#progressContainer').hide();
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        showMessage('Network error occurred: ' + error, 'error');
                        
                        // Re-enable upload button
                        $('#uploadBtn').prop('disabled', false).html('<i class="fas fa-upload"></i> Upload Datesheet');
                        $('#progressContainer').hide();
                    }
                });
                
                console.log('AJAX request sent to upload-datesheet-backend.php');
            }

            function updateProgress(percent) {
                $('#progressFill').css('width', percent + '%');
                $('#progressText').text(Math.round(percent) + '%');
            }

            function showMessage(message, type) {
                $('#messageContainer').html(
                    '<div class="message ' + type + '">' + message + '</div>'
                );
                console.log('Message shown:', type, '-', message);
            }

            // File input change event
            $('#pdf_file').change(function(e) {
                var file = e.target.files[0];
                if (file) {
                    console.log('File selected:', file.name, 'Type:', file.type, 'Size:', file.size);
                }
            });
        });
    </script>
</body>
</html>