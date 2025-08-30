<?php
try {
    $bdd = new PDO('mysql:host=localhost;dbname=c0passionate', 'c0pass', '6XK_Cbdnq');
    $bdd->exec('SET NAMES utf8');
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

include_once("core/classes/Chat.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Passionate Tchat</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script>
        // Supprimer les messages d'alertes d'erreur et de succès après un délai de 5 secondes
        setTimeout(function() {
            var alertMessages = document.querySelectorAll('.alert:not(#alert-msg)'); // Exclut l'alerte de démonstration
            alertMessages.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000); // 5 secondes
    </script>
</head>

<body class="bdy">
    <div class="alert alert-danger text-center" id="alert-msg" role="alert">
        &#9888; Ce site est un site de démonstration, fonctionnel. Toute informations non ajoutées par mes soins responsabilise l'auteur de l'encodage
        de ces informations, je possède les informations qui ont été encodées par mes soins.
    </div>

    <div id="banniere"></div>

    <?php
    $error_message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST['username']) || empty($_POST['message'])) {
            $error_message = "Veuillez remplir tous les champs.";
        } else {
            $user = isset($_POST['username']) ? htmlspecialchars($_POST['username']) : NULL;
            $msg = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : NULL;

            // Vérification de l'adresse e-mail
            if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
                $error_message = "L'adresse e-mail n'est pas autorisée.";
            } else {
                // Liste des mots d'insultes
                $insultes = array(
                    "connard", "salaud", "enculé", "pute", "bâtard", "merde", "fils de pute", "enculer", 
                    "putain", "connasse", "salopard", "idiot", "crétin", "débile", "taré", "bordel", 
                    "va te faire foutre", "salope", "clochard", "sale chien", "fils de chien", "branleur", 
                    "connasse", "cogneur", "idiot", "gros con", "débile", "teubé", "tête de noeud", "sucer", 
                    "suceur", "salaud de merde", "gros con", "batard", "enculé de ta mère", "pédé", "salaud", 
                    "salop", "conne", "grosse salope", "foutre", "c'est de la merde", "saloperie", "enculé", "sucer la bite", 
                    "baiser", "bite", "cul", "sexe", "foutre", "vagin", "pénis", "masturbation", "sucer", 
                    "sucer la bite", "sucez", "putes", "sucer mon doigt", "conne", "grosse bite", "gros con", 
                    "suceur de bite", "putes", "gros sexe", "salope", "sucer", "sexe oral", "bite de merde", "foutre de merde", 
                    "nègre", "sauvage", "sale arabe", "sale juif", "chink", "gook", "fucking indian", "chien jaune", 
                    "nazi", "boche", "sale gitane", "sale rom", "race inférieure", "fils de juif", "négro", "bougnoule", 
                    "pédé", "tapette", "gonzesse", "homo de merde", "fils de pute gay", "lesbienne de merde", "homo", "bi de merde", 
                    "homo sale", "déviant", "sodomite", "salop de pédé", "pute gay", "sodomite de merde", 
                    "salope", "connasse", "pouffiasse", "trou du cul", "pute", "grosse conne", "bitch", "femelle", 
                    "sale pétasse", "sale pute", "déviante", "hystérique", "sale blonde", "vacharde", "pute de merde", 
                    "grosse vache", "grosse salope", "ménagère de merde", 
                    "va crever", "crève", "va te faire foutre", "tu vas mourir", "je vais te tuer", "je vais te défoncer", 
                    "va te faire enculer", "enculé", "je vais te casser la gueule", "sale con", "je vais te foutre une raclée", 
                    "clochard", "pauvre merde", "mendiant", "sac à merde", "lèche-bottes", "gros nul", "loser", 
                    "perdant", "t'es qu'un clochard", "fils de pauvre", "pauvre type", "salaud de riche", "baltringue"
                );

                // Vérification des insultes dans le message
                foreach ($insultes as $insulte) {
                    if (stripos($msg, $insulte) !== false) {
                        $error_message = "Votre message contient des mots interdits.";
                        break;
                    }
                }

                // Vérification de caractères bizarres
                if (preg_match('/[^a-zA-Z0-9_éèêàâäîïôöûüç]/', $user)) {
					$error_message = "Le nom d'utilisateur contient des caractères non autorisés.";
				} else {
                    if (empty($error_message)) {
                        // Ajout dans la base de données
                        $create_user = $bdd->prepare('INSERT INTO users(username) VALUES(:username)');
                        $create_user->execute(array('username' => $user));

                        $users = $bdd->query("SELECT * FROM users WHERE username='" . $user . "'");
                        $fetch_user = $users->fetch();
                        $user_id = $fetch_user["user_id"];

                        $timestamp = time();

                        $message = $bdd->prepare('INSERT INTO chat(user_id, message, timestamp) VALUES(:user_id, :message, :timestamp)');
                        $message->execute(array('user_id' => $user_id, 'message' => $msg, 'timestamp' => $timestamp));

                        if ($message->rowCount() > 0) {
                            echo "<div class='alert alert-success text-center mt-3' role='alert'>Le formulaire a été soumis avec succès.</div>";
                        } else {
                            $error_message = "Une erreur s'est produite lors de l'enregistrement du message.";
                        }
                    }
                }
            }
        }
    }
    ?>

    <div class="chat">
		<?php if ($error_message): ?>
            <div class="alert alert-danger text-center mt-3" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
		
        <div class="messages">
            <?php
            // Affichage des messages existants
            $messages = $bdd->query("SELECT users.username, chat.message, chat.timestamp FROM chat JOIN users ON chat.user_id = users.user_id ORDER BY chat.timestamp DESC");
            while ($msg = $messages->fetch()) {
                echo "<div><strong>" . htmlspecialchars($msg['username']) . " :</strong> " . nl2br(htmlspecialchars($msg['message'])) . "</div>";
            }
            ?>
        </div>      

        <!-- Affichage du formulaire -->
        <div class="jumbotron" id="identifiants">
            <form action="index.php" method="post" name="formChat">
                <label for="user">Utilisateur</label><br/>
                <input type="text" class="form-control" id="username" name="username" placeholder="Entrez votre nom d'utilisateur" value="<?php echo isset($user) ? htmlspecialchars($user) : ''; ?>"><br>
                <label for="message">Message</label><br/>
                <textarea class="entry form-control" id="message" name="message" placeholder="Entrez votre message"><?php echo isset($msg) ? htmlspecialchars($msg) : ''; ?></textarea><br/><br/>
                <input type="submit" id="soumission" class="btn btn-primary" value="Envoyer">
            </form>
        </div>
    </div>

    <div style="margin-bottom:40px;">
        <p style="text-align:center;color:white;">
            <a style="text-decoration:none;color:white;" href="https://gabriel-cassano.com">Website</a>
        </p>
    </div>
</body>
</html>
