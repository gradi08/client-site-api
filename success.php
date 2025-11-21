<?php
$ticket_id = $_GET["ticket_id"] ?? null;

if (!$ticket_id) {
    die("Billet introuvable !");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Billet généré</title>
</head>
<body>

<h2>Votre billet a été généré !</h2>

<p>Merci de votre inscription. Votre billet est prêt à être téléchargé.</p>

<a href="http://localhost/api/billets/download.php?id=<?= $ticket_id ?>" target="_blank">
    <button>Télécharger le billet PDF</button>
</a>

</body>
</html>
