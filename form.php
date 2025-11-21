<!DOCTYPE html>
<html>
<head>
    <title>Formulaire - Obtenir votre billet</title>
</head>
<body>

<h2>Formulaire d'inscription</h2>

<form id="ticketForm">
    <label>Nom complet :</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Téléphone :</label><br>
    <input type="text" name="phone" required><br><br>

    <input type="submit" value="Obtenir mon billet">
</form>

<div id="message"></div>

<script>
document.getElementById("ticketForm").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);
    console.log(formData);
    

    fetch("http://localhost/api/billets/create.php", { 
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if (data.status === "success") {
            window.location.href = "success.php?ticket_id=" + data.ticket_id;
        } else {
            document.getElementById("message").innerHTML = "<p style='color:red'>" + data.message + "</p>";
        }
    });
});
</script>

</body>
</html>
