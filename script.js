// Global JavaScript for Field Officer's Progress System

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initializeSidebar();
    initializeProfileDropdown();
    initializeTime();
    initializeSessionUser();
    initializeLogin();
    initializeNotifications();
    initializeAdminNotifications();
    initializeCharts();
    initializeStarRating();
    initializeAnimations();
    initializeSupportChat();
});

// Sidebar functionality
function initializeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            
            // Update toggle icon
            const icon = this.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.replace('fa-bars', 'fa-arrow-right');
            } else {
                icon.classList.replace('fa-arrow-right', 'fa-bars');
            }
            
            // Save state
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });
    }

    if (mobileSidebarToggle) {
        mobileSidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    }

    // Restore sidebar state
    const savedState = localStorage.getItem('sidebarCollapsed');
    if (savedState === 'true') {
        sidebar.classList.add('collapsed');
        if (sidebarToggle) {
            sidebarToggle.querySelector('i').classList.replace('fa-bars', 'fa-arrow-right');
        }
    }

    // Close mobile sidebar on outside click
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !mobileSidebarToggle?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });

    // Handle sidebar active states
    const sidebarLinks = document.querySelectorAll('.sidebar-nav a');
    const currentPath = window.location.pathname;
    
    sidebarLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath.split('/').pop()) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// Profile dropdown functionality
function initializeProfileDropdown() {
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileToggle && profileDropdown) {
        profileToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown on outside click
        document.addEventListener('click', function() {
            profileDropdown.classList.remove('show');
        });

        // Prevent dropdown from closing when clicking inside
        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
}

