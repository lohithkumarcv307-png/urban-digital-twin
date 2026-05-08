<?php
require_once '../config/db.php';
requireLogin();
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-map-marked-alt"></i> Live City Issues Map</h4>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 70vh; width: 100%;"></div>
                </div>
                <div class="card-footer bg-light">
                    <div class="row">
                        <div class="col-md-3">
                            <span class="badge bg-warning">🟡 Pending</span> - Awaiting review
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-info">🔵 In Progress</span> - Being addressed
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-success">🟢 Resolved</span> - Completed
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-danger">🔴 Rejected</span> - Cannot be addressed
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    .card-header {
        border-bottom: none;
    }
    .badge {
        padding: 8px 12px;
        font-size: 12px;
    }
    .legend {
        background: white;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script>
    let map;
    let markers = [];

    // Initialize map
    function initMap() {
        // Default center (New York coordinates)
        const defaultLat = 40.7128;
        const defaultLng = -74.0060;
        
        map = L.map('map').setView([defaultLat, defaultLng], 13);
        
        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Load markers
        loadMarkers();
    }
    
    // Load markers from database
    function loadMarkers() {
        fetch('/urban-digital-twin/maps/get-markers.php')
            .then(response => response.json())
            .then(issues => {
                // Clear existing markers
                markers.forEach(marker => map.removeLayer(marker));
                markers = [];
                
                if (issues.length === 0) {
                    // Show message if no issues
                    L.popup()
                        .setLatLng([40.7128, -74.0060])
                        .setContent('<div class="text-center"><i class="fas fa-info-circle"></i><br>No issues reported yet.<br><a href="/urban-digital-twin/issues/create.php">Report your first issue!</a></div>')
                        .openOn(map);
                    return;
                }
                
                // Add markers for each issue
                issues.forEach(issue => {
                    const statusColors = {
                        'pending': '#ffc107',
                        'in-progress': '#0dcaf0',
                        'resolved': '#198754',
                        'rejected': '#dc3545'
                    };
                    
                    const statusIcons = {
                        'pending': '🟡',
                        'in-progress': '🔵',
                        'resolved': '🟢',
                        'rejected': '🔴'
                    };
                    
                    const markerColor = statusColors[issue.status] || '#6c757d';
                    
                    // Create custom icon
                    const customIcon = L.divIcon({
                        className: 'custom-marker',
                        html: `<div style="background-color: ${markerColor}; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">
                                <i class="fas fa-exclamation" style="color: white; font-size: 14px;"></i>
                              </div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });
                    
                    const marker = L.marker([parseFloat(issue.latitude), parseFloat(issue.longitude)], {
                        icon: customIcon
                    }).addTo(map);
                    
                    // Create popup content
                    const popupContent = `
                        <div style="min-width: 250px; max-width: 300px;">
                            <h5 style="margin: 0 0 10px 0; color: #333; border-bottom: 2px solid ${markerColor}; padding-bottom: 5px;">
                                ${escapeHtml(issue.title)}
                            </h5>
                            <p style="margin: 5px 0;">
                                <strong>Status:</strong> 
                                <span style="color: ${markerColor}; font-weight: bold;">
                                    ${statusIcons[issue.status]} ${issue.status.toUpperCase()}
                                </span>
                            </p>
                            <p style="margin: 5px 0;">
                                <strong>Category:</strong> ${escapeHtml(issue.category)}
                            </p>
                            <p style="margin: 5px 0;">
                                <strong>Reported by:</strong> ${escapeHtml(issue.citizen_name)}
                            </p>
                            <p style="margin: 10px 0;">
                                <strong>Description:</strong><br>
                                ${escapeHtml(issue.description.substring(0, 150))}${issue.description.length > 150 ? '...' : ''}
                            </p>
                            <p style="margin: 5px 0; font-size: 11px; color: #666;">
                                <i class="far fa-calendar-alt"></i> ${new Date(issue.created_at).toLocaleDateString()}
                            </p>
                            <hr style="margin: 10px 0;">
                            <a href="/urban-digital-twin/issues/view.php?id=${issue.id}" 
                               style="color: #2563eb; text-decoration: none; display: inline-block;">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    `;
                    
                    marker.bindPopup(popupContent);
                    markers.push(marker);
                });
                
                // Fit bounds to show all markers
                if (markers.length > 0) {
                    const group = L.featureGroup(markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }
            })
            .catch(error => {
                console.error('Error loading markers:', error);
                showError('Failed to load issues. Please refresh the page.');
            });
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger m-3';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
        document.querySelector('.card-body').prepend(errorDiv);
        setTimeout(() => errorDiv.remove(), 5000);
    }
    
    // Auto-refresh map every 30 seconds
    let refreshInterval;
    
    function startAutoRefresh() {
        refreshInterval = setInterval(() => {
            loadMarkers();
        }, 30000);
    }
    
    function stopAutoRefresh() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    }
    
    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initMap();
        startAutoRefresh();
    });
    
    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        stopAutoRefresh();
    });
</script>

<style>
    .custom-marker {
        background: transparent;
        border: none;
    }
    .leaflet-popup-content {
        margin: 15px;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 10px;
        box-shadow: 0 3px 14px rgba(0,0,0,0.2);
    }
</style>

<?php include '../includes/footer.php'; ?>