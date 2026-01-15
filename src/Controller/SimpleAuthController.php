<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SimpleAuthController extends AbstractController
{
    #[Route('/login', name: 'login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Si déjà connecté, redirige
        if ($this->getUser()) {
            return $this->redirectToRoute('home');
        }
        
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();
        
        // Page HTML simple
        $html = <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <title>Login Test</title>
            <style>
                body { font-family: Arial; padding: 40px; }
                input { padding: 10px; margin: 5px; display: block; width: 200px; }
                button { padding: 10px 20px; background: #007bff; color: white; border: none; }
                .error { color: red; background: #ffe6e6; padding: 10px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <h1>🔐 TEST LOGIN</h1>
            
            {% if error %}
            <div class="error">ERREUR: {{ error.messageKey }}</div>
            {% endif %}
            
            <form method="post" action="/login">
                <input type="text" name="_username" value="admin" placeholder="admin">
                <input type="password" name="_password" value="password123" placeholder="password123">
                <button type="submit">CONNEXION TEST</button>
            </form>
            
            <div style="margin-top: 30px; padding: 20px; background: #f0f0f0;">
                <h3>Identifiants PRÉ-REMPLIS :</h3>
                <p>Utilisateur: <strong>admin</strong></p>
                <p>Mot de passe: <strong>password123</strong></p>
                <p><em>Clique simplement sur "CONNEXION TEST"</em></p>
            </div>
        </body>
        </html>
        HTML;
        
        // Remplace le placeholder d'erreur
        if ($error) {
            $html = str_replace('{% if error %}', '', $html);
            $html = str_replace('{% endif %}', '', $html);
            $html = str_replace('{{ error.messageKey }}', $error->getMessageKey(), $html);
        } else {
            $html = preg_replace('/\{% if error %\}.*\{% endif %\}/s', '', $html);
        }
        
        return new Response($html);
    }
    
    #[Route('/logout', name: 'logout')]
    public function logout(): void
    {
        throw new \Exception('Cette méthode ne devrait jamais être appelée');
    }
    
    #[Route('/home', name: 'home')]
    public function home(): Response
    {
        // Page protégée
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        return new Response(
            '<h1>✅ SUCCÈS ! Tu es connecté.</h1>' .
            '<p>Utilisateur: ' . $this->getUser()->getUserIdentifier() . '</p>' .
            '<p>Rôles: ' . implode(', ', $this->getUser()->getRoles()) . '</p>' .
            '<a href="/logout">Déconnexion</a>'
        );
    }
    
    #[Route('/', name: 'public')]
    public function public(): Response
    {
        return new Response(
            '<h1>Page Publique</h1>' .
            '<p><a href="/login">Aller à la page de login</a></p>'
        );
    }
}