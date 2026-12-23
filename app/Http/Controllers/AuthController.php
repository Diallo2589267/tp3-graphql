<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Repository\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{

    private UserRepositoryInterface $userRepository;

    public function __construct(
        UserRepositoryInterface $userRepository
    ) {
        $this->userRepository = $userRepository;
    }



    // Source : Cours OpenAPI / Swagger - Exemple OA\Post

    #[OA\Post(
        path: "/api/signup",
        summary: "Inscription d'un utilisateur",
        tags: ["Authentification"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    required: [
                        "first_name",
                        "last_name",
                        "email",
                        "login",
                        "password",
                        "password_confirmation"
                    ],
                    properties: [
                        new OA\Property(
                            property: "first_name",
                            type: "string",
                            example: "Jean"
                        ),
                        new OA\Property(
                            property: "last_name",
                            type: "string",
                            example: "Dupont"
                        ),
                        new OA\Property(
                            property: "phone",
                            type: "string",
                            example: "4185550123"
                        ),
                        new OA\Property(
                            property: "email",
                            type: "string",
                            example: "jean.dupont@example.com"
                        ),
                        new OA\Property(
                            property: "login",
                            type: "string",
                            example: "jeandupont"
                        ),
                        new OA\Property(
                            property: "password",
                            type: "string",
                            example: "Password123"
                        ),
                        new OA\Property(
                            property: "password_confirmation",
                            type: "string",
                            example: "Password123"
                        )
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(
                response: "201",
                description: "Utilisateur créé avec succès"
            ),
            new OA\Response(
                response: "422",
                description: "Données invalides"
            ),
            new OA\Response(
                response: "429",
                description: "Trop de tentatives"
            )
        ]
    )]

    //SOURCE: Documentation officielle Laravel
 public function register(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:13',
        'email' => 'required|email|max:255|unique:users,email',
        'login' => 'required|string|max:255|unique:users,login',
        'password' => [
            'required',
            'confirmed',
            Password::min(10)->letters()->numbers()
        ]
    ]);

    // Hachage du mot de passe
    $validated['password'] = bcrypt($validated['password']);

    // Attribution automatique du rôle utilisateur
    $validated['role_id'] = 1;

    // Enregistrement via le repository
    $user = $this->userRepository->create($validated);

    return response()->json($user, 201);
}

    // Source : Cours OpenAPI / Swagger - Exemple OA\Post

    #[OA\Post(
        path: "/api/signin",
        summary: "Connexion d'un utilisateur",
        tags: ["Authentification"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    required: ["login", "password"],
                    properties: [
                        new OA\Property(
                            property: "login",
                            type: "string",
                            example: "jeandupont"
                        ),
                        new OA\Property(
                            property: "password",
                            type: "string",
                            example: "Password123"
                        )
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(
                response: "200",
                description: "Connexion réussie, token généré"
            ),
            new OA\Response(
                response: "401",
                description: "Identifiants incorrects"
            ),
            new OA\Response(
                response: "422",
                description: "Données invalides"
            ),
            new OA\Response(
                response: "429",
                description: "Trop de tentatives"
            )
        ]
    )]

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = $this->userRepository->findByLogin($validated['login']);

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Identifiants incorrects.'
            ], 401);
        }

        $token = $user->createToken('auth_token');

        return response()->json([
            'token' => $token->plainTextToken
        ], 200);
    }
    // Source : Cours OpenAPI / Swagger - Exemple OA\Get

    #[OA\Get(
        path: "/api/me",
        summary: "Afficher les informations de l'utilisateur connecté",
        tags: ["Authentification"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: "200",
                description: "Informations de l'utilisateur"
            ),
            new OA\Response(
                response: "401",
                description: "Utilisateur non authentifié"
            ),
            new OA\Response(
                response: "429",
                description: "Trop de tentatives"
            )
        ]
    )]
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json($user, 200);
    }

    // Source : Cours OpenAPI / Swagger - Exemple OA\Post

    #[OA\Post(
        path: "/api/refresh",
        summary: "Renouveler le token d'authentification",
        tags: ["Authentification"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: "200",
                description: "Nouveau token généré avec succès"
            ),
            new OA\Response(
                response: "401",
                description: "Utilisateur non authentifié"
            ),
            new OA\Response(
                response: "429",
                description: "Trop de tentatives"
            )
        ]
    )]

    //Référence-cours Laravel – Sanctum.
    public function refresh(Request $request)
    {
        // Récupération de l'utilisateur connecté
        $user = $request->user();

        // Suppression du token actuellement utilisé
        $user->currentAccessToken()->delete();

        // Génération d'un nouveau token
        $token = $user->createToken('auth_token');

        // Retour du nouveau token
        return response()->json([
            'token' => $token->plainTextToken
        ], 200);
    }

    // Source : Cours OpenAPI / Swagger - Exemple OA\Post

    #[OA\Post(
        path: "/api/signout",
        summary: "Déconnecter un utilisateur",
        tags: ["Authentification"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: "204",
                description: "Déconnexion réussie"
            ),
            new OA\Response(
                response: "401",
                description: "Utilisateur non authentifié"
            ),
            new OA\Response(
                response: "429",
                description: "Trop de tentatives"
            )
        ]
    )]

    //Référence-cours Laravel – Sanctum, PAGE 16
    public function logout(Request $request)
    {
        // Récupération de l'utilisateur connecté
        $user = $request->user();

        // Suppression de tous les tokens de l'utilisateur
        $user->tokens()->delete();

        // Retour d'une réponse sans contenu
        return response()->noContent();
    }


    #[OA\Put(
        path: "/api/user/password",
        summary: "Modifier le mot de passe de l'utilisateur connecté",
        description: "Permet à un utilisateur authentifié de modifier son propre mot de passe. La confirmation du nouveau mot de passe est obligatoire.",
        tags: ["Authentification"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["password", "password_confirmation"],
                properties: [
                    new OA\Property(
                        property: "password",
                        type: "string",
                        example: "NouveauMotDePasse123",
                        description: "Nouveau mot de passe (minimum 10 caractères, lettres et chiffres)"
                    ),
                    new OA\Property(
                        property: "password_confirmation",
                        type: "string",
                        example: "NouveauMotDePasse123",
                        description: "Confirmation du nouveau mot de passe"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: "200",
                description: "Mot de passe modifié avec succès"
            ),
            new OA\Response(
                response: "401",
                description: "Utilisateur non authentifié"
            ),
            new OA\Response(
                response: "422",
                description: "Données invalides ou confirmation du mot de passe incorrecte"
            ),
            new OA\Response(
                response: "500",
                description: "Erreur lors de la modification du mot de passe"
            ),
            new OA\Response(
                response: "429",
                description: "Trop de tentatives"
            )
        ]
    )]
    // modification du mot de passe de l'utilisateur connecté
    public function updatePassword(Request $request): JsonResponse
    {
        // Récupérer l'utilisateur authentifié
        $user = $request->user();

        // Valider le nouveau mot de passe
      $data = $request->validate([
    'password' => [
        'required',
        'confirmed',
        Password::min(10)->letters()->numbers()
    ]
]);

        // Hasher le nouveau mot de passe
        $password = Hash::make($data['password']);

        // Modifier le mot de passe
        $updated = $this->userRepository->updatePassword(
            $user,
            $password
        );

        if (!$updated) {
            return response()->json([
                'message' => 'Erreur lors de la modification du mot de passe'
            ], 500);
        }

        return response()->json([
            'message' => 'Mot de passe modifié avec succès'
        ], 200);
    }
}
