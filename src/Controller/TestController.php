<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestController extends AbstractController
{
    #[Route('/test', name: 'app_test')]
    public function index(): Response
    {
        return $this->render('test/index.html.twig', [
            'controller_name' => 'TestController',
        ]);
    }
    #[Route('/authorName/{name}',name:'showAuthor')]
    public function showAuthor($name){
        return $this->render('test/show.html.twig',['nom'=>$name]);
    }
    #[Route('/afficher',name:'afficher')]
    public function Afficher(){
        return new Response('Hello');
    }
    #[Route('/authors', name: 'listAuthors')]
    public function listAuthors(): Response
    {
        $authors = [
            [
                'id' => 1,
                'picture' => 'assets/images/Victor-Hugo.jpg',
                'username' => 'Victor Hugo',
                'email' => 'victor.hugo@gmail.com',
                'nb_books' => 100,
            ],
            [
                'id' => 2,
                'picture' => 'assests/images/william-shakespeare.jpg',
                'username' => 'William Shakespeare',
                'email' => 'william.shakespeare@gmail.com',
                'nb_books' => 200,
            ],
            [
                'id' => 3,
                'picture' => 'assests/images/Taha_Hussein.jpg',
                'username' => 'Taha Hussein',
                'email' => 'taha.hussein@gmail.com',
                'nb_books' => 300,
            ],
        ];

        return $this->render('test/listAuthors.html.twig', [
            'authors' => $authors,
        ]);
    }

}
