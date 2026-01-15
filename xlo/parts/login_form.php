<?php output_messages(); ?>

<div class="dialog">
    <h1>Login</h1>
    
    <fieldset>
        <legend>Login</legend>
        <form method="POST">
            <div class="table">
                <p>
                    <label for="username">Email</label>
                    <input type="email" name="username" id="username" size="100">
                </p>
                <p>
                    <label for="password">Parola</label>
                    <input type="password" name="password" id="password" size="100">
                </p>                                
            </div>
            <p class="center">
                <button type="submit">Log in</button>
            </p>
        </form>
    </fieldset>
</div>