// Real-time clock
function initializeTime() {
    const timeElement = document.getElementById('currentTime');
    
    if (timeElement) {
        function updateTime() {
            const now = new Date();
            const options = {
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            
            timeElement.textContent = now.toLocaleDateString('en-US', options);
        }
        
        updateTime();
        setInterval(updateTime, 1000);
    }
}

// Login functionality
function initializeLogin() {
    const loginForm = document.getElementById('loginForm');
    const verificationForm = document.getElementById('verificationForm');
    const backToLogin = document.getElementById('backToLogin');
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const roleSelect = document.getElementById('roleSelect');

    // Password visibility toggle
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }

    // Login form submission (frontend-only simulation)
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const role = roleSelect ? roleSelect.value : '';
            const rememberMe = document.getElementById('rememberMe').checked;

            if (!role) {
                showNotification('Please select your role.', 'error');
                return;
            }
            if (!username || !password) {
                showNotification('Please fill in all fields!', 'error');
                return;
            }

            // Try backend login first; if it fails (network/server), fallback to frontend-only demo
            fetch('auth_login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password, remember_me: rememberMe })
            }).then(r => r.json()).then(data => {
                if (data && data.success) {
                    // Store pending login info with user ID if available
                    const pending = { username, role, user_id: data.user_id, createdAt: Date.now() };
                    saveToLocalStorage('pendingLogin', pending);
                    loginForm.style.display = 'none';
                    verificationForm?.classList.remove('d-none');
                    showNotification(data.message || 'Verification code sent to your email!', 'success');
                } else {
                    showNotification(data.message || 'Login failed', 'error');
                }
            }).catch(() => {
                // Frontend fallback demo
                const verificationCode = String(Math.floor(10000 + Math.random() * 90000));
                saveToLocalStorage('pendingLogin', { username, role, generatedCode: verificationCode, createdAt: Date.now() });
                loginForm.style.display = 'none';
                verificationForm?.classList.remove('d-none');
                showNotification(`Verification code sent: ${verificationCode}`, 'success');
            });
        });
    }

    // Verification form submission (frontend-only simulation)
    if (verificationForm) {
        const verifyForm = verificationForm.querySelector('form');
        verifyForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const inputCode = (document.getElementById('verificationCode').value || '').trim();
            if (!inputCode || inputCode.length !== 5) {
                showNotification('Please enter a valid 5-digit code!', 'error');
                return;
            }

            const pending = getFromLocalStorage('pendingLogin');
            if (!pending) {
                showNotification('Session expired. Please login again.', 'error');
                return;
            }

            // Prefer backend verification
            fetch('auth_verify.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username: pending.username, code: inputCode })
            }).then(r => r.json()).then(data => {
                if (data && data.success) {
                    const sessionUser = { username: pending.username, role: pending.role, user_id: pending.user_id, loginAt: Date.now() };
                    saveToLocalStorage('sessionUser', sessionUser);
                    localStorage.removeItem('pendingLogin');
                    const redirect = data.redirect || (pending.role === 'admin' ? 'admin-dashboard.php' : pending.role === 'supervisor' ? 'supervisor-dashboard.php' : 'employee-dashboard.php');
                    showNotification('Verification successful! Redirecting...', 'success');
                    setTimeout(() => { window.location.href = redirect; }, 500);
                    return;
                }
                // Fallback to frontend-only check
                if (pending.generatedCode && pending.generatedCode === inputCode) {
                    const sessionUser = { username: pending.username, role: pending.role, user_id: pending.user_id, loginAt: Date.now() };
                    saveToLocalStorage('sessionUser', sessionUser);
                    localStorage.removeItem('pendingLogin');
                    let redirect = 'employee-dashboard.php';
                    if (pending.role === 'admin') redirect = 'admin-dashboard.php';
                    if (pending.role === 'supervisor') redirect = 'supervisor-dashboard.php';
                    showNotification('Verification successful! Redirecting...', 'success');
                    setTimeout(() => { window.location.href = redirect; }, 500);
                } else {
                    showNotification('Incorrect verification code.', 'error');
                }
            }).catch(() => {
                // Pure frontend fallback
                if (pending.generatedCode && pending.generatedCode === inputCode) {
                    const sessionUser = { username: pending.username, role: pending.role, loginAt: Date.now() };
                    saveToLocalStorage('sessionUser', sessionUser);
                    localStorage.removeItem('pendingLogin');
                    let redirect = 'employee-dashboard.php';
                    if (pending.role === 'admin') redirect = 'admin-dashboard.php';
                    if (pending.role === 'supervisor') redirect = 'supervisor-dashboard.php';
                    showNotification('Verification successful! Redirecting...', 'success');
                    setTimeout(() => { window.location.href = redirect; }, 500);
                } else {
                    showNotification('Incorrect verification code.', 'error');
                }
            });
        });
    }

    // Back to login
    if (backToLogin) {
        backToLogin.addEventListener('click', function() {
            loginForm.style.display = 'block';
            verificationForm.classList.add('d-none');
        });
    }
}

// Notification system
function initializeNotifications() {
    const notificationBtn = document.querySelector('.nav-notification');
    
    if (notificationBtn) {
        notificationBtn.addEventListener('click', function() {
            // Admin dropdown toggled via initializeAdminNotifications
            const sessionUser = getFromLocalStorage('sessionUser');
            if (!sessionUser || sessionUser.role !== 'admin') {
                showNotification('No new notifications', 'info');
            }
        });
    }

    // Support button functionality
    // This is handled by initializeSupportChat() function below
    // const supportBtn = document.querySelector('.support-btn');
    // if (supportBtn) {
    //     supportBtn.addEventListener('click', function() {
    //         showNotification('Support chat will open here', 'info');
    //     });
    // }
}

