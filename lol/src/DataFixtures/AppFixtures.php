<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\People;
use App\Entity\Orders;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $book1 = new Book();
        $book1->setName('Очень классная книга(скидка)');
        $book1->setPice(999);
        $manager->persist($book1);


        $book2 = new Book();
        $book2->setName('Манга по берсерку Том 1');
        $book2->setPice(666);
        $manager->persist($book2);

        $book3 = new Book();
        $book3->setName('Сумерки');
        $book3->setPice(100000);
        $manager->persist($book3);

        $book4= new Book();
        $book4->setName('Столько это сколько?');
        $book4->setPice(1000000);
        $manager->persist($book4);

        $people1 = new People();
        $people1->setName('Максимова Мария Дмитриевна');
        $people1->setEmale('iloveJasperforever@gmail.com');
        $manager->persist($people1);

        $people2 = new People();
        $people2->setName('Половников Тимофей Дмитриевич');
        $people2->setEmale('lelelele@gmail.com');
        $manager->persist($people2);

        $people3 = new People();
        $people3->setName('Смышляев Даниил Александрович');
        $people3->setEmale('lalalala@gmail.com');
        $manager->persist($people3);


        $order1 = new Orders();
        $order1->setPeople($people1);
        $manager->persist($order1);

        $order2 = new Orders();
        $order2->setPeople($people2);
        $manager->persist($order2);

        $order3 = new Orders();
        $order3->setPeople($people3);
        $manager->persist($order3);

        $order4 = new Orders();
        $order4->setPeople($people1);
        $manager->persist($order4);

        $book1->setOrders($order1);
        $book2->setOrders($order2);
        $book3->setOrders($order1);
        $book4->setOrders($order3);

        $manager->flush();
    }
}
