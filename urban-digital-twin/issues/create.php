<?php
require_once '../config/db.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    $latitude = floatval($_POST['latitude']);
    $longitude = floatval($_POST['longitude']);
    $user_id = $_SESSION['user_id'];
    
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/uploads/issues/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $file_extension;
        $destination = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $image_path = 'assets/uploads/issues/' . $filename;
        }
    }
    
    $query = "INSERT INTO issues (user_id, title, description, category, latitude, longitude, image_path, status) 
              VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "isssdds", $user_id, $title, $description, $category, $latitude, $longitude, $image_path);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = 'Issue reported successfully!';
        header('refresh:2;url=/urban-digital-twin/dashboard/citizen.php');
    } else {
        $error = 'Failed to report issue. Please try again.';
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="issue-form-container">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" id="issueForm">
        <div class="form-group">
            <label for="title">Issue Title *</label>
            <input type="text" class="form-control" id="title" name="title" required minlength="5">
        </div>
        
        <div class="form-group">
            <label for="category">Category *</label>
            <select class="form-control" id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="Roads">Roads & Transportation</option>
                <option value="Lighting">Street Lighting</option>
                <option value="Sanitation">Sanitation & Waste</option>
                <option value="Water">Water Supply</option>
                <option value="Electricity">Electricity</option>
                <option value="Other">Other</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea class="form-control" id="description" name="description" rows="5" required minlength="20"></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="latitude">Latitude *</label>
                <input type="text" class="form-control" id="latitude" name="latitude" required readonly>
            </div>
            
            <div class="form-group">
                <label for="longitude">Longitude *</label>
                <input type="text" class="form-control" id="longitude" name="longitude" required readonly>
            </div>
        </div>
        
        <div class="form-group">
            <button type="button" class="btn btn-primary" id="getLocationBtn">
                <i class="fas fa-location-dot"></i> Get Current Location
            </button>
        </div>
        
        <div id="map" style="height: 300px; margin-bottom: 20px;"></div>
        
        <div class="form-group">
            <label for="image">Upload Image (Optional)</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <div id="imagePreview"></div>
        </div>
        
        <button type="submit" class="btn btn-primary">Submit Issue</button>
    </form>
</div>

<script>
function initMap() {
    const map = L.map('map').setView([40.7128, -74.0060], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    
    let marker;
    map.on('click', function(e) {
        if (marker) {
            map.removeLayer(marker);
        }
        marker = L.marker(e.latlng).addTo(map);
        document.getElementById('latitude').value = e.latlng.lat;
        document.getElementById('longitude').value = e.latlng.lng;
    });
    
    window.getCurrentLocation = function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                map.setView([lat, lng], 15);
                if (marker) {
                    map.removeLayer(marker);
                }
                marker = L.marker([lat, lng]).addTo(map);
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                showAlert('Location captured!', 'success');
            });
        }
    };
    
    document.getElementById('getLocationBtn').onclick = window.getCurrentLocation;
}
</script>

<?php include '../includes/footer.php'; ?>