<?php
namespace App\Service;


use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;


class SendMailService
{
    private MailerInterface $mailer;

  
    public function __construct(MailerInterface $mailer)
    {
        $this->mailer = $mailer;
    }

    
    public function send(
        string $from,
        string $to,
        string $subject,
        string $template,
        array $context
    ): void {
        $email = (new TemplatedEmail())
            ->from($from)
            ->to($to)
            ->subject($subject)
            ->htmlTemplate("emails/$template.html.twig") 
            ->context($context);

        $this->mailer->send($email);
    }

    /**
     * 20. Envoie un e-mail de notification de connexion
     */
    public function dire_bonjour(string $userEmail): void
    {
        $this->send(
            'security@monsite.net',
            $userEmail,
            'Alerte de connexion',
            'login_notification', 
            [
                'email_utilisateur' => $userEmail
            ]
        );
    }
}