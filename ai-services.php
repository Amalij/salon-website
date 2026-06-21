<?php include 'includes/header.php'; ?>

<!-- 🔗 MediaPipe & Camera Utility CDN Links -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js" crossorigin="anonymous"></script>

<style>
    /* Global Flex Container with Smart Wrap for Responsiveness */
    .ai-container { 
        display: flex; 
        flex-direction: row;
        gap: 20px; 
        max-width: 1300px; 
        margin: 20px auto; 
        padding: 0 15px; 
        font-family: 'Poppins', sans-serif; 
        align-items: flex-start;
    }
    
    /* 1/3 Width for Chat on Desktop, Full Width on Mobile */
    .chat-card { 
        flex: 1;
        min-width: 340px;
        background: #fff; 
        border-radius: 12px; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        overflow: hidden; 
        display: flex; 
        flex-direction: column; 
    }
    
    /* 2/3 Width for Camera and Diagnostics on Desktop */
    .tryon-card { 
        flex: 2;
        background: #fff; 
        border-radius: 12px; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        overflow: hidden; 
        display: flex; 
        flex-direction: column; 
    }
    
    .card-header { background: #e04b79; color: white; padding: 12px 20px; font-weight: 600; font-size: 1rem; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    
    /* Optimized Chat Height to keep layout clean */
    .chat-body { padding: 15px; height: 380px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; background: #fafafa; }
    .chat-footer { padding: 12px; display: flex; gap: 10px; background: #fff; border-top: 1px solid #eee; }
    .chat-footer input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 0.9rem; }
    .chat-footer button { background: #e04b79; color: white; border: none; padding: 0 15px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
    .chat-footer button:hover { background: #c23b63; }
    .pdf-btn { background: #27ae60; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; cursor: pointer; display: none; align-items: center; gap: 5px; font-weight: 500; }

    /* Live Camera Compact Layout - Height reduced from 480px to 360px */
    .tryon-content { padding: 20px; display: flex; flex-direction: column; gap: 15px; }
    .camera-viewport { 
        position: relative; 
        width: 100%; 
        max-width: 540px; 
        height: 360px; /* Reduced for less scrolling */
        margin: 0 auto; 
        background: #000; 
        border-radius: 12px; 
        overflow: hidden; 
        border: 4px solid #e04b79; 
    }
    #webcam-video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); display: none; }
    
    /* Controls */
    .controls-row { display: flex; justify-content: center; align-items: center; gap: 15px; margin-top: 5px; flex-wrap: wrap; }
    .btn-action { background: #e04b79; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; font-size: 0.9rem; }
    .btn-action:hover { background: #c23b63; }

    /* Diagnosis Report Cards */
    .analysis-results { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 5px; }
    .report-box { background: #fdf6f8; border-left: 4px solid #e04b79; padding: 12px; border-radius: 6px; }
    .report-box h5 { margin: 0 0 6px 0; color: #c23b63; font-size: 0.95rem; }
    .report-box p { margin: 0; font-size: 0.85rem; color: #444; line-height: 1.4; }
    
    /* Suitability Guidelines Layout */
    .style-cat-title { font-size: 1rem; color: #c23b63; margin: 15px 0 8px 0; border-left: 4px solid #e04b79; padding-left: 10px; font-weight: 600; }
    .styles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px; }
    .style-item { background: #fff; border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-align: center; padding-bottom: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
    .style-item h4 { font-size: 0.9rem; margin: 6px 5px 2px 5px; color: #333; }
    .style-item p { font-size: 0.75rem; color: #777; padding: 0 8px; margin: 0; }

    /* 📱 100% RESPONSIVE MOBILE MEDIA QUERIES */
    @media (max-width: 991px) {
        .ai-container { 
            flex-direction: column; /* Stack chat on top, camera on bottom */
        }
        .chat-card, .tryon-card { 
            width: 100%; /* Take full horizontal width */
            min-width: 100%;
        }
        .camera-viewport {
            height: 300px; /* Make camera viewport perfectly compact for mobile screens */
            max-width: 100%;
        }
    }

    @media (max-width: 576px) {
        .analysis-results { 
            grid-template-columns: 1fr; /* Stack face shape report and skin report vertically on small phones */
        }
        .camera-viewport {
            height: 240px; /* Ideal aspect ratio for portrait viewports */
        }
    }
</style>

<section class="hero" style="height: 25vh; min-height: 180px; background: linear-gradient(135deg, #e04b79 0%, #7c1b37 100%); color: white; display: flex; align-items: center; text-align: center;">
    <div class="container" style="width: 100%;">
        <h2>AI Smart Face Scanner & Live Consultation Mirror</h2>
        <p>Analyze your face shape and discover personalized skin diagnostics in real-time!</p>
    </div>
</section>

<div class="ai-container">
    <!-- LEFT: Chatbot Interface -->
    <div class="chat-card">
        <div class="card-header">
            <span><i class="fas fa-robot"></i> GlamourBeauty AI Expert</span>
            <button id="download-pdf-btn" class="pdf-btn" onclick="triggerPDFDownload()">
                <i class="fas fa-file-pdf"></i> Save Routine
            </button>
        </div>
        <div class="chat-body" id="chat-body">
            <div style="background: #ffffff; padding: 12px 16px; border-radius: 0 12px 12px 12px; max-width: 85%; font-size: 0.9rem; border-left: 3px solid #e04b79; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                Welcome to Glamour Beauty Salon! Ask me any skincare or haircare questions. Type "Give me a routine" to start a custom consultation! 🌟
            </div>
        </div>
        <div class="chat-footer">
            <input type="text" id="user-msg" placeholder="Ask anything, or ask for a 7-day routine..." onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <!-- RIGHT: Live Camera & Scanner Summary -->
    <div class="tryon-card">
        <div class="card-header">
            <span><i class="fas fa-camera"></i> Live AI Smart Mirror</span>
        </div>
        <div class="tryon-content">
            <div class="camera-viewport">
                <video id="webcam-video" autoplay playsinline></video>
            </div>

            <div class="controls-row">
                <button class="btn-action" onclick="startSmartMirror()"><i class="fas fa-power-off"></i> Start AI Camera</button>
                <button class="btn-action" style="background:#2c3e50;" onclick="captureAnalysis()"><i class="fas fa-magic"></i> Scan Face & Skin</button>
            </div>

            <!-- Dynamic Scan Report Panels -->
            <div class="analysis-results">
                <div class="report-box">
                    <h5><i class="fas fa-smile"></i> Face Shape Analysis</h5>
                    <p id="face-shape-result">Camera offline. Click "Start AI Camera" to analyze structural metrics.</p>
                </div>
                <div class="report-box">
                    <h5><i class="fas fa-spa"></i> Skin Diagnostic & Treatments</h5>
                    <p id="skin-condition-result">Awaiting active real-time pixels scanning.</p>
                </div>
            </div>

            <!-- Static Smart Haircuts Guidelines -->
            <div class="style-cat-title">Structural Haircut Suitability Cheat-Sheet</div>
            <div class="styles-grid">
                <div class="style-item"><h4>Round Face</h4><p><b>Women:</b> Pixie Cut, Layered Bob<br><b>Men:</b> Undercut, Pompadour</p></div>
                <div class="style-item"><h4>Oval Face</h4><p><b>Women:</b> Classic Bob, Shag Cut<br><b>Men:</b> Side Part, Crew Cut</p></div>
                <div class="style-item"><h4>Square Face</h4><p><b>Women:</b> Curtain Bangs, Textured Bob<br><b>Men:</b> Buzz Cut, Textured Crop</p></div>
                <div class="style-item"><h4>Heart Face</h4><p><b>Women:</b> Chin-length Bob, Side Bangs<br><b>Men:</b> Messy Fringe, Long Layers</p></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
let localStream = null;
let isModelsLoaded = false;

async function loadAIModels() {
    try {
        if(document.getElementById('face-shape-result')) {
            document.getElementById('face-shape-result').innerText = "Connecting to Local AI Core... Please wait...";
        }
        const modelUrl = 'models/'; 
        await faceapi.loadTinyFaceDetectorModel(modelUrl);
        await faceapi.loadFaceLandmarkModel(modelUrl);
        await faceapi.loadFaceRecognitionModel(modelUrl);
        await faceapi.loadAgeGenderModel(modelUrl);
        
        isModelsLoaded = true;
        if(document.getElementById('face-shape-result')) {
            document.getElementById('face-shape-result').innerText = "AI Intelligence Loaded 100%. Camera ready to scan.";
        }
    } catch (error) {
        console.error(error);
    }
}
loadAIModels();

function startSmartMirror() {
    const video = document.getElementById('webcam-video');
    const camBtn = document.querySelector(".btn-action");

    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
        video.srcObject = null;
        localStream = null;
        video.style.display = 'none';
        if(camBtn) camBtn.innerHTML = '<i class="fas fa-power-off"></i> Start AI Camera';
        document.getElementById('face-shape-result').innerText = "Camera offline. Click 'Start AI Camera' to analyze.";
        document.getElementById('skin-condition-result').innerText = "Awaiting active real-time pixels scanning.";
        return;
    }

    video.style.display = 'block';
    navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } })
    .then(stream => {
        localStream = stream;
        video.srcObject = stream;
        if(camBtn) camBtn.innerHTML = '<i class="fas fa-stop"></i> Stop Camera';
        if (isModelsLoaded) {
            document.getElementById('face-shape-result').innerText = "AI Lens Active. Position your face clearly and click 'Scan Face & Skin'.";
        }
    });
}

async function captureAnalysis() {
    if (!localStream || !isModelsLoaded) return;

    const video = document.getElementById('webcam-video');
    const faceResultEl = document.getElementById('face-shape-result');
    const skinResultEl = document.getElementById('skin-condition-result');

    faceResultEl.innerHTML = "<b style='color:#e04b79;'><i class='fas fa-spinner fa-spin'></i> AI Detecting Face Shape...</b>";
    skinResultEl.innerHTML = "<b style='color:#e04b79;'><i class='fas fa-spinner fa-spin'></i> AI Diagnosing Skin Profile...</b>";

    const detectionWithGender = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                                             .withFaceLandmarks()
                                             .withAgeAndGender();

    if (!detectionWithGender) {
        faceResultEl.innerHTML = "<b style='color:red;'>Face not in clear frame!</b> Adjust lighting and center face.";
        skinResultEl.innerHTML = "Awaiting active real-time pixels scanning.";
        return;
    }

    const detectedGenderRaw = detectionWithGender.gender; 
    const detectedGender = detectedGenderRaw.charAt(0).toUpperCase() + detectedGenderRaw.slice(1);

    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    const base64Image = canvas.toDataURL('image/jpeg');

    try {
        const response = await fetch('includes/ai-process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'vision_analysis',
                image: base64Image,
                gender: detectedGender
            })
        });

        const data = await response.json();

        if (data && data.success) {
            faceResultEl.innerHTML = `
                <div><b>AI Demographics:</b> <span style="color:#e04b79; font-weight:700;"><i class="fas fa-venus-mars"></i> ${data.gender} Profile</span></div>
                <b>Face Shape Structure:</b> <span style="color: #e04b79; font-weight: 700;">${data.faceShape}</span><br>
                <div style="margin-top: 5px;">➔ <b>Suggested Haircut:</b> ${data.haircut}</div>
            `;

            skinResultEl.innerHTML = `
                <b>Skin Diagnostics:</b> <span style="color: #27ae60; font-weight: 700;">${data.skinCondition}</span><br>
                <div style="margin-top: 5px;">➔ <b>Recommended Clinic Care:</b> ${data.treatment}</div>
            `;
        }
    } catch (err) {
        console.error(err);
    }
}

// CHAT CONSULTATION HANDLERS
async function sendMessage() {
    const inputEl = document.getElementById('user-msg'); 
    const prompt = inputEl.value.trim();
    if (!prompt) return;

    const chatLogs = document.getElementById('chat-body'); 
    chatLogs.innerHTML += `<div style="display:flex; justify-content:flex-end; margin-bottom:8px;"><div style="background:#e04b79; color:white; padding:10px 15px; border-radius:12px; max-width:85%; font-size:0.9rem;">${prompt}</div></div>`;
    inputEl.value = "";
    chatLogs.scrollTop = chatLogs.scrollHeight;

    const loaderId = "loader-" + Date.now();
    chatLogs.innerHTML += `<div style="display:flex; margin-bottom:8px;" id="${loaderId}"><div style="background:#eee; color:#666; padding:10px 15px; border-radius:12px; font-size:0.85rem;"><i class="fas fa-spinner fa-spin"></i> Typing...</div></div>`;
    chatLogs.scrollTop = chatLogs.scrollHeight;

    try {
        const response = await fetch('includes/ai-process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'chat', message: prompt })
        });
        const data = await response.json();
        if(document.getElementById(loaderId)) document.getElementById(loaderId).remove();

        if(data && data.success) {
            chatLogs.innerHTML += `<div style="display:flex; margin-bottom:8px;"><div style="background:#fff; color:#333; padding:10px 15px; border-radius:12px; max-width:85%; font-size:0.9rem; border-left:3px solid #e04b79; box-shadow: 0 2px 5px rgba(0,0,0,0.02); white-space: pre-line;">${data.reply}</div></div>`;
        }
    } catch (err) {
        if(document.getElementById(loaderId)) document.getElementById(loaderId).remove();
    }
    chatLogs.scrollTop = chatLogs.scrollHeight;
}
</script>

<?php include 'includes/footer.php'; ?>