// Admin notifications (polling inbox and dropdown list)
function initializeAdminNotifications() {
    const sessionUser = getFromLocalStorage('sessionUser');
    if (!sessionUser || sessionUser.role !== 'admin') return;

    const bellBtn = document.querySelector('.nav-notification');
    const badge = document.querySelector('.notification-badge');
    if (!bellBtn || !badge) return;

    let dropdown = document.getElementById('adminNotificationsDropdown');
    if (!dropdown) {
        dropdown = document.createElement('div');
        dropdown.id = 'adminNotificationsDropdown';
        dropdown.style.position = 'absolute';
        dropdown.style.top = '60px';
        dropdown.style.right = '20px';
        dropdown.style.minWidth = '320px';
        dropdown.style.zIndex = '10000';
        dropdown.className = 'card shadow d-none';
        dropdown.innerHTML = '<div class="card-body p-2"><div class="text-muted small px-2">Loading...</div></div>';
        document.body.appendChild(dropdown);
    }

    let lastUnread = null;
    async function refreshInbox() {
        try {
            const sessionUser = getFromLocalStorage('sessionUser');
            if (!sessionUser || !sessionUser.user_id) return;
            
            const res = await fetch(`support_api.php?action=admin_inbox&user_id=${sessionUser.user_id}`);
            const data = await res.json();
            if (!data.success) return;
            const threads = Array.isArray(data.threads) ? data.threads : [];
            const totalUnread = threads.reduce((sum, t) => sum + (t.unread || 0), 0);
            badge.textContent = String(totalUnread);
            if (lastUnread !== null && totalUnread > lastUnread) {
                const diff = totalUnread - lastUnread;
                showNotification(`${diff} new support message${diff>1?'s':''}`, 'info');
            }
            lastUnread = totalUnread;

            const list = threads.length ? threads.map(t => `
                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start" data-user="${t.username}">
                    <div class="ms-2 me-auto">
                        <div class="fw-semibold">${escapeHtml(t.username)}</div>
                        <div class="small text-muted text-truncate" style="max-width:220px;">${escapeHtml(t.last_message || '')}</div>
                    </div>
                    ${t.unread ? `<span class="badge bg-danger rounded-pill">${t.unread}</span>` : ''}
                </a>
            `).join('') : '<div class="text-muted small px-2">No new messages</div>';

            dropdown.innerHTML = `<div class="card-header py-2 px-3"><strong>Support Inbox</strong></div>
                <div class="list-group list-group-flush">${list}</div>`;

            dropdown.querySelectorAll('[data-user]').forEach(el => {
                el.addEventListener('click', async (e) => {
                    e.preventDefault();
                    const user = el.getAttribute('data-user');
                    await markThreadRead(user);
                    openChatWithUser(user);
                    dropdown.classList.add('d-none');
                });
            });
        } catch (e) {
            // ignore
        }
    }

    async function markThreadRead(withUsername) {
        try {
            await fetch('support_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'mark_read', with_username: withUsername })
            });
        } catch (e) {}
    }

    function toggleDropdown() {
        if (dropdown.classList.contains('d-none')) {
            // position near bell
            const rect = bellBtn.getBoundingClientRect();
            dropdown.style.top = (rect.bottom + window.scrollY + 8) + 'px';
            dropdown.style.left = (rect.right - 320 + window.scrollX) + 'px';
            refreshInbox();
            dropdown.classList.remove('d-none');
        } else {
            dropdown.classList.add('d-none');
        }
    }

    bellBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleDropdown();
    });
    document.addEventListener('click', () => dropdown.classList.add('d-none'));

    refreshInbox();
    setInterval(refreshInbox, 5000);
}

// Show notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Chart initialization (placeholder)
function initializeCharts() {
    const chartContainers = document.querySelectorAll('.chart-container');
    
    chartContainers.forEach(container => {
        // Add chart animation
        container.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        container.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Animate progress bars
    const progressBars = document.querySelectorAll('.progress-bar');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target;
                const width = progressBar.style.width;
                progressBar.style.width = '0%';
                
                setTimeout(() => {
                    progressBar.style.width = width;
                }, 500);
            }
        });
    });

    progressBars.forEach(bar => observer.observe(bar));
}

