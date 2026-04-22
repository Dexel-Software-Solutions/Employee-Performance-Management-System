document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('evidenceForm');
    const submitBtn = document.getElementById('submitBtn');
    const fileInput = document.getElementById('evidenceFiles');
    const fileListContainer = document.createElement('div');
    fileListContainer.id = 'fileListContainer';
    fileListContainer.className = 'mt-3';
    fileInput.parentNode.appendChild(fileListContainer);
    
    // Array to accumulate selected files
    let selectedFiles = [];
    const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10MB per file
    const ALLOWED_TYPES = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    
    // Handle file selection
    fileInput.addEventListener('change', function(e) {
        const newFiles = Array.from(e.target.files);
        
        // Validate and add new files
        for (const file of newFiles) {
            // Check file type
            const extension = file.name.split('.').pop().toLowerCase();
            if (!ALLOWED_TYPES.includes(extension)) {
                alert(`File type not allowed: ${file.name}\nAllowed types: PDF, DOC, DOCX, JPG, JPEG, PNG`);
                continue;
            }
            
            // Check file size (10MB limit per file)
            if (file.size > MAX_FILE_SIZE) {
                alert(`File exceeds 10MB limit: ${file.name}\nFile size: ${(file.size / 1024 / 1024).toFixed(2)}MB`);
                continue;
            }
            
            // Check for duplicates
            const isDuplicate = selectedFiles.some(f => f.name === file.name && f.size === file.size);
            if (!isDuplicate) {
                selectedFiles.push(file);
            }
        }
        
        // Clear the file input to allow re-selection of same files if needed
        fileInput.value = '';
        
        // Update the file list display
        renderFileList();
    });
    
    // Render the file list with remove buttons
    function renderFileList() {
        if (selectedFiles.length === 0) {
            fileListContainer.innerHTML = '';
            return;
        }
        
        let html = '<div class="card"><div class="card-header"><strong>Selected Files (' + selectedFiles.length + ')</strong></div>';
        html += '<div class="card-body p-2"><ul class="list-group list-group-flush">';
        
        selectedFiles.forEach((file, index) => {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            html += `
                <li class="list-group-item d-flex justify-content-between align-items-center px-2 py-2">
                    <div>
                        <i class="fas fa-file me-2 text-primary"></i>
                        <strong>${file.name}</strong>
                        <small class="text-muted ms-2">(${fileSize} MB)</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger remove-file-btn" data-index="${index}" title="Remove file">
                        <i class="fas fa-times" style="font-weight: bold;"></i>
                    </button>
                </li>
            `;
        });
        
        html += '</ul></div></div>';
        fileListContainer.innerHTML = html;
        
        // Add event listeners to remove buttons
        document.querySelectorAll('.remove-file-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                selectedFiles.splice(index, 1);
                renderFileList();
            });
        });
    }
    
    // Handle form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const taskId = document.getElementById('taskId').value;
        const notes = document.getElementById('notes').value;
        const replaceMode = document.getElementById('replaceMode').value === '1';
        
        // Validate files
        if (selectedFiles.length === 0) {
            alert('Please select at least one file to upload.');
            return;
        }
        
        // Disable submit button during upload
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Uploading...';
        
        try {
            const formData = new FormData();
            formData.append('task_id', taskId);
            formData.append('notes', notes);
            formData.append('replace_mode', replaceMode ? '1' : '0');
            
            // Append all accumulated files
            selectedFiles.forEach((file, index) => {
                formData.append('evidence_files[]', file);
            });
            
            const response = await fetch('employee-submit-evidence-process.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(result.message || 'Evidence submitted successfully!');
                // Clear the file list
                selectedFiles = [];
                renderFileList();
                // Redirect to tasks page after successful submission
                setTimeout(() => {
                    window.location.href = 'employee-tasks.php';
                }, 2000);
            } else {
                alert('Error: ' + (result.message || 'Failed to submit evidence.'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Network error occurred. Please try again.');
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Submit Evidence';
        }
    });
});
