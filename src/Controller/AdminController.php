<?php
// src/Controller/AdminController.php
namespace App\Controller;

use App\Entity\Admin;
use App\Form\AdminRegistrationFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Security; // Import the Security class
use App\Form\AdminLoginFormType;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils; // Add this line

class AdminController extends AbstractController
{
    private $passwordHasher;
    private $entityManager;

    // Inject the UserPasswordHasherInterface and EntityManagerInterface in the constructor
    public function __construct(UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager)
    {
        $this->passwordHasher = $passwordHasher;
        $this->entityManager = $entityManager;
    }

    #[Route("/register", name: "admin_register")]
    public function register(Request $request): Response
    {
        $admin = new Admin();
        $form = $this->createForm(AdminRegistrationFormType::class, $admin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Use UserPasswordHasherInterface to hash the password
            $hashedPassword = $this->passwordHasher->hashPassword($admin, $admin->getPassword());
            $admin->setPassword($hashedPassword);

            // Use the entity manager to persist and flush the entity
            $this->entityManager->persist($admin);
            $this->entityManager->flush();

            // Redirect the user after successful registration
            return $this->redirectToRoute('home');
        }

        return $this->render('admin/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }

}
