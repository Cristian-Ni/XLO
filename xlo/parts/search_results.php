
<form action="/search" method="get" class="inputgroup mainsearch">
    <input type="search" name="q" placeholder="Caută" minlength="1" maxlength="100" required autofocus class="long">
    <select name="cat">
        <option value="">Toate categoriile</option>
    </select>
    <select name="reg">
        <option value="">Toată țara</option>
    </select>
    <button type="submit">C</button>
</form>

<?php foreach ($rows as $data): ?>

    <?php if ($data['score'] > 0): ?>
        <article>
            <h2><?php out_var('title') ?></h2>
            <h3><?php out_var('price') ?> <?php out_var('currency') ?></h3>
            <p>Postat de <strong><?php out_var('firstname') ?></strong> la data de <?php out_var('created_at') ?>.</p>
            <p><?php out_var('description') ?></p>
        </article>
    <?php endif; ?>
<?php endforeach; ?>