<?php
namespace App\Repository;

use App\Entity\Contact;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repozytorium dla encji Contact.
 */
class ContactRepository extends ServiceEntityRepository
{
    /**
     * ContactRepository constructor.
     *
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contact::class);
    }

    /**
     * Zapisuje kontakt w bazie danych.
     *
     * @param Contact $contact
     * @param bool $flush
     */
    public function save(Contact $contact, bool $flush = false): void
    {
        $this->_em->persist($contact);

        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * Znajduje kontakt na podstawie jego ID.
     *
     * @param int $id
     * @return Contact|null
     */
    public function findOneById(int $id): ?Contact
    {
        return $this->find($id);
    }
}
