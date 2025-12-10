<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Customer;
use App\Entity\Order;
use App\Entity\Car;

class AutoSalonController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/fzadanie', name: 'fzadanie')]
    public function fzadanie(): Response
    {
        // 1. Список людей и количество покупок
        $query = $this->entityManager->createQuery(
            'SELECT c.name, COUNT(o.id) AS purchase_count              FROM App\Entity\Customer c              LEFT JOIN c.orders o              GROUP BY c.id              ORDER BY purchase_count DESC'
        );
        $result1 = $query->getResult();

       
        // Возврат результатов, например, в JSON
       
        return $this->render('carsauto/thirst.html.twig', [
            'orders' => $result1,
        ]);
    }
    #[Route('/twozadanie', name: 'twozadanie')]
    public function twozadanie(): Response
    {
        $query = $this->entityManager->createQuery(
            'SELECT o.id, c.name, o.orderDate, o.totalAmount
             FROM App\Entity\Order o
             JOIN App\Entity\Customer c WITH o.customer = c.id
             ORDER BY o.orderDate DESC'
        );
        $result2 = $query->getResult();

       
        // Возврат результатов, например, в JSON
        
        return $this->render('carsauto/allorders.html.twig', [
            'orders' => $result2,
        ]);
    }
    #[Route('/threezad', name: 'threezad')]
    public function threezad(): Response
    {
        $query = $this->entityManager->createQuery(
            'SELECT c.name, SUM(o.totalAmount) AS total_spent
             FROM App\Entity\Customer c
             JOIN App\Entity\Order o WITH c.id = o.customer
             GROUP BY c.id
             ORDER BY total_spent DESC'
        )->setMaxResults(3);
        $result3 = $query->getResult();

       
        // Возврат результатов, например, в JSON
        return $this->render('carsauto/threecli.html.twig', [
            'orders' => $result3,
        ]);
    }
    #[Route('/fourtask', name: 'fourtask')]
    public function fourtask(): Response
    {
        $query = $this->entityManager->createQuery(
            'SELECT AVG(o.totalAmount) AS average_purchase_amount
             FROM App\Entity\Order o'
        );
        $result4 = $query->getSingleResult();

       
        // Возврат результатов, например, в JSON
        return $this->render('carsauto/avg.html.twig', [
            'orders' => $result4,
        ]);
    }


    #[Route('/fivetask', name: 'fivetask')]
    public function fivetask(): Response
    {
        $query = $this->entityManager->createQuery(
            'SELECT c.model, c.price
             FROM App\Entity\Car c
             ORDER BY c.price DESC'
        )->setMaxResults(1);
        $result5 = $query->getSingleResult();

       
        // Возврат результатов, например, в JSON
         return $this->render('carsauto/exp.html.twig', [
            'orders' => $result5,
        ]);
    }
}
