<?php
include('databases.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $schedule = $_POST['schedule'];
    $description = $_POST['description'];
    $created_by = $_SESSION['user_name'] ?? 'Unknown';

    $sql = "INSERT INTO study_groups (name, subject, schedule, description, created_by)
            VALUES ('$name', '$subject', '$schedule', '$description', '$created_by')";

    if ($conn->query($sql) === TRUE) {
        header("Location: webpage.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Group | GroupHub</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #6d28d9, #06b6d4);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
      color: #0f1724;
    }

    .container {
      background: #ffffff;
      padding: 2.5rem;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
    }

    .header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .gradient-text {
      background: linear-gradient(90deg, #6d28d9, #06b6d4);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    h1 {
      margin-bottom: 0.5rem;
      font-size: 2rem;
      font-weight: 700;
    }

    .subtitle {
      color: #6b7280;
      font-size: 0.95rem;
      margin-bottom: 0.5rem;
    }

    .back-link {
      display: inline-block;
      color: #6d28d9;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 1rem;
      transition: color 0.2s;
    }

    .back-link:hover {
      color: #06b6d4;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1.2rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    label {
      font-weight: 600;
      font-size: 0.95rem;
      color: #374151;
    }

    label .required {
      color: #ef4444;
    }

    input, textarea {
      padding: 0.8rem 1rem;
      border: 1.8px solid #d1d5db;
      border-radius: 10px;
      font-size: 1rem;
      font-family: 'Inter', sans-serif;
      outline: none;
      transition: all 0.25s ease;
    }

    input:focus, textarea:focus {
      border-color: #6d28d9;
      box-shadow: 0 0 5px rgba(109,40,217,0.3);
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    /* Calendar Input Styling */
    input[type="datetime-local"] {
      cursor: pointer;
    }

    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
      cursor: pointer;
      filter: invert(44%) sepia(94%) saturate(2513%) hue-rotate(236deg) brightness(91%) contrast(91%);
    }

    .helper-text {
      font-size: 0.85rem;
      color: #6b7280;
      margin-top: -0.3rem;
    }

    button {
      background: linear-gradient(90deg, #6d28d9, #06b6d4);
      border: none;
      color: #fff;
      padding: 0.9rem;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      margin-top: 0.5rem;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(109,40,217,0.25);
    }

    @media (max-width: 640px) {
      .container {
        padding: 1.5rem;
      }

      h1 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <a href="webpage.php" class="back-link">← Back to Groups</a>
    
    <div class="header">
      <h1>Create a <span class="gradient-text">Study Group</span></h1>
      <p class="subtitle">Start your collaborative learning journey</p>
    </div>

    <form method="POST">
      <div class="form-group">
        <label for="name">Group Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" placeholder="e.g., Data Structures Study Group" required>
      </div>

      <div class="form-group">
        <label for="subject">Subject <span class="required">*</span></label>
        <input type="text" id="subject" name="subject" placeholder="e.g., Computer Science, Mathematics" required>
      </div>

      <div class="form-group">
        <label for="schedule">Schedule <span class="required">*</span></label>
        <input type="datetime-local" id="schedule" name="schedule" required>
        <span class="helper-text">📅 Select date and time for your study session</span>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Tell us about your group's goals and what you'll be studying together..."></textarea>
        <span class="helper-text">Share what makes your group unique</span>
      </div>

      <button type="submit">🚀 Create Group</button>
    </form>
  </div>

</body>
</html>