// Function to check and show best field officer popup
async function checkAndShowBestFieldOfficerPopup() {
    try {
        // Check if we should show the popup
        const response = await fetch('api_best_employee.php?action=check_best_employee_popup');
        const result = await response.json();
        
        if (result.showPopup && result.bestFieldOfficer) {
            // Show the popup
            showBestFieldOfficerPopup(result.bestFieldOfficer);
        }
    } catch (error) {
        console.error('Error checking for best field officer popup:', error);
    }
}

// Function to show the best field officer popup
function showBestFieldOfficerPopup(employee) {
    // Create popup HTML
    const popupHtml = `
        <div class="modal fade" id="bestFieldOfficerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-trophy me-2"></i>Field Officer of the Month
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-trophy text-warning" style="font-size: 4rem;"></i>
                        </div>
                        <h4>Congratulations!</h4>
                        <h5 class="text-primary">${employee.first_name} ${employee.last_name}</h5>
                        <p class="text-muted">@${employee.username}</p>
                        
                        <div class="row mt-4">
                            <div class="col-4">
                                <div class="bg-light p-2 rounded">
                                    <div class="fw-bold">${employee.avg_rating ? parseFloat(employee.avg_rating).toFixed(1) : 'N/A'}</div>
                                    <div class="small text-muted">Avg Rating</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light p-2 rounded">
                                    <div class="fw-bold">${employee.completed_tasks || 0}</div>
                                    <div class="small text-muted">Tasks Completed</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light p-2 rounded">
                                    <div class="fw-bold">${employee.total_reviews || 0}</div>
                                    <div class="small text-muted">Reviews</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <p class="text-muted">
                                <i class="fas fa-star text-warning me-1"></i>
                                Recognized for outstanding performance this month!
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">
                            <i class="fas fa-thumbs-up me-1"></i>Congratulate
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add popup to DOM
    const popupContainer = document.createElement('div');
    popupContainer.innerHTML = popupHtml;
    document.body.appendChild(popupContainer);
    
    // Show popup
    const modal = new bootstrap.Modal(document.getElementById('bestFieldOfficerModal'));
    modal.show();
    
    // Mark popup as shown
    fetch('api_best_employee.php?action=mark_best_employee_popup_shown');
    
    // Remove popup from DOM when closed
    document.getElementById('bestFieldOfficerModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('bestFieldOfficerModal').remove();
    });
}

// Call the function when the page loads
document.addEventListener('DOMContentLoaded', function() {
    // Only show popup on dashboard pages
    if (window.location.pathname.includes('dashboard')) {
        setTimeout(checkAndShowBestFieldOfficerPopup, 2000); // Show after 2 seconds
    }
});