<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    header("../../api/login.php");
    exit;
}
echo "Welcome Doctor: " . $_SESSION['username'];
$doctor_name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MedChainAI - Doctor Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-green-600 p-4 text-white flex justify-between items-center">
    <h1 class="font-bold text-xl">MedChainAI</h1>
    <div class="flex items-center space-x-4">
         <span>Doctor: <?php echo htmlspecialchars($doctor_name); ?></span>
         <a href="../../api/logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg transition">Logout</a>
    </div>
   
  </nav>

  <div class="container mx-auto mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Upload Medical Record -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
      <h2 class="text-lg font-semibold mb-4">📤 Upload Medical Record</h2>
      <form class="space-y-4" method="post" action="../../api/upload_record.php">
        <input type="text" name="patient_id" placeholder="Patient ID" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-400">
        <textarea name="diagnosis" placeholder="Diagnosis" rows="3" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-400"></textarea>
        <textarea name="prescription" placeholder="Prescription" rows="2" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-400"></textarea>
        <input type="file" class="w-full px-3 py-2 border rounded-lg">
        <button class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-xl">
          Submit
        </button>
      </form>
    </div>

    <!-- Recent Uploads -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
      <h2 class="text-lg font-semibold mb-4">📑 Recent Uploads</h2>
      <ul class="space-y-3">
        <li class="flex justify-between items-center p-3 border rounded-lg">
          <span>Juan Dela Cruz - Blood Test</span>
          <span class="text-xs text-gray-500">Hash: ab12ef</span>
        </li>
        <li class="flex justify-between items-center p-3 border rounded-lg">
          <span>Maria Reyes - X-Ray</span>
          <span class="text-xs text-gray-500">Hash: cd34gh</span>
        </li>
      </ul>
    </div>

  </div>

</body>
</html>
