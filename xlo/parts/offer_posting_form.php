

<div class="form">
    <h1>Crează-ți anunțul</h1>

    <form method="POST">
        <fieldset>
            <legend>Date despre ofertă</legend>
            <div class="table">
                <p>
                    <label for="title">Titlu</label>
                    <input type="text" name="title" id="title" value="<?php //out_var('email') ?>" size="50" maxlength="50" minlength="6" required>
                </p>

                <p>
                    <label for="description">Descriere</label>
                    <textarea name="description" id="surname" rows="4" required><?php //out_var('surname') ?></textarea>
                </p>

                <p>
                    <label for="price">Preț</label>
                    <span>
                        <input type="number" name="price" id="price" value="<?php //out_var('firstname') ?>" size="20" maxlength="20" minlength="1" min="1" max="1000000" required>
                        <select name="currency" id="currency">
                            <option>RON</option>
                            <option>EUR</option>
                            <option>USD</option>
                        </select>
                    </span>
                
                </p>
                                               
            </div>
        </fieldset>
        <p class="center">
            <button type="submit">Postează-ți anunțul</button>
        </p>
            
        
            
        
    </form>
</div>
