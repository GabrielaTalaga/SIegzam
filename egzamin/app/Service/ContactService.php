<?php
namespace App\Service;

use App\Entity\Contact;
use App\Repository\ContactRepository;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Serwis do obsługi logiki.
 */
class ContactService
{
    private ContactRepository $contactRepository;
    private ValidatorInterface $validator;

    /**
     * ContactService constructor.
     *
     * @param ContactRepository $contactRepository
     * @param ValidatorInterface $validator
     */
    public function __construct(ContactRepository $contactRepository, ValidatorInterface $validator)
    {
        $this->contactRepository = $contactRepository;
        $this->validator = $validator;
    }

    /**
     * Zapisuje kontakt w bazie danych po uprzedniej walidacji.
     *
     * @param Contact $contact
     * @throws \Exception
     */
    public function saveContact(Contact $contact): void
    {
        // Walidacja danych kontaktu
        $errors = $this->validator->validate($contact);

        if (count($errors) > 0) {
            throw new \Exception('contact.validation_failed');
        }

        // Zapis do bazy
        $this->contactRepository->save($contact, true);
    }
}
