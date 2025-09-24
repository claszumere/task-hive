<?php

namespace App\Controller;

use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class SiteController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('site/index.html.twig');
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        return $this->render('site/about.html.twig');
    }

    #[Route('/services', name: 'services')]
    public function services(): Response
    {
        return $this->render('site/services.html.twig');
    }

    #[Route('/market', name: 'market')]
    public function market(): Response
    {
        return $this->render('site/market.html.twig');
    }

    #[Route('/revenue', name: 'revenue')]
    public function revenue(): Response
    {
        return $this->render('site/revenue.html.twig');
    }

    #[Route('/edge', name: 'edge')]
    public function edge(): Response
    {
        return $this->render('site/edge.html.twig');
    }

    #[Route('/contact', name: 'contact')]
    public function contact(Request $request, MailerInterface $mailer): Response
    {
        // 1. Create the form object
        $form = $this->createForm(ContactType::class);

        // 2. Handle request (check POST submission)
        $form->handleRequest($request);

        // 3. If form is submitted and valid
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            // Prepare email
            $email = (new Email())
                ->from($data['email'])
                ->to('yourcompany@example.com')   // TODO: Replace with your real email
                ->subject('New Contact from TaskHive!')
                ->text(
                    "Name: {$data['name']}\nEmail: {$data['email']}\n\nMessage:\n{$data['message']}"
                );

            // Send email
            $mailer->send($email);

            // Add success flash message
            $this->addFlash('success', 'Your message has been sent!');

            // Redirect to avoid resubmission
            return $this->redirectToRoute('contact');
        }

        // Render template
        return $this->render('site/contact.html.twig', [
            'contactForm' => $form->createView(),
        ]);
    }
}