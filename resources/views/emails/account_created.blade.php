<!-- resources/views/emails/account_created.blade.php -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compte créé</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 20px;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Bienvenue, {{ $user->name }}</h2>
    </div>

    <div class="content">
        <p>Bonjour {{ $user->name }},</p>
        <p>Nous sommes heureux de vous informer que votre compte a été créé avec succès.</p>
        <p>Vous pouvez maintenant vous connecter à notre application avec vos identifiants.</p>
        <p>Merci de faire partie de notre communauté.</p>
    </div>

    <div class="footer">
        <p>Si vous avez des questions, n'hésitez pas à nous contacter à <a href="mailto:support@exemple.com">support@exemple.com</a>.</p>
    </div>
</div>

</body>
</html>
