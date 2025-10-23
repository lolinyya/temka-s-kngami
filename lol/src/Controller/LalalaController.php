<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Orders;
use App\Entity\People;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LalalaController extends AbstractController
{
    #[Route('/lalala', name: 'lalala')]
    public function index(EntityManagerInterface $em): Response
    {
       
        $userWithOrderCount = $em->getRepository(People::class)
            ->createQueryBuilder('p')
            ->select('p.name', 'p.emale as email', 'COUNT(o.id) as orderCount')
            ->leftJoin('p.Orders', 'o')  
            ->groupBy('p.id')
            ->getQuery()
            ->getResult();
 
        $orderWithTotals = $em->getRepository(Orders::class)
            ->createQueryBuilder('o')
            ->select('o.id', 'p.name as peopleName', 'SUM(b.pice) as total')  
            ->join('o.people', 'p')
            ->join('o.books', 'b')  
            ->groupBy('o.id')
            ->getQuery()
            ->getResult();
 
        $topCustomers = $em->getRepository(People::class)
            ->createQueryBuilder('p')
            ->select('p.name', 'p.emale as email', 'SUM(b.pice) as totalSpent')
            ->join('p.Orders', 'o')  
            ->join('o.books', 'b')  
            ->groupBy('p.id')
            ->orderBy('totalSpent', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();
 
        $averageSum = $em->getRepository(Orders::class)
            ->createQueryBuilder('o')
            ->select('AVG(b.pice) as avgValue')
            ->join('o.books', 'b')  
            ->getQuery()
            ->getSingleScalarResult();
 
        $morePiceBook = $em->getRepository(Book::class)
            ->createQueryBuilder('b')
            ->select('b.pice', 'b.name')
            ->orderBy('b.pice', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        return $this->render('lalala/index.html.twig',  [
            'userWithOrderCount' => $userWithOrderCount,
            'orderWithTotals' => $orderWithTotals,
            'topCustomers' => $topCustomers,
            'averageSum' => $averageSum,
            'morePiceBook' => $morePiceBook
        ]);
    }
}