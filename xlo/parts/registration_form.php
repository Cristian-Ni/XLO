<?php output_messages(); ?>

<div class="form">
    <h1>Cont nou</h1>

    <form method="POST">
        <fieldset>
            <legend>Identitate</legend>
            <div class="table">
                <p>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php out_var('email') ?>" size="50" maxlength="50" minlength="6" required>
                </p>

                <p>
                    <label for="surname">Nume</label>
                    <input type="text" name="surname" id="surname" value="<?php out_var('surname') ?>" size="20" maxlength="20" minlength="1" required>
                </p>

                <p>
                    <label for="firstname">Prenume</label>
                    <input type="text" name="firstname" id="firstname" value="<?php out_var('firstname') ?>" size="20" maxlength="20" minlength="1" required>
                </p>

                <p>
                    <label for="password1">Parola</label>
                    <input type="password" name="password1" id="password1" value="<?php out_var('passwordl') ?>" size="100" maxlength="20" minlength="1" required>
                </p>                                

                <p>
                    <label for="password2">Repetă parola</label>
                    <input type="password" name="password2" id="password2" value="<?php out_var('password2') ?>" size="100" maxlength="20" minlength="1" required>
                </p>                                
            </div>
        </fieldset>
            
        <fieldset>
            <legend>Identitate</legend>
            <div class="table">
                <p>
                    <label for="adr_street">Strada</label>
                    <input type="text" name="adr_street" id="adr_street" value="<?php out_var('adr_street') ?>" size="100" minlength="3" maxlength="50" required>
                </p>

                <p>
                    <label for="adr_num">Numar</label>
                    <input type="text" name="adr_num" id="adr_num" value="<?php out_var('adr_num') ?>" size="100" minlength="1" maxlength="5" required>
                </p>

                <p> 
                    <label for="adr_floor">Etaj</label>
                    <input type="number" name="adr_floor" id="adr_floor" value="<?php out_var('adr_floor') ?>" size="100" min="-1" max="50">
                </p>

                <p>
                    <label for="adr_staircase">Scara</label>
                    <input type="number" name="adr_staircase" id="adr_staircase" value="<?php out_var('adr_staircase') ?>" size="100" min="1" minlength="1" maxlength="2">
                </p>

                <p>
                    <label for="adr_loc">Localitatea</label>
                    <input type="text" name="adr_loc" id="adr_loc" value="<?php out_var('adr_loc') ?>" size="100" minlength="1" minlength="1" maxlength="50">
                </p>

                <p>
                    <label for="adr_region">Județ</label>
                    <select name="adr_region" id="adr_region">
                        <option></option>
                        <?php foreach(get_judete() as $judet): ?>
                            <option value="<?= $judet ?>" <?= ($_REQUEST['adr_region']==$judet) ? 'selected' : '' ?>><?= $judet ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label for="telephone">Număr de telefon</label>
                    <input type="tel" name="telephone" id="telephone" value="<?php out_var('telephone') ?>" size="100" minleangth="1">
                </p>

            </div>
        </fieldset> 

        <p class="center">
            <button type="submit">Înregistrare</button>
        </p>
            
        
    </form>
</div>
