<?php
// Shared style resources for admin pages
$rootPath = '../'; // Adjust based on your file structure
?>
<!-- Styles -->
<link href="<?= $rootPath ?>css/admin-styles.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Dynamic PHP-based styles */
.nav-link.active {
    background: <?= $primaryColor ?? '#4A148C' ?>;
    color: white!important;
}
</style>