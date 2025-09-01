<?php
namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Service\ContactService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Kontroler do obsługi operacji na kontaktach.
 */
class ContactController extends AbstractController
{
    private ContactService $contactService;

    /**
     * ContactController constructor.
     *
     * @param ContactService $contactService
     */
    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Edycja kontaktu
     *
     * @Route("/contact/edit/{id}", name="contact_edit")
     *
     * @param Contact $contact
     * @param Request $request
     * @return RedirectResponse
     */
    public function edit(Contact $contact, Request $request): RedirectResponse
    {
        // Formularz edycji kontaktu
        $form = $this->createForm(ContactType::class, $contact);

        // Obsługuje formularz
        $form->handleRequest($request);

        // Jeśli formularz został przesłany i jest poprawny
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Zapisujemy kontakt
                $this->contactService->saveContact($contact);

                // Ustawiamy komunikat o powodzeniu
                $this->addFlash('success', 'contact.edit_successful');

                // Przekierowanie do podglądu kontaktu
                return $this->redirectToRoute('contact_view', ['id' => $contact->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'contact.validation_failed');
            }
        }

        // Renderujemy formularz w widoku
        return $this->render('contact/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * Podgląd kontaktu
     *
     * @Route("/contact/view/{id}", name="contact_view")
     *
     * @param Contact $contact
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function view(Contact $contact)
    {
        return $this->render('contact/view.html.twig', [
            'contact' => $contact,
        ]);
    }
}