// Star rating functionality
function initializeStarRating() {
    const starRatings = document.querySelectorAll('.star-rating');
    
    starRatings.forEach(rating => {
        const stars = rating.querySelectorAll('.star');
        
        stars.forEach((star, index) => {
            star.addEventListener('click', function() {
                // Remove active class from all stars
                stars.forEach(s => s.classList.remove('active'));
                
                // Add active class to clicked star and all previous stars
                for (let i = 0; i <= index; i++) {
                    stars[i].classList.add('active');
                }
                
                // Store rating value
                rating.setAttribute('data-rating', index + 1);
                showNotification(`Rating: ${index + 1}/10 stars`, 'success');
            });
            
            star.addEventListener('mouseover', function() {
                // Highlight stars on hover
                for (let i = 0; i <= index; i++) {
                    stars[i].style.color = '#ffc107';
                }
                for (let i = index + 1; i < stars.length; i++) {
                    stars[i].style.color = '#ddd';
                }
            });
        });
        
        rating.addEventListener('mouseleave', function() {
            // Reset to saved rating
            const savedRating = parseInt(this.getAttribute('data-rating') || '0');
            stars.forEach((star, index) => {
                if (index < savedRating) {
                    star.style.color = '#ffc107';
                    star.classList.add('active');
                } else {
                    star.style.color = '#ddd';
                    star.classList.remove('active');
                }
            });
        });
    });
}

// Animation functionality
function initializeAnimations() {
    // Intersection Observer for animations
    const animatedElements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    }, { threshold: 0.1 });

    animatedElements.forEach(element => {
        element.style.animationPlayState = 'paused';
        observer.observe(element);
    });

    // Card hover effects
    const cards = document.querySelectorAll('.dashboard-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Button click effects
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.left = e.offsetX + 'px';
            ripple.style.top = e.offsetY + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
}

// Calendar functionality
function initializeCalendar() {
    const calendarDays = document.querySelectorAll('.calendar-day');
    
    calendarDays.forEach(day => {
        if (!day.classList.contains('other-month')) {
            day.addEventListener('click', function() {
                // Remove active class from other days
                calendarDays.forEach(d => d.classList.remove('selected'));
                
                // Add active class to clicked day
                this.classList.add('selected');
                
                showNotification(`Selected date: ${this.textContent}`, 'info');
            });
        }
    });
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    return isValid;
}

// File upload functionality
function initializeFileUpload() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const files = this.files;
            const fileNames = Array.from(files).map(file => file.name).join(', ');
            
            if (files.length > 0) {
                showNotification(`Selected files: ${fileNames}`, 'success');
            }
        });
    });
}

// Table functionality
function initializeDataTables() {
    const tables = document.querySelectorAll('.table');
    
    tables.forEach(table => {
        // Add sorting functionality to headers
        const headers = table.querySelectorAll('th');
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', function() {
                showNotification('Sorting functionality would be implemented here', 'info');
            });
        });

        // Add row hover effects
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'rgba(0, 123, 255, 0.05)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    });
}

// Search functionality
function initializeSearch() {
    const searchInputs = document.querySelectorAll('input[type="search"], .search-input');
    
    searchInputs.forEach(input => {
        input.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            // Implement search logic here
            console.log('Searching for:', query);
        });
    });
}

// Modal functionality
function initializeModals() {
    const modalTriggers = document.querySelectorAll('[data-bs-toggle="modal"]');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            const targetModal = document.querySelector(this.getAttribute('data-bs-target'));
            if (targetModal) {
                // Custom modal logic can be added here
            }
        });
    });
}

// Responsive handling
function initializeResponsive() {
    function handleResize() {
        const sidebar = document.getElementById('sidebar');
        
        if (window.innerWidth <= 768) {
            sidebar?.classList.remove('show');
        }
    }

    window.addEventListener('resize', handleResize);
    handleResize(); // Initial call
}

// Local storage utilities
function saveToLocalStorage(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
}

