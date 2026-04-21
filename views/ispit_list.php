<link rel="stylesheet" href="public/style.css">

<div class="nav">
    <a href="index.php">Studenti</a>
    <a href="index.php?page=predmeti">Predmeti</a>
    <a href="index.php?page=ispiti">Ispiti</a>
</div>

<div class="container">

<div class="card">
<h2>Prijava ispita</h2>

<form method="POST" action="index.php?page=ispiti&action=store">
    
    <select name="student_id">
        <?php foreach($students as $s): ?>
            <option value="<?= $s['id'] ?>">
                <?= $s['ime'] ?> <?= $s['prezime'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="predmet_id">
        <?php foreach($predmeti as $p): ?>
            <option value="<?= $p['id'] ?>">
                <?= $p['naziv'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="date" name="datum" required>
    <input type="number" name="ocena" placeholder="Ocena" required>

    <button type="submit">Prijavi ispit</button>
</form>
</div>

<div class="card">
<h2>Lista ispita</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>Student</th>
    <th>Predmet</th>
    <th>Datum</th>
    <th>Ocena</th>
</tr>

<?php foreach($ispiti as $i): ?>
<tr>
    <td><?= $i['ime'] ?> <?= $i['prezime'] ?></td>
    <td><?= $i['naziv'] ?></td>
    <td><?= $i['datum'] ?></td>
    <td><?= $i['ocena'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>

<div class="card">
<h2>Prosečna ocena</h2>
<p><?= isset($avg['prosek']) ? round($avg['prosek'], 2) : 'Nema podataka' ?></p>
</div>

<div class="card">
<h2>Prosečna ocena po studentu</h2>

<?php foreach($avgByStudent as $s): ?>
    <p>
        <?= $s['ime'] ?> <?= $s['prezime'] ?> - 
        <?= round($s['prosek'], 2) ?>
    </p>
<?php endforeach; ?>

</div>

</div>