<?php
// includes/header.php - NO SPACE BEFORE THIS LINE
session_start();

$currentDepth = substr_count($_SERVER['PHP_SELF'], '/');
$rootDepth = substr_count('/student_forum/index.php', '/');
$prefix = ($currentDepth > $rootDepth) ? '../' : '';

require_once $prefix . 'config/db.php';
require_once $prefix . 'functions/helpers.php';

if (!isset($_SESSION['csrf_token'])) {
    generateCsrfToken();
}

$userLocation = isset($_SESSION['user_location']) ? $_SESSION['user_location'] : null;
// NO OUTPUT BEFORE session_start() - HTML starts after PHP logic
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Discussion Forum</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="<?php echo $prefix; ?>css/style.css">
    <style>
        .location-btn-nav{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:#f0fdf4;border:2px solid #22c55e;border-radius:20px;cursor:pointer;font-size:13px;font-weight:600;color:#166534;transition:all .3s;text-decoration:none;font-family:'Poppins',sans-serif}.location-btn-nav:hover{background:#22c55e;color:white;transform:translateY(-2px);box-shadow:0 4px 12px rgba(34,197,94,.3)}.location-btn-nav .loc-icon{color:#22c55e;font-size:14px}.location-btn-nav:hover .loc-icon{color:white}.location-name{max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.location-modal{display:none;position:fixed;z-index:9999;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,.6);backdrop-filter:blur(4px)}.location-modal-content{background:#fff;margin:3% auto;padding:25px;border-radius:16px;width:90%;max-width:750px;position:relative;animation:modalSlideDown .3s ease;box-shadow:0 20px 60px rgba(0,0,0,.3)}@keyframes modalSlideDown{from{top:-150px;opacity:0}to{top:0;opacity:1}}.location-modal .close-modal{position:absolute;right:20px;top:15px;font-size:32px;font-weight:700;cursor:pointer;color:#999;transition:all .2s;width:35px;height:35px;display:flex;align-items:center;justify-content:center;border-radius:50%}.location-modal .close-modal:hover{color:#333;background:#f5f5f5}.location-modal h3{margin:0 0 20px;color:#1f2937;display:flex;align-items:center;gap:12px;font-size:22px}#locationMap{height:400px;width:100%;border-radius:12px;margin:15px 0;border:3px solid #e5e7eb;z-index:1}.location-input-group{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;align-items:center}.location-text-input{flex:1;min-width:250px;padding:12px 18px;border:2px solid #e5e7eb;border-radius:10px;font-size:14px;font-family:'Poppins',sans-serif;transition:all .3s}.location-text-input:focus{outline:none;border-color:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,.1)}.btn-save-location{padding:12px 24px;background:#22c55e;color:#fff;border:none;border-radius:10px;cursor:pointer;font-weight:600;font-size:14px;transition:all .3s;display:inline-flex;align-items:center;gap:8px;font-family:'Poppins',sans-serif}.btn-save-location:hover{background:#16a34a;transform:translateY(-2px);box-shadow:0 6px 20px rgba(34,197,94,.4)}.btn-cancel-location{padding:12px 24px;background:#6b7280;color:#fff;border:none;border-radius:10px;cursor:pointer;font-weight:600;font-size:14px;transition:all .3s;display:inline-flex;align-items:center;gap:8px;font-family:'Poppins',sans-serif}.btn-cancel-location:hover{background:#4b5563;transform:translateY(-2px)}.btn-current-loc{padding:12px 24px;background:#3b82f6;color:#fff;border:none;border-radius:10px;cursor:pointer;font-weight:600;font-size:14px;transition:all .3s;display:inline-flex;align-items:center;gap:8px;font-family:'Poppins',sans-serif}.btn-current-loc:hover{background:#2563eb;transform:translateY(-2px);box-shadow:0 6px 20px rgba(59,130,246,.4)}.btn-current-loc:disabled{background:#9ca3af;cursor:not-allowed;transform:none}.location-hint-text{font-size:13px;color:#6b7280;margin-top:12px;font-style:italic;display:flex;align-items:center;gap:6px}@media(max-width:768px){.nav-links{flex-wrap:wrap;justify-content:flex-end;gap:8px}.location-btn-nav{padding:6px 12px;font-size:12px}.location-name{max-width:70px}.location-modal-content{margin:5% auto;padding:20px 15px}#locationMap{height:300px}.location-input-group{flex-direction:column}.location-text-input,.btn-save-location,.btn-cancel-location,.btn-current-loc{width:100%;justify-content:center}}
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo $prefix; ?>index.php" class="nav-logo">
                <i class="fa-solid fa-graduation-cap"></i> Student Discussion Forum
            </a>
            <div class="nav-links">
                <button class="location-btn-nav" onclick="openLocationModal()" title="Set your location">
                    <i class="fa-solid fa-location-dot loc-icon"></i>
                    <span class="location-name" id="navLocationName"><?php echo $userLocation ? htmlspecialchars($userLocation['name']) : 'Location'; ?></span>
                </button>
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo $prefix; ?>ask.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ask Question</a>
                    <span>Welcome, <strong><?php echo sanitize($_SESSION['username']); ?></strong></span>
                    <a href="<?php echo $prefix; ?>auth/logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $prefix; ?>auth/login.php">Login</a>
                    <a href="<?php echo $prefix; ?>auth/register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div id="locationModal" class="location-modal">
        <div class="location-modal-content">
            <span class="close-modal" onclick="closeLocationModal()">&times;</span>
            <h3><i class="fa-solid fa-map-location-dot"></i> Select Your Location</h3>
            <div id="locationMap"></div>
            <div class="location-input-group">
                <input type="text" id="locationTextInput" class="location-text-input" placeholder="Enter location name..." value="<?php echo $userLocation ? htmlspecialchars($userLocation['name']) : ''; ?>">
                <button class="btn-save-location" onclick="saveUserLocation()"><i class="fa-solid fa-check"></i> Save</button>
                <button class="btn-cancel-location" onclick="closeLocationModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                <button class="btn-current-loc" id="currentLocBtn" onclick="getCurrentPosition()"><i class="fa-solid fa-crosshairs"></i> Current</button>
            </div>
            <p class="location-hint-text"><i class="fa-solid fa-lightbulb"></i> Tip: Click on map or drag marker</p>
        </div>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let mapInstance=null,mapMarker=null,selectedCoords={lat:22.3589303,lng:91.8100263};
        function openLocationModal(){document.getElementById('locationModal').style.display='block';document.body.style.overflow='hidden';setTimeout(()=>initializeMap(),150);}
        function closeLocationModal(){document.getElementById('locationModal').style.display='none';document.body.style.overflow='';}
        function initializeMap(){if(mapInstance)mapInstance.remove();const savedLat=<?php echo $userLocation?$userLocation['lat']:'22.3589303'; ?>,savedLng=<?php echo $userLocation?$userLocation['lng']:'91.8100263'; ?>;mapInstance=L.map('locationMap').setView([savedLat,savedLng],15);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(mapInstance);mapMarker=L.marker([savedLat,savedLng],{draggable:true}).addTo(mapInstance);mapMarker.on('dragend',function(){const p=mapMarker.getLatLng();reverseGeocode(p.lat,p.lng);});mapInstance.on('click',function(e){mapMarker.setLatLng(e.latlng);reverseGeocode(e.latlng.lat,e.latlng.lng);});setTimeout(()=>mapInstance.invalidateSize(),200);}
        async function reverseGeocode(lat,lng){selectedCoords={lat,lng};try{const r=await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=16`,{headers:{'User-Agent':'StudentForum/1.0'}}),d=await r.json();if(d&&d.address){let n=d.address.city||d.address.town||d.address.village||d.address.suburb||d.address.road||'Selected';document.getElementById('locationTextInput').value=n;}}catch(e){console.log('Geo error:',e);}}
        function saveUserLocation(){const name=document.getElementById('locationTextInput').value.trim();if(!name){alert('Please enter location name');return;}document.getElementById('navLocationName').textContent=name.length>20?name.substring(0,20)+'...':name;fetch('<?php echo $prefix; ?>api/save_location.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({name:name,lat:selectedCoords.lat,lng:selectedCoords.lng,csrf_token:'<?php echo $_SESSION["csrf_token"];?>'})}).then(r=>r.json()).then(d=>{if(d.success){closeLocationModal();showNotification('Location saved!','success');}else{alert('Error: '+(d.message||'Unknown'));}}).catch(e=>{console.error(e);localStorage.setItem('userLocation',JSON.stringify({name:name,lat:selectedCoords.lat,lng:selectedCoords.lng}));closeLocationModal();showNotification('Saved locally','success');});}
        function getCurrentPosition(){if(!navigator.geolocation){alert('Geolocation not supported');return;}const btn=document.getElementById('currentLocBtn'),orig=btn.innerHTML;btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> Loading...';btn.disabled=true;navigator.geolocation.getCurrentPosition(async(pos)=>{const{latitude,longitude}=pos.coords;if(mapInstance){mapInstance.setView([latitude,longitude],15);mapMarker.setLatLng([latitude,longitude]);await reverseGeocode(latitude,longitude);}btn.innerHTML=orig;btn.disabled=false;showNotification('Location detected!','success');},(err)=>{console.error(err);alert('Unable to get location. Select manually.');btn.innerHTML=orig;btn.disabled=false;},{enableHighAccuracy:true,timeout:10000});}
        function showNotification(msg,type='success'){const n=document.createElement('div');n.style.cssText=`position:fixed;top:20px;right:20px;background:${type==='success'?'#22c55e':'#ef4444'};color:#fff;padding:15px 25px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.2);z-index:10000;font-family:'Poppins',sans-serif;font-weight:500;animation:slideIn .3s ease`;n.textContent=msg;document.body.appendChild(n);setTimeout(()=>{n.style.animation='slideOut .3s ease';setTimeout(()=>n.remove(),300);},3000);}const st=document.createElement('style');st.textContent=`@keyframes slideIn{from{transform:translateX(400px);opacity:0}to{transform:translateX(0);opacity:1}}@keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(400px);opacity:0}}`;document.head.appendChild(st);window.onclick=function(e){if(e.target===document.getElementById('locationModal'))closeLocationModal();};document.addEventListener('DOMContentLoaded',function(){if(!<?php echo $userLocation?'true':'false'; ?>){const s=localStorage.getItem('userLocation');if(s){const l=JSON.parse(s);document.getElementById('navLocationName').textContent=l.name.length>20?l.name.substring(0,20)+'...':l.name;selectedCoords={lat:l.lat,lng:l.lng};}}});
    </script>
    <main class="container">