 <?php
$file = "assets/resume/4e61b615-3a7b-4cc5-9457-9c3bec144402.pdf";

if (file_exists($file)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($file) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
    flush();
    readfile($file);
    exit;
} else {
    include 'includes/header.php';
    echo '<div class="container text-center py-5"><h2 class="text-danger"><strong>assets/resume/</strong> ფოლდერში PDF ფაილი.</p></div>';
    include 'includes/footer.php';
}
?>