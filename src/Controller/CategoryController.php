<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use App\Repository\ArticleRepository;  // Ajoutez cette ligne
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Symfony\Component\HttpFoundation\RedirectResponse;

class CategoryController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/categories", name="category_index", methods={"GET"})
     */
    public function index(): Response
    {
        $categories = $this->entityManager->getRepository(Category::class)->findAll();

        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    /**
     * @Route("/category/{name}", name="category_show", methods={"GET"})
     */
    public function show(string $name, ArticleRepository $articleRepository): Response
{
    $category = $this->getDoctrine()->getRepository(Category::class)->findOneBy(['name' => $name]);

    if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    
    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cette article
    $articles = $articleRepository->findBy(['category' => $category]);
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

    /**
     * @Route("/category/new", name="category_new", methods={"GET","POST"})
     */
    public function new(Request $request): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($category);
            $this->entityManager->flush();

            return $this->redirectToRoute('category_index');
        }

        return $this->render('category/new.html.twig', [
            'category' => $category,
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/category/{id}/edit", name="category_edit", methods={"GET","POST"})
     * @ParamConverter("category", options={"id" = "id"})
     */
    public function edit(Request $request, Category $category): Response
    {
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            return $this->redirectToRoute('category_index');
        }

        return $this->render('category/edit.html.twig', [
            'category' => $category,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/category/{id}/delete', name: 'category_delete')]
    public function delete(Category $category): RedirectResponse
    {
        $this->entityManager->remove($category);
        $this->entityManager->flush();

        return $this->redirectToRoute('category_index');
    }

    private function getSpecificArticles(Category $category): array
    {
        // Implémentez ici la logique pour récupérer les deux articles spécifiques pour chaque catégorie.
        // Vous pouvez utiliser le repository ou d'autres moyens pour le faire.
        // Ici, je vais simplement renvoyer un tableau vide.
        return [];
    }
    
/**
 * @Route("/category/alevinage", name="category_alevinage", methods={"GET"})
 */
public function alevinage(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Alevinage';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

    if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}


/**
 * @Route("/category/ca", name="category_ca", methods={"GET"})
 */
public function ca(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Composition du CA';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

    if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/ag", name="category_ag", methods={"GET"})
 */
public function ag(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Assemblé Générale';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}


/**
 * @Route("/category/nettoyage_sites", name="category_nettoyage_sites", methods={"GET"})
 */
public function ns(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Nettoyage de Sites';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}


/**
 * @Route("/category/nettoyage_departement", name="category_nettoyage_departement", methods={"GET"})
 */
public function nd(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Nettoyage Département';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/info_parc, name="category_info_parc", methods={"GET"})
 */
public function ip(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Informations et Parcours';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/rsg", name="category_rsg", methods={"GET"})
 */
public function rsg(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Règlement Spécifique Garderie';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/ap", name="category_ap", methods={"GET"})
 */
public function ap(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Arrêté Préfectoral';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/presentation", name="category_presentation", methods={"GET"})
 */
public function presentation(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Présentation';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}


/**
 * @Route("/category/poissons", name="category_poissons", methods={"GET"})
 */
public function poissons(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Les Poissons';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

    if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}


/**
 * @Route("/category/concours", name="category_concours", methods={"GET"})
 */
public function concours(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Concours';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/animations", name="category_animations", methods={"GET"})
 */
public function animations(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Animations';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/sir", name="category_sir", methods={"GET"})
 */
public function sir(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Site Inter. de Rieux';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/bp", name="category_bp", methods={"GET"})
 */
public function bp(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Belles Prises';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/depositaires", name="category_depositaires", methods={"GET"})
 */
public function depositaires(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Les Dépositaires';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/sn", name="category_sn", methods={"GET"})
 */
public function sn(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Le Site National';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/sp", name="category_sp", methods={"GET"})
 */
public function sp(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Les Sites Partenaires';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}

/**
 * @Route("/category/ml", name="category_ml", methods={"GET"})
 */
public function ml(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Mentions Légales';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}
/**
 * @Route("/category/cd", name="category_cd", methods={"GET"})
 */
public function cd(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Carte du Domaine';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}
/**
 * @Route("/category/pcn", name="category_pcn", methods={"GET"})
 */
public function pcn(CategoryRepository $categoryRepository, ArticleRepository $articleRepository): Response
{
    $categoryName = 'Parcours Carpe de Nuit';
    $category = $categoryRepository->findOneBy(['name' => $categoryName]);

     if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $specificArticles = $this->getSpecificArticles($category);
    $articles = $articleRepository->findBy(['category' => $category]);

    // Si la catégorie ne contient qu'un seul article, redirigez directement vers cet article
    if (count($articles) === 1) {
        return $this->redirectToRoute('article_show', ['id' => $articles[0]->getId()]);
    }

    // Sinon, affichez la liste des articles de la catégorie
    return $this->render('category/show.html.twig', [
        'category' => $category,
        'articles' => $articles,
        'specificArticles' => $specificArticles,
    ]);
}
}






