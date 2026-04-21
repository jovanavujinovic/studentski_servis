<link rel="stylesheet" href="public/style.css">

<div class="nav">
    <a href="index.php">Studenti</a>
    <a href="index.php?page=predmeti">Predmeti</a>
    <a href="index.php?page=ispiti">Ispiti</a>
</div>

<div class="container">

<div class="card">
<h2>Dodaj studenta</h2>

<form method="POST" action="index.php?action=store">
    <input type="text" name="ime" placeholder="Ime" required>
    <input type="text" name="prezime" placeholder="Prezime" required>
    <input type="text" name="broj_indeksa" placeholder="Broj indeksa" required>
    <input type="text" name="smer" placeholder="Smer" required>
    <input type="number" name="godina" placeholder="Godina" required>

    <button type="submit">Dodaj</button>
</form>
</div>

<div class="card">
<h2>Lista studenata</h2>

<?php foreach($students as $s): ?>
    <p><?= $s['ime'] ?> <?= $s['prezime'] ?> (<?= $s['broj_indeksa'] ?>)</p>
<?php endforeach; ?>

</div>

</div>