<select name="id_panen" class="form-select">
    <?php foreach ($panen_tersedia as $p): ?>
        <option value="<?= $p['id']; ?>">
            <?= $p['id']; ?> - <?= $p['berat_tersisa']; ?> kg (Grade <?= $p['grade']; ?>)
        </option>
    <?php endforeach; ?>
</select>