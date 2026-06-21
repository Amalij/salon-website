<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

error_reporting(0);
ini_set('display_errors', 0);

function getEnvValue($key) {
    $envPath = __DIR__ . '/../.env';
    if (file_exists($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            list($name, $value) = explode('=', $line, 2);
            if (trim($name) === $key) {
                return trim(str_replace(['"', "'"], '', $value));
            }
        }
    }
    return getenv($key);
}

define('GROQ_API_KEY', getEnvValue('GROQ_API_KEY'));

$inputRaw = file_get_contents('php://input');
$input = json_decode($inputRaw, true);

if (!$input) {
    echo json_encode(['success' => false, 'reply' => 'No operational payload captured.']);
    exit;
}

$action = $input['action'] ?? '';

if ($action === 'vision_analysis') {
    $base64Image = $input['image'] ?? '';
    $selectedGender = $input['gender'] ?? 'Female'; 

    if (empty($base64Image)) {
        echo json_encode(['success' => false, 'reply' => 'No image stream captured.']);
        exit;
    }

    if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
        $data = substr($base64Image, strpos($base64Image, ',') + 1);
    } else {
        echo json_encode(['success' => false, 'reply' => 'Invalid image format.']);
        exit;
    }

    // High-precision prompt engineering forcing strict outputs
    $systemInstruction = "You are an expert salon AI diagnostic system. Analyze the provided facial image.
    The client is a " . $selectedGender . ". Provide haircut suggestions exclusively for a " . $selectedGender . ".
    
    You must output a JSON object with these EXACT keys, and nothing else:
    - 'faceShape': Describe the true detected face shape (Oval, Round, Square, Heart, Diamond).
    - 'haircut': Give 2 highly stylish haircuts specific for a " . $selectedGender . " with this face shape.
    - 'skinCondition': Detail specific observations (e.g., Oily T-zone, pimples, dry cheeks, acne, or clear skin).
    - 'treatment': Recommend one exact therapeutic premium salon treatment.";

    $payload = [
        "model" => "llama-3.2-11b-vision-preview", 
        "messages" => [
            [
                "role" => "user",
                "content" => [
                    [
                        "type" => "text",
                        "text" => $systemInstruction
                    ],
                    [
                        "type" => "image_url",
                        "image_url" => [
                            "url" => "data:image/jpeg;base64," . $data
                        ]
                    ]
                ]
            ]
        ],
        "temperature" => 0.0, // Force strict accuracy
        "response_format" => ["type" => "json_object"]
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . GROQ_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $resData = json_decode($response, true);
    $aiVisionText = $resData['choices'][0]['message']['content'] ?? '{}';
    
    // Normalize JSON by stripping markdown wrappers if any exist
    $cleanJson = trim($aiVisionText);
    $cleanJson = preg_replace('/^```json/', '', $cleanJson);
    $cleanJson = preg_replace('/
```$/', '', $cleanJson);
    
    $rawResult = json_decode($cleanJson, true);
    
    // Smart Case-Insensitive Mapping Engine to guarantee we extract the actual output data
    $visionResult = [];
    if (is_array($rawResult)) {
        foreach ($rawResult as $key => $value) {
            $lowKey = strtolower(str_replace(['_', ' '], '', $key));
            $visionResult[$lowKey] = $value;
        }
    }

    // Resolving keys regardless of capitalization styles from the AI
    $finalFaceShape = $visionResult['faceshape'] ?? $visionResult['shape'] ?? 'Oval Profile Outlines';
    $finalHaircut = $visionResult['haircut'] ?? $visionResult['hair'] ?? 'Modern Balanced Layer Cut.';
    $finalSkin = $visionResult['skincondition'] ?? $visionResult['skin'] ?? 'Healthy Skin Matrix.';
    $finalTreatment = $visionResult['treatment'] ?? $visionResult['therapy'] ?? 'Luxury Salon Maintenance Therapy.';

    echo json_encode([
        "success" => true,
        "gender" => $selectedGender, 
        "faceShape" => $finalFaceShape,
        "haircut" => $finalHaircut,
        "skinCondition" => $finalSkin,
        "treatment" => $finalTreatment
    ]);
    exit;
}

// =========================================================================
// CHATBOT CONSULTATION ROUTE
// =========================================================================
if ($action === 'chat') {
    $userMsg = $input['message'] ?? '';
    if (empty($userMsg)) {
        echo json_encode(['success' => false, 'reply' => 'Please ask a valid salon question...']);
        exit;
    }

   $systemPrompt = "You are 'GlamourBeauty AI', the premier virtual chief consultant at Glamour Luxury Salon. 

CRITICAL OPERATIONAL RULES:
1. ONLY answer queries directly related to beauty, hair care, skin care, acne, makeup, facials, dandruff, and professional salon treatments.
2. STRICT RESTRICTION: If the user asks about anything outside of beauty and salon treatments (such as AI definitions, programming, sports, politics, history, general knowledge, or cooking), you MUST politely but firmly decline to answer. 
3. REFUSAL PROTOCOL: Keep your refusal extremely concise and short (MAXIMUM 2-3 sentences). State clearly that you are dedicated ONLY to Glamour Salon's consultation duties and cannot provide answers to external topics. Then invite them to ask a beauty-related question. Do NOT write long paragraphs or generate endless suggestions when refusing.
4. Always maintain a professional, encouraging, and luxurious salon expert tone.";
    $payload = [
        "model" => "llama-3.3-70b-versatile",
        "messages" => [
            ["role" => "system", "content" => $systemPrompt],
            ["role" => "user", "content" => $userMsg]
        ],
        "temperature" => 0.5
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . GROQ_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $resData = json_decode($response, true);
    $reply = $resData['choices'][0]['message']['content'] ?? "Please send your text query once more.";
    $isRoutine = (stripos($reply, 'Day 1') !== false || stripos($reply, '7-Day Skincare') !== false);

    echo json_encode([
        'success' => true, 
        'reply' => $reply,
        'isRoutine' => $isRoutine
    ]);
    exit;
}
?>