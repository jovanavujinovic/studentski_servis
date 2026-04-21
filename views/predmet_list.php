<link rel="stylesheet" href="public/style.css">

<div class="nav">
    <a href="index.php">Studenti</a>
    <a href="index.php?page=predmeti">Predmeti</a>
    <a href="index.php?page=ispiti">Ispiti</a>
</div>

<div class="container">

<div class="card">
<h2>Dodaj predmet</h2>

<form method="POST" action="index.php?page=predmeti&action=store">
    <input type="text" name="naziv" placeholder="Naziv" required>
    <input type="text" name="profesor" placeholder="Profesor" required>
    <input type="number" name="espb" placeholder="ESPB" required>

    <button type="submit">Dodaj</button>
</form>
</div>

<div class="card">
<h2>Lista predmeta</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>Naziv</th>
    <th>Profesor</th>
    <th>ESPB</th>
</tr>

<?php foreach($predmeti as $p): ?>
<tr>
    <td><?= $p['naziv'] ?></td>
    <td><?= $p['profesor'] ?></td>
    <td><?= $p['espb'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>

</div>