<?php
session_start();
require_once "../../api/config.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'patient') {
    header("../../api/login.php");
    exit;
}
$patient_id = $_SESSION['user_id']; 
$patient_name = $_SESSION['full_name'];

// Fetch medical records
$stmt = $pdo->prepare("SELECT * FROM medical_records WHERE patient_id = ? ORDER BY created_at DESC");
$stmt->execute([$patient_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MedChainAI - Patient Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-blue-600 p-4 text-white flex justify-between items-center">
    <h1 class="font-bold text-xl">MedChainAI</h1>
    <div class="flex items-center space-x-4">
        <span>Patient: <?php echo htmlspecialchars($patient_name); ?></span>
        <a href="../../api/logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg transition">Logout</a>
    </div>
  </nav>

  <div class="container mx-auto mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- Medical Records -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
      <h2 class="text-lg font-semibold mb-4">📋 Medical History</h2>
      <ul class="space-y-3">
        <?php foreach ($records as $record): ?>
            <li class="border-b pb-2">
              <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($record['diagnosis']); ?></p>
              <p><strong>Treatment:</strong> <?php echo htmlspecialchars($record['prescription']); ?></p>
              <p class="text-sm text-gray-500"><strong>Date:</strong> <?php echo $record['created_at']; ?></p>
            </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- AI Assistant -->
    <div class="bg-white p-6 rounded-2xl shadow-md flex flex-col">
      <h2 class="text-lg font-semibold mb-4">🤖 AI Health Assistant</h2>
      <div class="flex-1 overflow-y-auto border p-3 rounded-lg mb-4 bg-gray-50">
        <!-- Example Chat -->
        <p class="text-sm text-gray-700 mb-2"><b>You:</b> What does "high cholesterol" mean?</p>
        <p class="text-sm text-green-700"><b>AI:</b> High cholesterol means there is too much fat in your blood, which can increase the risk of heart disease.</p>
      </div>
      <div class="flex">
        <input type="text" placeholder="Ask about your records..." class="flex-1 px-3 py-2 border rounded-l-lg focus:ring-2 focus:ring-blue-400">
        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded-r-lg">Send</button>
      </div>
    </div>

  </div>

</body>
</html>
