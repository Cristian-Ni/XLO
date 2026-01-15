<form method="POST">
        <fieldset>
            <legend>Date despre ofertă</legend>
            <div class="table">
                <p>
                    <label for="t_cat_or_tag">Introduceți categoria sau tag-ul</label>
                    <input type="text" name="t_cat_or_tag" id="t_cat_or_tag"  size="50" maxlength="50" minlength="3" required>
                </p>

                <p>
                    <input type="radio" id="r_cat_or_tag" name="r_cat_or_tag" value="C">
                    <label for="category">categorie</label>
                </p>

                <p>
                    <input type="radio" id="r_cat_or_tag" name="r_cat_or_tag" value="T">
                    <label for="r_cat_or_tag">tag</label> 
                </p>
                                               
            </div>
        </fieldset>
        <p class="center">
            <button type="submit">Adaugă categoria sau tag-ul</button>
        </p>
            
        
            
        
    </form>