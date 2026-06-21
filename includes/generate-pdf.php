<?php
// පෝස්ට් රික්වෙස්ට් එකක් ආවාදැයි පරීක්ෂා කිරීම
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['routine_data'])) {
    die("No routine blueprint data found to print.");
}

$routineText = htmlspecialchars($_POST['routine_data']);
// Line breaks ටික HTML breaks (<br>) බවට පත් කිරීම
$formattedText = nl2br($routineText);

// ෆයිල් එක PDF/Doc එකක් ලෙස බ්‍රවුසරයට බාගත කිරීමට Headers සකස් කිරීම
header("Content-Type: application/vnd.ms-word"); // බොහෝ දුරකථන සහ පරිගණක වල කෙලින්ම Print-ready ලෙස විවෘත වේ
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=GlamourBeauty-7Day-Routine.doc");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your 7-Day Customized Beauty Routine</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px; background-color: #ffffff; }
        .header { text-align: center; border-bottom: 3px solid #e04b79; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { color: #e04b79; margin: 0; font-size: 26px; font-weight: bold; }
        .header p { margin: 5px 0 0 0; color: #777; font-size: 14px; }
        .content-box { background: #fdf6f8; border-left: 5px solid #e04b79; padding: 20px; border-radius: 6px; margin-bottom: 20px; font-size: 15px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #999; border-top: 1px solid #eee; padding-top: 15px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>GLAMOUR LUXURY BEAUTY SALON</h1>
        <p>Your Personalized AI-Generated 7-Day Treatment Blueprint</p>
        <small>Generated on: <?php echo date('Y-m-d H:i'); ?></small>
    </div>

    <div class="content-box">
        <?php echo $formattedText; ?>
    </div>

    <div class="footer">
        <p>Thank you for choosing GlamourBeauty AI. Please consult our salon specialists for premium treatments.</p>
        <p>Transforming Beauty Through Advanced Technology © <?php echo date('Y'); ?></p>
    </div>

</body>
</html>