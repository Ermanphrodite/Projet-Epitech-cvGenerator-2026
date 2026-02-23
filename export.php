<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

if (!empty($_POST)) {
    $lastName = htmlspecialchars($_POST['lastname']);
    $firstName = htmlspecialchars($_POST['firstname']);
    $generalTitle = htmlspecialchars($_POST['headline']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $desc = htmlspecialchars($_POST['desc']);

    $experiences = ($_POST['experiences']) ?? [];
    $expTitle = $experiences['title'] ?? [];
    $countExp = count($expTitle);

    $formations = ($_POST['formations']) ?? [];
    $formaTitle = $formations['formation'] ?? [];
    $formaCount = count($formaTitle);

    $skills = ($_POST['skills']) ?? [];
    $skillsTitle = $skills['skill'] ?? [];
    $skillsCount = count($skillsTitle);

    ob_start();

    include 'cv.php';

    $html = ob_get_clean();
    $dompdf = new Dompdf();
    $dompdf->setPaper('A4','portrait');
    $dompdf->loadHtml( $html);
    $dompdf->render();
    $dompdf->stream( "formulaire_test", ["Attachment"=> true]);

    } else {
    echo "Retour à l'accueil";
}