function getFromLocalStorage(key) {
    const item = localStorage.getItem(key);
    return item ? JSON.parse(item) : null;
}

// Session user injection into UI (greetings, profile info)
function initializeSessionUser() {
    const sessionUser = getFromLocalStorage('sessionUser');
    if (!sessionUser) return;

    // Replace user name/role in top bar
    const nameEls = document.querySelectorAll('.user-name');
    const roleEls = document.querySelectorAll('.user-role');
    nameEls.forEach(el => { el.textContent = sessionUser.username; });
    roleEls.forEach(el => {
        const roleMap = { admin: 'System Administrator', supervisor: 'Supervisor', employee: 'Field Officer' };
        el.textContent = roleMap[sessionUser.role] || sessionUser.role;
    });

    // Update welcome headers if present
    const welcome = document.querySelector('.welcome-section');
    if (welcome) {
        const h1 = welcome.querySelector('h1');
        const h2 = welcome.querySelector('h2');
        const roleLabel = { admin: 'System Administrator', supervisor: 'Supervisor', employee: 'Field Officer' }[sessionUser.role] || '';
        if (h1) h1.textContent = `Hello ${sessionUser.username}`;
        if (h2) h2.textContent = `Welcome to ${roleLabel} Dashboard`;
    }

    // Hide support button for admin role
    const supportBtn = document.querySelector('.support-btn');
    if (supportBtn) {
        if (sessionUser.role === 'admin') {
            supportBtn.style.display = 'none';
        } else {
            supportBtn.style.display = 'inline-flex';
        }
    }
}

