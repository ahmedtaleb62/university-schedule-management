
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Enseignant</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            background-image: linear-gradient(to right, #f5f7fa, #e4e8f0);
        }
        .register-container {
            max-width: 600px;
            margin: 50px auto;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .register-header {
            background: #3f51b5;
            color: white;
            padding: 25px;
            text-align: center;
        }
        .register-body {
            padding: 30px;
            background: white;
        }
        .form-icon {
            position: absolute;
            z-index: 2;
            display: block;
            width: 2.375rem;
            height: 2.375rem;
            line-height: 2.375rem;
            text-align: center;
            pointer-events: none;
            color: #aaa;
        }
        .input-icon {
            padding-left: 2.375rem;
        }
        .btn-register {
            background: #3f51b5;
            border: none;
            padding: 10px 30px;
            font-weight: 600;
        }
        .btn-register:hover {
            background: #334296;
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="register-header">
                <h2><i class="fas fa-chalkboard-teacher me-2"></i>Inscription Enseignant</h2>
            </div>

            <div class="register-body">
                <form action="{{ route('enseignant.register') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Nom complet -->
                    <div class="mb-4 position-relative">
                        <label for="nom" class="form-label fw-bold">Nom Complet</label>
                        <i class="fas fa-user form-icon"></i>
                        <input type="text" class="form-control input-icon" id="nom" name="nom"
                               placeholder="Votre nom complet" value="{{ old('nom') }}" required>
                    </div>

                    <!-- Spécialité -->
                    <div class="mb-4">
                        <label for="specialite" class="form-label fw-bold">Spécialité</label>
                        <input type="text" class="form-control" id="specialite" name="specialite"
                               placeholder="Votre domaine de spécialité" value="{{ old('specialite') }}" required>
                    </div>

                    <!-- Numéro de téléphone -->
                    <div class="mb-4 position-relative">
                        <label for="phone" class="form-label fw-bold">Votre email</label>
                        <i class="fas fa-phone form-icon"></i>
                        <input type="email" class="form-control input-icon" id="phone" name="email"
                               placeholder="Votre numéro de téléphone" value="{{ old('email') }}" required>
                        <small class="text-muted">Ce email sera utilisé pour votre connexion</small>
                    </div>

                    <!-- À propos -->
                    <div class="mb-4">
                        <label for="about" class="form-label fw-bold">À propos de vous</label>
                        <textarea class="form-control" id="about" name="about" rows="3"
                                  placeholder="Décrivez votre parcours et expérience">{{ old('about') }}</textarea>
                    </div>

                    <!-- Photo de profil -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Photo de profil</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>

                    <!-- Mot de passe -->
                    <div class="mb-4 position-relative">
                        <label for="password" class="form-label fw-bold">Mot de Passe</label>
                        <i class="fas fa-lock form-icon"></i>
                        <input type="password" class="form-control input-icon" id="password" name="password"
                               placeholder="Créez un mot de passe sécurisé" required>
                        <i class="password-toggle fas fa-eye" onclick="togglePassword()"></i>
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div class="mb-4 position-relative">
                        <label for="password_confirmation" class="form-label fw-bold">Confirmez le Mot de Passe</label>
                        <i class="fas fa-lock form-icon"></i>
                        <input type="password" class="form-control input-icon" id="password_confirmation"
                               name="password_confirmation" placeholder="Confirmez votre mot de passe" required>
                    </div>

                    <!-- Bouton d'inscription -->
                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-register py-2">
                            <i class="fas fa-user-plus me-2"></i>S'inscrire
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0">Déjà inscrit?
                        <a href="{{ route('index') }}" class="text-decoration-none fw-bold">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour la fonctionnalité d'affichage du mot de passe -->
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
