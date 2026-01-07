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
    <title>Upload Study Material - Unique Academy</title>
    <style>
        .upload-material-container {
            max-width: 700px;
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

        .form-input, .form-select, .form-textarea, .file-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .file-input {
            padding: 10px;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus, .file-input:focus {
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 768px) {
            .upload-material-container {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                width: 100%;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="upload-material-container">
        <h2 class="form-title">Upload Study Material</h2>
        
        <div id="messageContainer"></div>

        <div class="instructions">
            <h4>📚 Upload Instructions</h4>
            <ul>
                <li>Provide a clear title and description for the study material</li>
                <li>Select the appropriate class and subject</li>
                <li>Choose a document file (PDF, DOC, DOCX, PPT, PPTX)</li>
                <li>Maximum file size: 25MB</li>
                <li>Files will be organized by class and subject for easy access</li>
            </ul>
        </div>
        
        <form id="uploadForm">
            <!-- Material Title -->
            <div class="form-group">
                <label class="form-label" for="title">Material Title *</label>
                <input type="text" class="form-input" id="title" name="title" 
                       placeholder="Enter study material title" required>
            </div>

            <!-- Material Description -->
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-textarea" id="description" name="description" 
                          placeholder="Enter description about this study material (optional)"></textarea>
            </div>

            <!-- Class and Subject Selection -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="class">Class *</label>
                    <select class="form-select" id="class" name="class" required>
                        <option value="">-- Select Class --</option>
                        <option value="9">Class 9</option>
                        <option value="10">Class 10</option>
                        <option value="11">Class 11</option>
                        <option value="12">Class 12</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Subject</label>
                    <input class="form-input" id="subject" name="subject" placeholder="Enter Subject Name">
                </div>
            </div>

            <!-- Document File Upload -->
            <div class="form-group">
                <label class="form-label" for="document_file">Select Document File *</label>
                <input type="file" class="file-input" id="document_file" name="document_file" 
                       accept=".pdf,.doc,.docx,.ppt,.pptx,.txt" required>
                <div class="file-info">
                    <small>Maximum file size: 25MB | Allowed formats: PDF, DOC, DOCX, PPT, PPTX, TXT</small>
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
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
                <button type="button" class="btn btn-success" id="uploadBtn" disabled>
                    <i class="fas fa-upload"></i> Upload Study Material
                </button>
            </div>
        </form>
    </div>

    <!-- jQuery CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
$(document).ready(function() {
    console.log('=== Upload Study Material Page Loaded ===');
    
    // Enable upload button when form is filled
    function checkFormValidity() {
        var title = $('#title').val().trim();
        var classSelect = $('#class').val();
        var fileInput = $('#document_file')[0].files[0];
        
        if (title && classSelect && fileInput) {
            $('#uploadBtn').prop('disabled', false);
        } else {
            $('#uploadBtn').prop('disabled', true);
        }
    }
    
    // Form field change events
    $('#title, #class').on('input change', checkFormValidity);
    $('#document_file').change(function(e) {
        var file = e.target.files[0];
        if (file) {
            console.log('File selected:', file.name, 'Type:', file.type, 'Size:', file.size);
            checkFormValidity();
        }
    });

    // Back button
    $('#backBtn').click(function() {
        console.log('Back button clicked');
        if (typeof loadContent === 'function') {
            loadContent('admin-dashboard.php', 'Admin Dashboard');
        } else {
            window.history.back();
        }
    });

    // Upload button
    $('#uploadBtn').click(function() {
        console.log('=== Upload Button Clicked ===');
        
        var title = $('#title').val().trim();
        var description = $('#description').val().trim();
        var classSelect = $('#class').val();
        var subject = $('#subject').val();
        var fileInput = $('#document_file')[0].files[0];
        
        console.log('Form data:', {
            title: title,
            description: description,
            class: classSelect,
            subject: subject,
            file: fileInput ? fileInput.name : 'No file'
        });
        
        // Clear previous messages
        $('#messageContainer').html('');
        
        // Validation
        if (!title) {
            showMessage('Please enter a title for the study material!', 'error');
            return;
        }
        
        if (!classSelect) {
            showMessage('Please select a class!', 'error');
            return;
        }
        
        if (!fileInput) {
            showMessage('Please select a document file!', 'error');
            return;
        }
        
        // Validate file type
        var allowedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt'];
        var fileExtension = fileInput.name.split('.').pop().toLowerCase();
        
        if (!allowedExtensions.includes(fileExtension)) {
            showMessage('Please select a valid document file (PDF, DOC, DOCX, PPT, PPTX, TXT)!', 'error');
            return;
        }
        
        // Validate file size (25MB)
        if (fileInput.size > 25 * 1024 * 1024) {
            showMessage('File size must be less than 25MB!', 'error');
            return;
        }
        
        console.log('Starting file upload process...');
        
        // Start upload
        uploadFile(title, description, classSelect, subject, fileInput);
    });

    function uploadFile(title, description, classSelect, subject, file) {
        console.log('Starting upload for:', {
            title: title,
            class: classSelect,
            subject: subject,
            file: file.name
        });
        
        // Disable upload button
        $('#uploadBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');
        
        // Show progress bar
        $('#progressContainer').show();
        updateProgress(0);
        
        // Create FormData
        var formData = new FormData();
        formData.append('title', title);
        formData.append('description', description);
        formData.append('class', classSelect);
        formData.append('subject', subject);
        formData.append('document_file', file);
        formData.append('uploaded_by', '<?php echo $_SESSION["admin"] ?? "Admin"; ?>');
        
        console.log('FormData created, sending AJAX request...');
        
        // jQuery AJAX request
        $.ajax({
            url: './php/upload-study-material-backend.php',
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
                console.log('Raw server response:', response);
                
                try {
                    // Try to parse as JSON
                    var data;
                    if (typeof response === 'string') {
                        data = JSON.parse(response);
                    } else {
                        data = response;
                    }
                    
                    if (data.success) {
                        showMessage(data.message, 'success');
                        // Clear form
                        $('#uploadForm')[0].reset();
                        $('#progressContainer').hide();
                        $('#uploadBtn').prop('disabled', true);
                        
                        console.log('Upload successful!');
                        
                        // Redirect to manage study materials page after 2 seconds
                        setTimeout(function() {
                            if (typeof loadContent === 'function') {
                                alert('Redirecting to manage study materials...');
                                
                            } else {
                                alert("Success")
                            }
                        }, 2000);
                    } else {
                        showMessage(data.message, 'error');
                        console.error('Upload failed:', data.message);
                    }
                } catch (e) {
                    console.error('Error parsing response:', e);
                    console.error('Raw response that failed to parse:', response);
                    
                    // Check if response contains HTML error
                    if (typeof response === 'string' && response.includes('<!DOCTYPE') || response.includes('<html')) {
                        showMessage('Server returned HTML instead of JSON. There might be a PHP error. Check server logs.', 'error');
                    } else {
                        showMessage('Error parsing server response. Please check console for details.', 'error');
                    }
                }
                
                // Re-enable upload button
                $('#uploadBtn').prop('disabled', false).html('<i class="fas fa-upload"></i> Upload Study Material');
                $('#progressContainer').hide();
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('XHR response:', xhr.responseText);
                
                showMessage('Network error occurred: ' + error, 'error');
                
                // Re-enable upload button
                $('#uploadBtn').prop('disabled', false).html('<i class="fas fa-upload"></i> Upload Study Material');
                $('#progressContainer').hide();
            }
        });
        
        console.log('AJAX request sent to upload-study-material-backend.php');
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
});
</script>
</body>
</html>