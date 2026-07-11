<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/client/inscription" method="post">
        <label for="name"> Nom : </label>
        <input type="text" name="nom" id="name" placeholder="Nom" value="<?= old('nom') ?>">
        <label for="firstname"> Prenom : </label>
        <input type="text" name="prenom" id="firstname" placeholder="Prenom" value="<?= old('prenom') ?>">
        <label for="email"> Email : </label>
        <input type="email" name="email" id="email" placeholder="exemple@gmil.com" value="<?= old('emil') ?>">
        <label for="pwd"> Modt de passe : </label>
        <input type="password" name="mot_de_passe" id="pwd">
        <button>S'inscrire</button>
    </form>
    <p>J'ai déjà un compte ! <a href="client/connexion">se connecter</a></p>
</body>
</html>