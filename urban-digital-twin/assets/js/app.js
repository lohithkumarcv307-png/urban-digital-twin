// Initialize map if element exists
let map;

function initMap(latitude = 40.7128, longitude = -74.0060) {
    const mapElement = document.getElementById('map');
    if (!mapElement) return;
    
    map = L.map('map').setView([latitude, longitude], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    loadMarkers();
}

function loadMarkers() {
    fetch('/urban-digital-twin/maps/get-markers.php')
        .then(response => response.json())
        .then(issues => {
            issues.forEach(issue => {
                const marker = L.marker([issue.latitude, issue.longitude]).addTo(map);
                
                const statusColor = {
                    'pending': '#ff9800',
                    'in-progress': '#2196f3',
                    'resolved': '#4caf50',
                    'rejected': '#f44336'
                };
                
                marker.bindPopup(`
                    <div style="min-width: 200px;">
                        <h4 style="margin: 0 0 10px 0;">${escapeHtml(issue.title)}</h4>
                        <p style="margin: 5px 0;"><strong>Status:</strong> 
                            <span style="color: ${statusColor[issue.status]}">${issue.status}</span>
                        </p>
                        <p style="margin: 5px 0;"><strong>Category:</strong> ${issue.category}</p>
                        <p style="margin: 10px 0;">${escapeHtml(issue.description.substring(0, 100))}...</p>
                        <a href="/urban-digital-twin/issues/view.php?id=${issue.id}" 
                           style="color: #4361ee; text-decoration: none;">View Details →</a>
                    </div>
                `);
            });
        })
        .catch(error => console.error('Error loading markers:', error));
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Get current location for issue reporting
function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;
            
            // Show preview map
            if (map) {
                map.setView([position.coords.latitude, position.coords.longitude], 15);
                L.marker([position.coords.latitude, position.coords.longitude]).addTo(map);
            }
            
            showAlert('Location captured successfully!', 'success');
        }, error => {
            showAlert('Error getting location. Please enter coordinates manually.', 'danger');
        });
    } else {
        showAlert('Geolocation is not supported by this browser.', 'danger');
    }
}

// Show alert messages
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = message;
    
    const container = document.querySelector('.main-content') || document.querySelector('.auth-container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        setTimeout(() => alertDiv.remove(), 5000);
    }
}

// Update issue status via AJAX
function updateIssueStatus(issueId, newStatus) {
    fetch('/urban-digital-twin/issues/update-status-ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ id: issueId, status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Status updated successfully!', 'success');
            location.reload();
        } else {
            showAlert('Error updating status', 'danger');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Confirm delete action
function confirmDelete(issueId) {
    if (confirm('Are you sure you want to delete this issue? This action cannot be undone.')) {
        window.location.href = `/urban-digital-twin/issues/delete.php?id=${issueId}`;
    }
}

// Form validation
function validateIssueForm() {
    const title = document.getElementById('title')?.value;
    const description = document.getElementById('description')?.value;
    const latitude = document.getElementById('latitude')?.value;
    const longitude = document.getElementById('longitude')?.value;
    
    if (!title || title.length < 5) {
        showAlert('Title must be at least 5 characters long', 'danger');
        return false;
    }
    
    if (!description || description.length < 20) {
        showAlert('Description must be at least 20 characters long', 'danger');
        return false;
    }
    
    if (!latitude || !longitude) {
        showAlert('Please provide location coordinates', 'danger');
        return false;
    }
    
    return true;
}

// Load analytics charts
function loadAnalytics() {
    const ctx = document.getElementById('issuesChart')?.getContext('2d');
    if (!ctx) return;
    
    fetch('/urban-digital-twin/analytics/get-data.php')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Pending', 'In Progress', 'Resolved', 'Rejected'],
                    datasets: [{
                        label: 'Number of Issues',
                        data: [data.pending, data.inProgress, data.resolved, data.rejected],
                        backgroundColor: [
                            '#ff9800',
                            '#2196f3',
                            '#4caf50',
                            '#f44336'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Error loading analytics:', error));
}

// Image preview before upload
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" style="max-width: 200px; margin-top: 10px;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initMap();
    loadAnalytics();
    
    // Add location button handler
    const getLocationBtn = document.getElementById('getLocationBtn');
    if (getLocationBtn) {
        getLocationBtn.addEventListener('click', getCurrentLocation);
    }
    
    // Add image preview handler
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            previewImage(this);
        });
    }
    
    // Add form validation
    const issueForm = document.getElementById('issueForm');
    if (issueForm) {
        issueForm.addEventListener('submit', function(e) {
            if (!validateIssueForm()) {
                e.preventDefault();
            }
        });
    }
    
    // Add mobile sidebar toggle
    const menuToggle = document.createElement('button');
    menuToggle.innerHTML = '☰';
    menuToggle.className = 'mobile-menu-toggle';
    menuToggle.style.cssText = `
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1001;
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
        display: none;
    `;
    
    if (window.innerWidth <= 768) {
        menuToggle.style.display = 'block';
        document.body.appendChild(menuToggle);
        
        menuToggle.addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar.style.left === '0px') {
                sidebar.style.left = '-280px';
            } else {
                sidebar.style.left = '0px';
            }
        });
    }
});