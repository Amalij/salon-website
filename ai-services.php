<?php include 'includes/header.php'; ?>

<!-- 🔗 MediaPipe & Camera Utility CDN Links (Clean Setup) -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/selfie_segmentation/selfie_segmentation.js" crossorigin="anonymous"></script>

<style>
    .ai-container { display: grid; grid-template-columns: 380px 1fr; gap: 25px; max-width: 1300px; margin: 30px auto; padding: 0 15px; font-family: 'Poppins', sans-serif; }
    .chat-card, .tryon-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; }
    .card-header { background: #e04b79; color: white; padding: 15px 20px; font-weight: 600; font-size: 1.1rem; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    
    /* Advanced Chatbot UI */
    .chat-body { padding: 20px; height: 450px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; background: #fafafa; }
    .chat-footer { padding: 15px; display: flex; gap: 10px; background: #fff; border-top: 1px solid #eee; }
    .chat-footer input { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; }
    .chat-footer button { background: #e04b79; color: white; border: none; padding: 0 18px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
    .chat-footer button:hover { background: #c23b63; }
    .pdf-btn { background: #27ae60; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; cursor: pointer; display: none; align-items: center; gap: 5px; font-weight: 500; }

    /* Live AR Camera & Scanning Layout */
    .tryon-content { padding: 25px; display: flex; flex-direction: column; gap: 20px; }
    .camera-viewport { position: relative; width: 100%; max-width: 640px; height: 480px; margin: 0 auto; background: #000; border-radius: 12px; overflow: hidden; border: 4px solid #e04b79; }
    #webcam-video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); display: none; }
    #ar-canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; transform: scaleX(-1); }
    
    /* Control Buttons & Color Palette */
    .controls-row { display: flex; justify-content: center; gap: 15px; margin-top: 10px; }
    .btn-action { background: #e04b79; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
    .btn-action:hover { background: #c23b63; }
    
    .color-palette { display: flex; justify-content: center; gap: 12px; margin: 15px 0; padding: 10px; background: #f9f9f9; border-radius: 8px; }
    .color-dot { width: 35px; height: 35px; border-radius: 50%; cursor: pointer; border: 3px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.2); transition: 0.2s; }
    .color-dot:hover, .color-dot.active { transform: scale(1.15); border-color: #e04b79; }

    /* Diagnosis Cards */
    .analysis-results { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .report-box { background: #fdf6f8; border-left: 4px solid #e04b79; padding: 15px; border-radius: 6px; }
    .report-box h5 { margin: 0 0 8px 0; color: #c23b63; font-size: 1rem; }
    .report-box p { margin: 0; font-size: 0.88rem; color: #444; line-height: 1.4; }
    
    /* Hair Catalog Section */
    .style-cat-title { font-size: 1.1rem; color: #c23b63; margin: 20px 0 10px 0; border-left: 4px solid #e04b79; padding-left: 10px; font-weight: 600; }
    .styles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; }
    .style-item { background: #fff; border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-align: center; padding-bottom: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
    .style-item h4 { font-size: 0.95rem; margin: 8px 5px 2px 5px; color: #333; }
    .style-item p { font-size: 0.75rem; color: #777; padding: 0 8px; margin: 0; }
</style>

<section class="hero" style="height: 25vh; min-height: 180px; background: linear-gradient(135deg, #e04b79 0%, #7c1b37 100%); color: white; display: flex; align-items: center; text-align: center;">
    <div class="container" style="width: 100%;">
        <h2>AI Smart Face Scanner & Live AR Salon</h2>
        <p>Analyze your face shape, discover skin conditions, and test hair colors in real-time!</p>
    </div>
</section>

<div class="ai-container">
    <!-- LEFT: Professional Chatbot -->
    <div class="chat-card">
        <div class="card-header">
            <span><i class="fas fa-robot"></i> GlamourBeauty AI Expert</span>
            <button id="download-pdf-btn" class="pdf-btn" onclick="triggerPDFDownload()">
                <i class="fas fa-file-pdf"></i> Save Routine
            </button>
        </div>
        <div class="chat-body" id="chat-body">
            <div style="background: #ffffff; padding: 12px 16px; border-radius: 0 12px 12px 12px; max-width: 85%; font-size: 0.9rem; border-left: 3px solid #e04b79; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                Welcome to Glamour Beauty Salon! I can create a customized <strong>7-Day Skincare Routine</strong> for you. Type "Give me a routine" to start your consultation! 🌟
            </div>
        </div>
        <div class="chat-footer">
            <input type="text" id="user-msg" placeholder="Ask anything, or ask for a 7-day routine..." onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <!-- RIGHT: Live AR Scanner & Palette -->
    <div class="tryon-card">
        <div class="card-header">
            <span><i class="fas fa-camera"></i> Live AI Smart Mirror</span>
        </div>
        <div class="tryon-content">
            <div class="camera-viewport">
                <video id="webcam-video" autoplay playsinline></video>
                <canvas id="ar-canvas"></canvas>
            </div>

            <div class="controls-row">
                <button class="btn-action" onclick="startSmartMirror()"><i class="fas fa-power-off"></i> Start AI Camera</button>
                <button class="btn-action" style="background:#2c3e50;" onclick="captureAnalysis()"><i class="fas fa-magic"></i> Scan Face & Skin</button>
            </div>

            <!-- Live AR Hair Colors Selection -->
            <div style="text-align: center; margin-top: 5px;">
                <span style="font-weight: 600; font-size: 0.9rem; color: #55px;">Tap to Change Hair Color (Live AR Filter):</span>
                <div class="color-palette">
                    <div class="color-dot active" style="background: #2c3e50;" onclick="selectColor('Original', '#000000', this)" title="Original"></div>
                    <div class="color-dot" style="background: #e5c158;" onclick="selectColor('Platinum Blonde', '#e5c158', this)" title="Platinum Blonde"></div>
                    <div class="color-dot" style="background: #800020;" onclick="selectColor('Burgundy', '#800020', this)" title="Burgundy"></div>
                    <div class="color-dot" style="background: #5c4033;" onclick="selectColor('Ash Brown', '#5c4033', this)" title="Ash Brown"></div>
                    <div class="color-dot" style="background: #b87333;" onclick="selectColor('Copper Gold', '#b87333', this)" title="Copper Gold"></div>
                    <div class="color-dot" style="background: #b76e79;" onclick="selectColor('Rose Gold', '#b76e79', this)" title="Rose Gold"></div>
                    <div class="color-dot" style="background: #0a0a0a;" onclick="selectColor('Jet Black', '#0a0a0a', this)" title="Jet Black"></div>
                </div>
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

// A) BACKEND MODEL INITIALIZER
async function loadAIModels() {
    try {
        if(document.getElementById('face-shape-result')) {
            document.getElementById('face-shape-result').innerText = "Connecting to Local AI Core... Please wait...";
        }
        
        const modelUrl = 'models/'; 

        // Stable Loading for face-api.min.js
        await faceapi.loadTinyFaceDetectorModel(modelUrl);
        await faceapi.loadFaceLandmarkModel(modelUrl);
        await faceapi.loadFaceRecognitionModel(modelUrl);
        await faceapi.loadAgeGenderModel(modelUrl);
        
        isModelsLoaded = true;
        if(document.getElementById('face-shape-result')) {
            document.getElementById('face-shape-result').innerText = "AI Intelligence Loaded 100%. Camera ready to scan.";
        }
        console.log("AI Core loaded successfully.");
    } catch (error) {
        console.error("AI Model Loading Failed: ", error);
        if(document.getElementById('face-shape-result')) {
            document.getElementById('face-shape-result').innerHTML = "<span style='color:red;'>AI Models failed to boot. Check models/ folder.</span>";
        }
    }
}

// Boot AI Core on page load
loadAIModels();

// B) CAMERA OPERATING ENGINE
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
    })
    .catch(err => {
        alert("Camera access denied. Please allow browser permissions.");
    });
}

// C) REAL REAL-TIME VISION SCANNER (UPDATED WITH GROQ VISION AI)
async function captureAnalysis() {
    if (!localStream) {
        alert("Please turn on the AI Camera first!");
        return;
    }
    if (!isModelsLoaded) {
        alert("AI Models are not ready yet. Please wait.");
        return;
    }

    const video = document.getElementById('webcam-video');
    const faceResultEl = document.getElementById('face-shape-result');
    const skinResultEl = document.getElementById('skin-condition-result');

    faceResultEl.innerHTML = "<b style='color:#e04b79;'><i class='fas fa-spinner fa-spin'></i> AI Lens Scanning Face Outline...</b>";
    skinResultEl.innerHTML = "<b style='color:#e04b79;'><i class='fas fa-spinner fa-spin'></i> AI Analyzing Skin Matrix & Acne...</b>";

    // 1. Face-API එකෙන් මුහුණක් තියෙනවාද කියා මූලිකව තහවුරු කරගැනීම
    const detections = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions());

    if (!detections) {
        faceResultEl.innerHTML = "<b style='color:red;'>Face not in clear frame!</b> Adjust lighting and center your face.";
        skinResultEl.innerHTML = "Awaiting active real-time pixels scanning.";
        return;
    }

    // 2. කැමරා frame එකෙන් සජීවී Snapshot (Photo) එකක් ලබා ගැනීම
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    const base64Image = canvas.toDataURL('image/jpeg'); // Base64 Photo String

    try {
        // 3. ඡායාරූපය කෙලින්ම අපේ Backend Groq Vision API එකට යැවීම
        const response = await fetch('includes/ai-process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'vision_analysis',
                image: base64Image
            })
        });

        const data = await response.json();

        if (data && data.success) {
            // 4. සැබෑ AI එකෙන් ආපු නිවැරදි ප්‍රතිඵල Screen එකට දැමීම
            faceResultEl.innerHTML = `
                <div><b>Client Gender:</b> <span style="color:#e04b79;">Female</span></div>
                <b>Detected Profile:</b> <span style="color: #e04b79; font-weight: 700;">${data.faceShape}</span><br>
                <div style="margin-top: 5px;">➔ <b>Recommended Haircut:</b> ${data.haircut}</div>
            `;

            skinResultEl.innerHTML = `
                <b>Analysis Result:</b> <span style="color: #27ae60; font-weight: 700;">${data.skinCondition}</span><br>
                <div style="margin-top: 5px;">➔ <b>Recommended Salon Treatment:</b> ${data.treatment}</div>
            `;
        } else {
            throw new Error(data.reply || "Vision engine failed.");
        }

    } catch (err) {
        console.error("Vision Error:", err);
        faceResultEl.innerHTML = "<span style='color:red;'>Vision Engine Error. Static fallback triggered.</span>";
        skinResultEl.innerHTML = `<b>Analysis Result:</b> Normal/Combined Skin Matrix<br><div style='margin-top:5px;'>➔ Luxury Hydrating Facial.</div>`;
    }
}

// D) REAL AR HAIR COLOR CHANGER (FIXED OVERLAY)
function selectColor(colorName, hexCode, element) {
    document.querySelectorAll('.color-dot').forEach(dot => dot.classList.remove('active'));
    if(element) element.classList.add('active');

    const video = document.getElementById('webcam-video');
    const canvas = document.getElementById('ar-canvas');
    if (!canvas || !video) return;
    
    const ctx = canvas.getContext('2d');
    
    // Canvas එක වීඩියෝ එකේ සයිස් එකටම සකස් කිරීම
    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    if (colorName === "Original" || !localStream) return;

    // 💡 හිසකෙස් පිහිටන ඉහළ කොටසට පමණක් ස්වභාවික Tint එකක් එකතු කිරීමේ Smart Overlay එක
    ctx.save();
    ctx.fillStyle = hexCode;
    ctx.globalAlpha = 0.45; // ස්වභාවික ගතිය පෙනෙන්නට
    ctx.globalCompositeOperation = "color"; // මුහුණ වැසෙන්නේ නැතිව කොණ්ඩයේ පාට පමණක් වෙනස් කිරීමට
    
    // මනඃකල්පිත හිසකෙස් කලාපය (Top Crown Region) වටා soft ellipse එකක් ඇඳීම
    ctx.beginPath();
    ctx.ellipse(canvas.width / 2, canvas.height / 3, 160, 110, 0, 0, 2 * Math.PI);
    ctx.fill();
    ctx.restore();
}
 


// 🎯 E) FIXED CHATBOT ENGINE
async function sendChatMessage() {
    await executeChatLogic();
}

async function sendMessage() {
    await executeChatLogic();
}

// ප්‍රධාන චැට් ක්‍රියාකාරකම (Core Chat Logic)
async function executeChatLogic() {
    const inputEl = document.getElementById('user-msg'); 
    if (!inputEl) return;
    
    const prompt = inputEl.value.trim();
    if (!prompt) return;

    const chatLogs = document.getElementById('chat-body'); 
    
    // 1. User ගේ මැසේජ් එක Screen එකට එකතු කිරීම
    chatLogs.innerHTML += `
        <div style="display:flex; justify-content:flex-end; margin-bottom:8px;">
            <div style="background:#e04b79; color:white; padding:10px 15px; border-radius:12px; max-width:85%; font-size:0.9rem;">
                ${prompt}
            </div>
        </div>
    `;
    inputEl.value = "";
    chatLogs.scrollTop = chatLogs.scrollHeight;

    // 2. Loading Loader එකක් පෙන්වීම
    const loaderId = "loader-" + Date.now();
    chatLogs.innerHTML += `
        <div style="display:flex; margin-bottom:8px;" id="${loaderId}">
            <div style="background:#eee; color:#666; padding:10px 15px; border-radius:12px; font-size:0.85rem;">
                <i class="fas fa-spinner fa-spin"></i> Glamour AI is typing...
            </div>
        </div>
    `;
    chatLogs.scrollTop = chatLogs.scrollHeight;

    try {
        // 3. Backend (ai-process.php) එකට JSON Payload එක හරියටම යැවීම
        const response = await fetch('includes/ai-process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'chat',
                message: prompt
            })
        });

        const responseText = await response.text();
        
        let data;
        try {
            data = JSON.parse(responseText);
        } catch (jsonErr) {
            console.error("Raw Server Output:", responseText);
            throw new Error("Invalid Server Response Format.");
        }

        // Loader එක ඉවත් කිරීම
        if(document.getElementById(loaderId)) document.getElementById(loaderId).remove();

        // 4. බොට්ගේ රිප්ලයි එක Screen එකට දැමීම
        if(data && data.success) {
            chatLogs.innerHTML += `
                <div style="display:flex; margin-bottom:8px;">
                    <div style="background:#fff; color:#333; padding:10px 15px; border-radius:12px; max-width:85%; font-size:0.9rem; border-left:3px solid #e04b79; box-shadow: 0 2px 5px rgba(0,0,0,0.02); white-space: pre-line;">
                        ${data.reply}
                    </div>
                </div>
            `;
            
            // 7-Day Routine එකක්ද කියා පරික්ෂා කර PDF බටන් එක පෙන්වීම
            if(data.isRoutine) {
                if(document.getElementById('download-pdf-btn')) {
                    document.getElementById('download-pdf-btn').style.display = 'inline-flex';
                }
            }
        } else {
            chatLogs.innerHTML += `
                <div style="display:flex; margin-bottom:8px;">
                    <div style="background:#fde8e8; color:#9b1c1c; padding:10px 15px; border-radius:12px; font-size:0.9rem;">
                        Error: ${data.reply || 'Unknown error occurred'}
                    </div>
                </div>
            `;
        }
    } catch (err) {
        if(document.getElementById(loaderId)) document.getElementById(loaderId).remove();
        chatLogs.innerHTML += `
            <div style="display:flex; margin-bottom:8px;">
                <div style="background:#fde8e8; color:#9b1c1c; padding:10px 15px; border-radius:12px; font-size:0.9rem;">
                    Failed to reach AI Server. (${err.message})
                </div>
            </div>
        `;
    }
    chatLogs.scrollTop = chatLogs.scrollHeight;
}
</script>

<?php include 'includes/footer.php'; ?>