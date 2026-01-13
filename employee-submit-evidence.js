document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('evidenceForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const taskId = document.getElementById('taskId').value;
        const files = document.getElementById('evidenceFiles').files;
        const notes = document.getElementById('notes').value;
        const replaceMode = document.getElementById('replaceMode').value === '1';
        
        // Validate files
        if (files.length === 0) {
            alert('Please select at least one file to upload.');
            return;
        }
        
        // Check file sizes (50MB limit total)
        let totalSize = 0;
        for (let i = 0; i < files.length; i++) {
            totalSize += files[i].size;
        }
        
        if (totalSize > 50 * 1024 * 1024) { // 50MB in bytes
            alert('Total file size exceeds 50MB limit. Please select smaller files.');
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
            
            // Append all files
            for (let i = 0; i < files.length; i++) {
                formData.append('evidence_files[]', files[i]);
            }
            
            const response = await fetch('employee-submit-evidence-process.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(result.message || 'Evidence submitted successfully!');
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