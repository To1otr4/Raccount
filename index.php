<?php
    $message    = filter_input(INPUT_GET,"message", FILTER_SANITIZE_SPECIAL_CHARS);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion à Raccount</title>
    <link rel="icon" href="./images/icon.png" />
    <link rel="stylesheet" href="./css/style_1.css">
    
</head>
<body>


    <nav>
        <div class="container">
            <a href="#" class="log">Raccount</a>
            <ul>
                <li><a href="#" class="propos">A propos</a></li>

                <li>
                    <button class="btn btn-primary" id="displayform">Sign In</button>
                </li>
            </ul>
        </div>
    </nav>

        <section>
            <div class="container">
                <div class="txtacceuil">
                    <span class="lettre">W</span>
                    <span class="lettre">E</span>
                    <span class="lettre">L</span>
                    <span class="lettre">C</span>
                    <span class="lettre">O</span>
                    <span class="lettre">M</span>
                    <span class="lettre">E</span>
                </div>

                <div class="form-wrapper">
                    <div id="connexion" class="card">
                        <div class="card-header">
                            <div id="forLogin" class="form-header active">Sign In</div>
                            <div id="forRegister" class="form-header">Log In</div>
                        </div>
                        <div class="card-body" id="formContainer">
                            <form action="controller/connexion.php" method="post" id="loginForm">
                                <input type="text" name="loginConnexion" class="form-control" id="loginConnexion" placeholder="@Utilisateur">
                                <input type="password" name="passwordConnexion" class="form-control" id="passwordConnexion" placeholder="@Mot de passe" />
                                <button type="submit" class="formButton" id="connexionButton">Connexion</button>
                            </form>

                            <form action="controller/registration.php" id="registerForm" class="toggleForm" method="POST">
                                <input type="text" name="firstName" class="form-control" placeholder="Prénom" class="inputRegistration" />
                                <input type="text" name="lastName" class="form-control" placeholder="Nom de famille" class="inputRegistration" />
                                <br/>
                                <input type="text" name="login" id="login" class="form-control" placeholder="Numéro de mobile ou email" class="inputRegistration" />
                                <br/>
                                <input type="text" name="login2" id="login2" class="form-control" placeholder="Confirmer numéro de mobile ou email" class="inputRegistration" />
                                <br/>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Nouveau mot de passe" class="inputRegistration" />
                                <br/>
                                <label for="birthday" id="birthday"><b>Date de naissance</b></label>
            
                                <select name="day" id="day">
                                    <option>Jour</option>
                                </select>
                                <select name="month" id="month">
                                    <option>Mois</option>
                                </select>
                                <select name="year" id="year">
                                    <option>Année</option>
                                </select>
                                <br/>
                                <br/>
                                <input type="radio" name="gender" id="F" value="F" />
                                <label for="F"><b>Femme</b></label>
                                <input type="radio" name="gender" id="M" value="M" />
                                <label for="M"><b>Homme</b></label>

                                <article  class="form-control" id="text">En cliquant sur Inscription, vous acceptez nos conditions générales d'utilisation.</article>
                                <br/>
                                <button class="formButton" type="submit" id="registrationButton">Inscription</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

  <script src="./js/Login.js" defer></script>
  <script src="./js/birthday.js"></script>
  <script src="./js/ajaxFunction.js"></script>
  <script src="./js/clientVerification.js"></script>
    
</body>
</html>