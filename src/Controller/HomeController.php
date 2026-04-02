<?php
// src/Controller/HomeController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\AappmaRepository;
use Doctrine\ORM\EntityManagerInterface; // N'oubliez pas d'ajouter cette ligne
use App\Entity\Aappma; // Ajoutez ceci si ce n'est pas déjà fait
use App\Form\AappmaType; // Ajoutez ceci si ce n'est pas déjà fait
use App\Repository\ArticleRepository; // Assurez-vous d'avoir la bonne classe ici
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class HomeController extends AbstractController
{
     #[Route('/', name: 'home')]
    public function index(AappmaRepository $aappmaRepository, ArticleRepository $articleRepository)
    {
        // Récupérez votre AAPPMA comme nécessaire
        $aappma = $aappmaRepository->findOneBy([]);

        // Récupérez les trois derniers articles
        $latestArticles = $articleRepository->findLatestThree();
        $carouselImages = [
            ['path' => 'images/accueil1.jpg', 'alt' => 'Slide 1'],
            ['path' => 'images/stop.jpg', 'alt' => 'Slide 2'],
            ['path' => 'images/accueil3.jpg', 'alt' => 'Slide 3'],
        ];
    
        return $this->render('home/index.html.twig', [
            'aappma' => $aappma,
            'latestArticles' => $latestArticles,
            'carouselImages' => $carouselImages,

        ]);
    }
    
 /**
 * @Route("/edit-aappma", name="edit_aappma")
 * @IsGranted("ROLE_USER")
 */
    public function editAappma(Request $request, EntityManagerInterface $entityManager)
    {
        $aappma = $entityManager->getRepository(Aappma::class)->findOneBy([]);

        if (!$aappma) {
            $aappma = new Aappma();
        }

        $form = $this->createForm(AappmaType::class, $aappma);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($aappma);
            $entityManager->flush();

            $this->addFlash('success', 'AAPPMA updated successfully!');

            return $this->redirectToRoute('home');
        }

        return $this->render('home/edit_aappma.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}