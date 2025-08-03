<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire TP N°1</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }
        
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #34495e;
        }
        
        input[type="text"],
        input[type="password"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        
       
        
        .checkbox-group {
            display: flex;  
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
        }
        
        .checkbox-item input {
            margin-right: 8px;
        }
        
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin: 30px auto 0;
            transition: background-color 0.3s;
        }
        
        
        .required::after {
            content: " *";
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Informations Personnelles</h1>
        <form id="monForm" action="tr.php" method="POST">
            <div class="form-group">
                <label for="nom" class="required">Nom</label>
                <input type="text" id="nom" name="nom">
            </div>
            
            <div class="form-group">
                <label for="password" class="required">Mot de passe</label>
                <input type="password" id="password" name="password">
            </div>
            
            <div class="form-group">
                <label for="birthdate" class="required">Date de naissance</label>
                <input type="date" id="birthdate" name="birthdate">
            </div>
            
            <div class="form-group">
                <label for="message" class="required">Message</label>
                <textarea id="message" name="message" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label for="pays" class="required">Pays</label>
                <select id="pays" name="pays">
                    <option value="">-- Sélectionnez un pays --</option>
                    <option value="France">France</option>
                    <option value="Canada">Canada</option>
                    <option value="Belgique">Belgique</option>
                    <option value="Suisse">Suisse</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="required">Langues parlées</label>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" id="fr" name="langues[]" value="Français">
                        <label for="fr">Français</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="en" name="langues[]" value="Anglais">
                        <label for="en">Anglais</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="es" name="langues[]" value="Espagnol">
                        <label for="es">Espagnol</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="de" name="langues[]" value="Allemand">
                        <label for="de">Allemand</label>
                    </div>
                </div>
            </div>
            
            <input type="hidden" name="id_utilisateur" value="12345ABC">
            
            <button type="submit">Soumettre</button>
        </form>
    </div>

    <script>
        document.getElementById('monForm').addEventListener('submit', function(e) {
            let isValid = true;
            const today = new Date();

            const nom = document.getElementById('nom').value.trim();
            if (nom === '') {
                alert('Le nom est obligatoire');
                isValid = false;
            }
            
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                alert('Le mot de passe doit contenir au moins 6 caractères');
                isValid = false;
            }
            
            const birthdate = document.getElementById('birthdate').value;
            if (birthdate === '') {
                alert('La date de naissance est obligatoire');
                isValid = false;
            } else {
                const birthDate = new Date(birthdate);
                const age = today.getFullYear() - birthDate.getFullYear();  
                if (age < 18) {
                    alert('Vous devez avoir au moins 18 ans');
                    isValid = false;
                }
            }
            
            const pays = document.getElementById('pays').value;
            if (pays === '') {
                alert('Veuillez sélectionner un pays');
                isValid = false;
            }
            
            const langues = document.querySelectorAll('input[name="langues[]"]:checked');
            if (langues.length === 0) {
                alert('Veuillez sélectionner au moins une langue');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>