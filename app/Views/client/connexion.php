<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>connexion</title>
</head>
<body>
    <form action="/client/inscription" method="post">
        <input type="text" name="prenom" id="firstname" placeholder="Prenom" value="<?= old('prenom') ?>">
        <label for="email"> Email : </label>
        <input type="email" name="email" id="email" placeholder="exemple@gmil.com" value="<?= old('emil') ?>">
        <label for="pwd"> Modt de passe : </label>
        <input type="password" name="mot_de_passe" id="pwd">
        <button>Se connecter</button>
    </form>
    <p>Je n'ai pas de compte! <a href="client/inscription">s'inscrire'</a></p>
</body>
</html>