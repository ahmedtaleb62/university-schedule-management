<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - OneSchool</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .input-field:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }
    </style>
</head>
<body class="login-container min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- En-tête -->
        <div class="bg-indigo-600 py-6 px-8 text-center">
            <h2 class="text-2xl font-bold text-white">
                <i class="fas fa-graduation-cap mr-2"></i> Connexion PolyTéchnologies
            </h2>
            @if (session('status'))
            <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('status') }}
            </div>
            @endif
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('login') }}" class="p-8">
            @csrf

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-envelope mr-2 text-indigo-600"></i> Adresse Email
                </label>
                <input id="email" name="email" type="email"
                       class="input-field w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="votre@email.com">
                @if ($errors->has('email'))
                <p class="text-red-500 text-sm mt-1">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $errors->first('email') }}
                </p>
                @endif
            </div>

            <!-- Mot de passe -->
            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-lock mr-2 text-indigo-600"></i> Mot de passe
                </label>
                <input id="password" name="password" type="password"
                       class="input-field w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200"
                       required
                       placeholder="••••••••">
                @if ($errors->has('password'))
                <p class="text-red-500 text-sm mt-1">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $errors->first('password') }}
                </p>
                @endif
            </div>

            <!-- Se souvenir de moi -->
            <div class="flex items-center mb-6">
                <input id="remember_me" name="remember" type="checkbox"
                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                    Se souvenir de moi
                </label>
            </div>

            <!-- Bouton de connexion -->
            <button type="submit"
                    class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg hover:bg-indigo-700 transition duration-200 flex items-center justify-center">
                <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
            </button>

            <!-- Liens utiles -->
            <div class="mt-6 text-center">
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">
                    <i class="fas fa-key mr-1"></i> Mot de passe oublié ?
                </a>
                @endif
            </div>
        </form>

        <!-- Pied de page -->
        <div class="bg-gray-50 px-8 py-4 text-center border-t">
            <p class="text-gray-600 text-sm">
                Pas encore de compte ? <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">S'inscrire</a>
            </p>
        </div>
    </div>
</body>
</html>