// Support chat modal and handlers
function initializeSupportChat() {
    const supportBtn = document.querySelector('.support-btn');
    if (!supportBtn) return;

    // Build side chat panel once
    if (!document.getElementById('supportChatPanel')) {
        const panel = document.createElement('div');
        panel.id = 'supportChatPanel';
        panel.className = 'support-chat-panel';
        panel.innerHTML = `
        <div class="support-chat-container">
            <div class="support-chat-header">
                <h5><i class="fas fa-headset me-2"></i>Chat with System Administrator</h5>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="backSupportChat">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </button>
                <button type="button" class="btn-close" id="closeSupportChat"></button>
            </div>
            <div class="support-chat-body">
                <div id="supportChatWith" class="small text-muted mb-2 d-none"></div>
                <div id="supportChatMessages" class="chat-messages p-2 border rounded"></div>
                <div class="mt-3">
                    <textarea id="supportChatInput" class="form-control" rows="3" placeholder="Type your message to the System Administrator..."></textarea>
                </div>
            </div>
            <div class="support-chat-footer">
                <button type="button" id="supportChatSend" class="btn btn-primary w-100"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
            </div>
        </div>`;
        document.body.appendChild(panel);
        
        // Add close button event
        document.getElementById('closeSupportChat').addEventListener('click', closeChat);
        
        // Add back button event
        document.getElementById('backSupportChat').addEventListener('click', closeChat);
    }

    const panelEl = document.getElementById('supportChatPanel');

    function openChat() {
        const sessionUser = getFromLocalStorage('sessionUser');
        // Show the side panel
        panelEl.style.display = 'block';
        loadSupportMessages();
    }
    
    function closeChat() {
        panelEl.style.display = 'none';
    }

    // Open chat specifying a target user (admin context)
    window.openChatWithUser = function(username) {
        const sessionUser = getFromLocalStorage('sessionUser');
        if (!sessionUser || sessionUser.role !== 'admin') return;
        const withEl = document.getElementById('supportChatWith');
        withEl.classList.remove('d-none');
        withEl.textContent = `Chat with: ${username}`;
        panelEl.dataset.chatWith = username;
        panelEl.style.display = 'block';
        loadSupportMessages();
    }

    function getCurrentIdentity() {
        // First try to get from localStorage (demo mode)
        const su = getFromLocalStorage('sessionUser');
        if (su && su.username && su.role) return su;
        
        // Try to get from a global variable that PHP might set (higher priority)
        if (typeof window.currentUser !== 'undefined' && window.currentUser) {
            return window.currentUser;
        }
        
        // Then try to get from DOM elements (real session)
        const roleEl = document.querySelector('.user-role');
        // Try to get username from a hidden input or data attribute
        let username = '';
        const usernameEl = document.querySelector('[data-username]');
        if (usernameEl) {
            username = usernameEl.getAttribute('data-username');
        } else {
            // Fallback - try to get from a hidden username field
            const hiddenUsernameEl = document.querySelector('#hiddenUsername');
            if (hiddenUsernameEl) {
                username = hiddenUsernameEl.value;
            }
        }
        const roleText = (roleEl ? (roleEl.textContent || '').toLowerCase().trim() : '');
        let role = 'employee';
        if (roleText.includes('admin')) role = 'admin';
        else if (roleText.includes('supervisor')) role = 'supervisor';
        
        // Try to get from a global variable that PHP might set (higher priority)
        if (typeof window.currentUser !== 'undefined' && window.currentUser) {
            return window.currentUser;
        }
        
        return username ? { username, role, loginAt: Date.now() } : null;
    }

    async function loadSupportMessages() {
        const sessionUser = getCurrentIdentity();
        const box = document.getElementById('supportChatMessages');
        if (!box || !sessionUser) return;
        box.innerHTML = '<div class="text-center text-muted py-3">Loading messages...</div>';
        try {
            let listUrl = '';
            if (sessionUser.role === 'admin') {
                const withUser = panelEl.dataset.chatWith;
                if (!withUser) {
                    box.innerHTML = '<div class="text-muted">Select a user from notifications to open chat.</div>';
                    return;
                }
                listUrl = `support_api.php?action=list&username=${encodeURIComponent(withUser)}`;
            } else {
                listUrl = `support_api.php?action=list&username=${encodeURIComponent(sessionUser.username)}`;
            }
            const res = await fetch(listUrl);
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Failed to load');
            renderSupportMessages(box, data.messages || [], sessionUser.username);
            // Mark as read if admin viewing this thread
            if (sessionUser.role === 'admin' && panelEl.dataset.chatWith) {
                try {
                    await fetch('support_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'mark_read', with_username: panelEl.dataset.chatWith }) });
                } catch (e) {}
            }
        } catch (e) {
            box.innerHTML = '<div class="text-danger">Failed to load messages.</div>';
        }
    }

    function renderSupportMessages(container, messages, currentUser) {
        container.innerHTML = '';
        if (!messages.length) {
            container.innerHTML = '<div class="text-muted">No messages yet. Start the conversation with the System Administrator.</div>';
            return;
        }
        messages.forEach(m => {
            const mine = (m.from_username === currentUser);
            const timeFormatted = formatDateTime(m.created_at);
            const row = document.createElement('div');
            row.className = 'd-flex mb-2';
            row.innerHTML = `
                <div class="flex-fill ${mine ? 'text-end' : 'text-start'}">
                    <div class="d-inline-block p-2 rounded ${mine ? 'bg-primary text-white' : 'bg-light'}">
                        <div class="small">${escapeHtml(m.message)}</div>
                        <div class="small text-muted mt-1" style="font-size: 0.75rem;">${timeFormatted}</div>
                    </div>
                </div>`;
            container.appendChild(row);
        });
        container.scrollTop = container.scrollHeight;
    }

    async function sendSupportMessage() {
        const sessionUser = getCurrentIdentity();
        const input = document.getElementById('supportChatInput');
        if (!sessionUser || !input) return;
        const message = input.value.trim();
        if (!message) return;
        try {
            let payload = null;
            if (sessionUser.role === 'admin') {
                const toUser = panelEl.dataset.chatWith;
                if (!toUser) { showNotification('Select a user from notifications first.', 'info'); return; }
                payload = { action: 'send_admin', to_username: toUser, message };
            } else {
                payload = { action: 'send', from_username: sessionUser.username, message };
            }
            const res = await fetch('support_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
            let data = null;
            const text = await res.text();
            try { data = JSON.parse(text); } catch (_) { data = { success: false, message: text || 'Unexpected response' }; }
            if (res.ok && data.success) {
                input.value = '';
                loadSupportMessages();
            } else {
                showNotification((data && data.message) ? data.message : 'Failed to send message', 'error');
            }
        } catch (e) {
            showNotification('Network error sending message', 'error');
        }
    }

    // Attach events
    supportBtn.addEventListener('click', openChat);
    document.getElementById('supportChatSend').addEventListener('click', sendSupportMessage);
}

function escapeHtml(s) {
    return String(s).replace(/[&<>"]+/g, function(c){
        return ({'&':'&amp;','<':'&lt;','>':'&gt;','\"':'&quot;'}[c]) || c;
    });
}

// Format date and time for display
function formatDateTime(dateString) {
    if (!dateString) return '';
    
    // Handle MySQL datetime format (YYYY-MM-DD HH:MM:SS)
    const [datePart, timePart] = dateString.split(' ');
    if (!datePart || !timePart) {
        // If not in MySQL format, try as ISO string
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        return formatTimeForDisplay(date);
    }
    
    const [year, month, day] = datePart.split('-');
    const [hours, minutes, seconds] = timePart.split(':');
    
    // Create date object using local time (not UTC)
    const date = new Date();
    date.setFullYear(parseInt(year), parseInt(month) - 1, parseInt(day));
    date.setHours(parseInt(hours), parseInt(minutes), parseInt(seconds || 0), 0);
    
    if (isNaN(date.getTime())) {
        return dateString; // Return original if parsing fails
    }
    
    return formatTimeForDisplay(date);
}

// Helper function to format time for display
function formatTimeForDisplay(date) {
    const now = new Date();
    const isToday = date.toDateString() === now.toDateString();
    
    if (isToday) {
        // Show time only for today: HH:MM AM/PM (same format as app time)
        return date.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
    } else {
        // Show date and time for older messages: MM/DD HH:MM AM/PM
        return date.toLocaleString('en-US', { 
            month: 'numeric', 
            day: 'numeric',
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
    }
}

// Theme switching (if needed)
function initializeTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.body.setAttribute('data-theme', savedTheme);
}

// Initialize all functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeCalendar();
    initializeFileUpload();
    initializeDataTables();
    initializeSearch();
    initializeModals();
    initializeResponsive();
    initializeTheme();
    // initializeSupportChat(); // Already initialized in the main DOMContentLoaded handler
});

// Error handling
window.addEventListener('error', function(e) {
    console.error('JavaScript error:', e.error);
    showNotification('An error occurred. Please try again.', 'error');
});

// Function to handle need changes button clicks
function initializeNeedChangesButtons() {
    // Add event listener for need changes buttons
    document.querySelectorAll('.need-changes-btn').forEach(button => {
        // Don't add event listener if one already exists (to avoid duplicates)
        if (!button.hasAttribute('data-initialized')) {
            button.addEventListener('click', function() {
                const message = this.getAttribute('data-message');
                
                // Check if modal exists
                const modal = document.getElementById('needChangesModal');
                if (modal) {
                    document.getElementById('changesMessage').textContent = message;
                    const bootstrapModal = new bootstrap.Modal(modal);
                    bootstrapModal.show();
                } else {
                    // Fallback to alert if modal doesn't exist
                    alert('Changes Requested:\n\n' + message);
                }
            });
            
            button.setAttribute('data-initialized', 'true');
        }
    });
}

// Export functions for use in other scripts
window.EmployeeSystem = {
    showNotification,
    validateForm,
    saveToLocalStorage,
    getFromLocalStorage,
    initializeNeedChangesButtons
};