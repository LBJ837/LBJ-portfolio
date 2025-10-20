 <?php
 session_start();
 
 if (isset($_GET['theme'])) {
     $_SESSION['theme'] = $_GET['theme'] === 'dark' ? 'dark' : 'light';
 }
 $theme = $_SESSION['theme'] ?? 'light';
 ?>
 <!DOCTYPE html>
 <html lang="ka">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Lasha Lobjanidze - Portfolio</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Open+Sans&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="assets/css/style.css">
 </head>
 <body class="<?php echo $theme; ?>">
 <?php include 'includes/navbar.php'; ?>