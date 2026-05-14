<?php  $message=$message ?? " ";
  ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>formualaire_inscription</title>
  </head>
  <body>
    <p>  <?php echo $message;  ?></p>
    <h1>Formualaire d'inscription</h1>
    
    <form action="inscription.php" method="POST">
      <fieldset>
        <legend>connexion</legend>
        <div class="form">
          <div>
            <label for="nom">Nom</label>
            <input
              type="text"
              name="nom"
              id="nom"
              placeholder="ecrire ton nom"
              required
            />
          </div>
          <div>
            <label for="prenom">Prenom</label>
            <input
              type="text"
              name="prenom"
              id="prenom"
              placeholder="ecrire ton prenom"
              required
            />
          </div>
          <div>
            <label for="mail">email</label>
            <input
              type="email"
              name="mail"
              id="mail"
              placeholder="ecrire ton email"
              required
            />
          </div>
          <div>
            <label for="password">mot_de_passe</label>
            <input
              type="password"
              name="password"
              id="password"
              placeholder="rentre ton password" 
              required
            />
          </div>
        </div>
        <button type="submit" name="inscription" class="btn">Envoyer</button>
      </fieldset>
    </form>
  </body>
</html>
