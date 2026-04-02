<?php

// src/Controller/PhotoController.php
namespace App\Controller;

use App\Entity\Photo;
use App\Form\PhotoType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class PhotoController extends AbstractController
{
    #[Route('/upload-photo', name: 'upload_photo')]
    public function uploadPhoto(Request $request): Response
    {
        $photo = new Photo();
        $form = $this->createForm(PhotoType::class, $photo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $newFilename = $originalFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('photos_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    // handle exception if something happens during file upload
                    // ...
                }

                $photo->setImage($newFilename);
            }

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($photo);
            $entityManager->flush();

            // redirect to some page or show success message
            return $this->redirectToRoute('home');
        }

        return $this->render('photo/upload_photo.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/view-photos', name: 'view_photos')]
    public function viewPhotos(): Response
    {
        $photos = $this->getDoctrine()->getRepository(Photo::class)->findAll();

        return $this->render('photo/view_photos.html.twig', [
            'photos' => $photos,
        ]);
    }
}
